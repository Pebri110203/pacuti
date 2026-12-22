<?php

namespace App\Libraries;

use App\Models\PegawaiModel;

class AturanCutiService
{
    public const JENIS_CUTI_LIST = [
        'Cuti Tahunan',
        'Cuti Besar',
        'Cuti Sakit',
        'Cuti Melahirkan',
        'Cuti Karena Alasan Penting',
        'Cuti Bersama',
        'Cuti Di Luar Tanggungan Negara',
    ];

    protected PegawaiModel $pegawaiModel;

    public function __construct(?PegawaiModel $pegawaiModel = null)
    {
        $this->pegawaiModel = $pegawaiModel ?? new PegawaiModel();
    }

    /**
     * Menghitung jumlah hari kalender inklusif antara tanggal mulai dan selesai.
     */
    public function hitungDurasiHari(string $tanggalMulai, string $tanggalSelesai): int
    {
        try {
            $start = new \DateTimeImmutable($tanggalMulai);
            $end   = new \DateTimeImmutable($tanggalSelesai);
            if ($end < $start) {
                return 0;
            }
            return (int) $start->diff($end)->days + 1;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Menghitung jumlah hari kerja (Senin-Jumat, tidak termasuk daftar hari libur nasional) inklusif.
     *
     * @param string[] $hariLibur Daftar tanggal 'YYYY-MM-DD'
     */
    public function hitungHariKerja(string $tanggalMulai, string $tanggalSelesai, array $hariLibur = []): int
    {
        try {
            $start = new \DateTimeImmutable($tanggalMulai);
            $end   = new \DateTimeImmutable($tanggalSelesai);
            if ($end < $start) {
                return 0;
            }

            $liburSet = array_flip($hariLibur);
            $count    = 0;
            $cursor   = $start;

            while ($cursor <= $end) {
                $dayOfWeek = (int) $cursor->format('N'); // 6 = Sabtu, 7 = Minggu
                $dateStr   = $cursor->format('Y-m-d');
                if ($dayOfWeek < 6 && !isset($liburSet[$dateStr])) {
                    $count++;
                }
                $cursor = $cursor->modify('+1 day');
            }

            return $count;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Menghitung jumlah hari kerja efektif yang memotong kuota cuti tahunan.
     *
     * @param string[] $hariLibur
     */
    public function hitungHariPotong(
        int $lamaCuti,
        string $satuan,
        string $tanggalMulai,
        string $tanggalSelesai,
        array $hariLibur = []
    ): int {
        $hariKerja = $this->hitungHariKerja($tanggalMulai, $tanggalSelesai, $hariLibur);
        if ($hariKerja > 0) {
            return $satuan === 'Hari' ? max($lamaCuti, $hariKerja) : $hariKerja;
        }

        if ($satuan === 'Hari') {
            return max(1, $lamaCuti);
        }

        if ($satuan === 'Bulan') {
            return max(1, $lamaCuti) * 22;
        }

        return max(1, $lamaCuti) * 260;
    }

    /**
     * Memvalidasi seluruh aturan 7 jenis cuti berdasarkan data pegawai, hari libur, overlap, dan pending quota.
     *
     * @param string[]   $hariLibur
     * @param array|null $overlap   Hasil dari PengajuanCutiModel::hasOverlap() jika ada jadwal bentrok
     * @return array{valid: bool, errors: string[], memotong_tahunan: bool, hari_potong: int, masa_kerja_bulan: int}
     */
    public function validasiPengajuan(
        array $pegawai,
        array $input,
        array $settings,
        ?array $existingPengajuan = null,
        bool $hasUploadedDoctorFile = false,
        array $hariLibur = [],
        int $pendingTahunanDays = 0,
        ?array $overlap = null,
        bool $hasCutiBesarTahunIni = false
    ): array {
        $errors          = [];
        $jenisCuti       = (string) ($input['jenis_cuti'] ?? '');
        $alasanCuti      = trim((string) ($input['alasan_cuti'] ?? ''));
        $lamaCuti        = (int) ($input['lama_cuti'] ?? 0);
        $satuan          = (string) ($input['satuan_lama_cuti'] ?? 'Hari');
        $tanggalMulai    = (string) ($input['tanggal_mulai'] ?? '');
        $tanggalSelesai  = (string) ($input['tanggal_selesai'] ?? '');
        $keteranganMedis = trim((string) ($input['keterangan_medis'] ?? ''));

        $masaKerjaBulan = $this->pegawaiModel->getMasaKerjaBulan($pegawai, $tanggalMulai ?: null);
        $totalSisa      = (int) ($pegawai['sisa_cuti_n_2'] ?? 0)
                        + (int) ($pegawai['sisa_cuti_n_1'] ?? 0)
                        + (int) ($pegawai['sisa_cuti_n'] ?? 0);
        $saldoEfektif   = max(0, $totalSisa - max(0, $pendingTahunanDays));

        $memotongTahunan = false;
        $hariPotong      = 0;

        if (!in_array($jenisCuti, self::JENIS_CUTI_LIST, true)) {
            $errors[] = 'Jenis cuti yang dipilih tidak valid.';
        }

        if ($lamaCuti < 1) {
            $errors[] = 'Lama cuti harus minimal 1.';
        }

        $start = null;
        $end   = null;
        try {
            $start = new \DateTimeImmutable($tanggalMulai);
            $end   = new \DateTimeImmutable($tanggalSelesai);
            if ($end < $start) {
                $errors[] = 'Tanggal selesai cuti tidak boleh lebih awal dari tanggal mulai cuti.';
            }
        } catch (\Throwable $e) {
            $errors[] = 'Format tanggal mulai atau tanggal selesai cuti tidak valid.';
        }

        if ($overlap !== null) {
            $tglA = date('d/m/Y', strtotime((string) $overlap['tanggal_mulai']));
            $tglB = date('d/m/Y', strtotime((string) $overlap['tanggal_selesai']));
            $errors[] = "Tanggal cuti bertabrakan dengan pengajuan {$overlap['jenis_cuti']} Anda pada {$tglA} s/d {$tglB} (status: {$overlap['status_akhir']}).";
        }

        $hariKalender = ($start && $end && $end >= $start)
            ? ((int) $start->diff($end)->days + 1)
            : 0;

        $pakaiHariKerja = ($jenisCuti === 'Cuti Tahunan')
            || ($jenisCuti === 'Cuti Bersama' && !empty($settings['cuti_bersama_potong_tahunan']));

        $hariKerja = ($start && $end && $end >= $start)
            ? $this->hitungHariKerja($tanggalMulai, $tanggalSelesai, $hariLibur)
            : 0;

        // Validasi konsistensi lama cuti terhadap rentang tanggal
        if ($start && $end && $end >= $start && $lamaCuti >= 1) {
            if ($satuan === 'Hari') {
                if ($pakaiHariKerja) {
                    if ($hariKerja === 0) {
                        $errors[] = 'Rentang tanggal yang dipilih seluruhnya merupakan akhir pekan (Sabtu/Minggu) atau hari libur nasional.';
                    } elseif ($lamaCuti !== $hariKerja) {
                        $errors[] = "Lama cuti ({$lamaCuti} hari) tidak sesuai dengan jumlah hari kerja pada rentang tanggal ({$hariKerja} hari kerja, di luar akhir pekan & hari libur nasional).";
                    }
                } elseif ($lamaCuti !== $hariKalender) {
                    $errors[] = "Lama cuti ({$lamaCuti} hari) tidak sesuai dengan rentang tanggal yang dipilih ({$hariKalender} hari kalender).";
                }
            } elseif ($satuan === 'Bulan' && $end > $start->modify("+{$lamaCuti} months")) {
                $errors[] = "Rentang tanggal cuti melebihi durasi yang diajukan ({$lamaCuti} bulan).";
            } elseif ($satuan === 'Tahun' && $end > $start->modify("+{$lamaCuti} years")) {
                $errors[] = "Rentang tanggal cuti melebihi durasi yang diajukan ({$lamaCuti} tahun).";
            }
        }

        switch ($jenisCuti) {
            case 'Cuti Tahunan':
                if ($masaKerjaBulan < 12) {
                    $errors[] = 'Masa kerja Anda belum mencapai 1 tahun untuk mengajukan Cuti Tahunan.';
                }
                if ($hasCutiBesarTahunIni) {
                    $errors[] = 'Anda telah mengambil Cuti Besar yang disetujui pada tahun yang sama, sehingga tidak berhak atas Cuti Tahunan di tahun berjalan (Peraturan BKN No. 24 Tahun 2017).';
                }

                $hariDiminta = $this->hitungHariPotong($lamaCuti, $satuan, $tanggalMulai, $tanggalSelesai, $hariLibur);
                if ($saldoEfektif <= 0) {
                    $errors[] = $pendingTahunanDays > 0
                        ? "Sisa jatah Cuti Tahunan tersedia habis ({$totalSisa} hari saldo, {$pendingTahunanDays} hari sedang menunggu verifikasi)."
                        : 'Sisa jatah Cuti Tahunan Anda sudah habis (0 hari).';
                } elseif ($hariDiminta > $saldoEfektif) {
                    $extra = $pendingTahunanDays > 0
                        ? " (saldo {$totalSisa} hari dikurangi {$pendingTahunanDays} hari yang sedang menunggu verifikasi)"
                        : '';
                    $errors[] = "Durasi Cuti Tahunan yang diajukan ({$hariDiminta} hari kerja) melebihi sisa jatah tersedia ({$saldoEfektif} hari){$extra}.";
                }

                $memotongTahunan = true;
                $hariPotong      = $hariDiminta;
                break;

            case 'Cuti Besar':
                if ($masaKerjaBulan < 60) {
                    $errors[] = 'Masa kerja Anda belum mencapai 5 tahun untuk mengajukan Cuti Besar.';
                }

                $melebihi3Bulan = false;
                if ($satuan === 'Tahun') {
                    $melebihi3Bulan = true;
                } elseif ($satuan === 'Bulan' && $lamaCuti > 3) {
                    $melebihi3Bulan = true;
                } elseif ($satuan === 'Hari' && $lamaCuti > 92) {
                    $melebihi3Bulan = true;
                } elseif ($start && $end && $end > $start->modify('+3 months')) {
                    $melebihi3Bulan = true;
                }

                if ($melebihi3Bulan) {
                    $errors[] = 'Durasi Cuti Besar maksimal adalah 3 bulan.';
                }
                break;

            case 'Cuti Sakit':
                $existingFile = !empty($existingPengajuan['lampiran_surat_dokter']);
                $adaLampiran  = $hasUploadedDoctorFile || $existingFile;

                if ($keteranganMedis === '' && !$adaLampiran) {
                    $errors[] = 'Untuk Cuti Sakit, wajib mengisi keterangan medis dan/atau mengunggah Surat Keterangan Dokter.';
                }

                $lebihDariSatuHari = ($satuan !== 'Hari') || ($lamaCuti > 1) || ($hariKalender > 1);
                if ($lebihDariSatuHari && !$adaLampiran) {
                    $errors[] = 'Cuti Sakit lebih dari 1 hari wajib melampirkan Surat Keterangan Dokter (PDF/JPG/PNG).';
                }
                break;

            case 'Cuti Melahirkan':
                $melebihi3Bulan = false;
                if ($satuan === 'Tahun') {
                    $melebihi3Bulan = true;
                } elseif ($satuan === 'Bulan' && $lamaCuti > 3) {
                    $melebihi3Bulan = true;
                } elseif ($satuan === 'Hari' && $lamaCuti > 92) {
                    $melebihi3Bulan = true;
                } elseif ($start && $end && $end > $start->modify('+3 months')) {
                    $melebihi3Bulan = true;
                }

                if ($melebihi3Bulan) {
                    $errors[] = 'Durasi Cuti Melahirkan maksimal adalah 3 bulan (rentang tanggal tidak boleh melebihi 3 bulan).';
                }
                break;

            case 'Cuti Karena Alasan Penting':
                if (mb_strlen($alasanCuti) < 5) {
                    $errors[] = 'Alasan pengajuan wajib diisi minimal 5 karakter untuk Cuti Karena Alasan Penting.';
                }

                $melebihi1Bulan = false;
                if ($satuan === 'Tahun') {
                    $melebihi1Bulan = true;
                } elseif ($satuan === 'Bulan' && $lamaCuti > 1) {
                    $melebihi1Bulan = true;
                } elseif ($satuan === 'Hari' && $lamaCuti > 31) {
                    $melebihi1Bulan = true;
                } elseif ($start && $end && $end > $start->modify('+1 month')) {
                    $melebihi1Bulan = true;
                }

                if ($melebihi1Bulan) {
                    $errors[] = 'Durasi Cuti Karena Alasan Penting maksimal adalah 1 bulan.';
                }
                break;

            case 'Cuti Bersama':
                $potongTahunan = !empty($settings['cuti_bersama_potong_tahunan']);
                if ($potongTahunan) {
                    $hariDiminta = $this->hitungHariPotong($lamaCuti, $satuan, $tanggalMulai, $tanggalSelesai, $hariLibur);
                    if ($saldoEfektif <= 0) {
                        $errors[] = 'Kebijakan Cuti Bersama saat ini memotong jatah Cuti Tahunan, namun sisa cuti tahunan tersedia Anda sudah habis (0 hari).';
                    } elseif ($hariDiminta > $saldoEfektif) {
                        $errors[] = "Kebijakan Cuti Bersama saat ini memotong jatah Cuti Tahunan. Durasi yang diajukan ({$hariDiminta} hari kerja) melebihi sisa jatah tersedia ({$saldoEfektif} hari).";
                    }
                    $memotongTahunan = true;
                    $hariPotong      = $hariDiminta;
                }
                break;

            case 'Cuti Di Luar Tanggungan Negara':
                $minTahunCltn = max(0, (int) ($settings['cltn_min_masa_kerja_tahun'] ?? 5));
                $maxBulanCltn = max(1, (int) ($settings['cltn_max_durasi_bulan'] ?? 36));

                if ($masaKerjaBulan < ($minTahunCltn * 12)) {
                    $errors[] = "Masa kerja Anda belum mencapai {$minTahunCltn} tahun untuk mengajukan Cuti Di Luar Tanggungan Negara (CLTN).";
                }

                if (mb_strlen($alasanCuti) < 10) {
                    $errors[] = 'Alasan pengajuan Cuti Di Luar Tanggungan Negara (CLTN) wajib diisi secara jelas (minimal 10 karakter).';
                }

                $melebihiBatasCltn = false;
                if ($satuan === 'Tahun' && ($lamaCuti * 12) > $maxBulanCltn) {
                    $melebihiBatasCltn = true;
                } elseif ($satuan === 'Bulan' && $lamaCuti > $maxBulanCltn) {
                    $melebihiBatasCltn = true;
                } elseif ($satuan === 'Hari' && $lamaCuti > ($maxBulanCltn * 31)) {
                    $melebihiBatasCltn = true;
                } elseif ($start && $end && $end > $start->modify("+{$maxBulanCltn} months")) {
                    $melebihiBatasCltn = true;
                }

                if ($melebihiBatasCltn) {
                    $errors[] = "Durasi Cuti Di Luar Tanggungan Negara (CLTN) maksimal adalah {$maxBulanCltn} bulan.";
                }
                break;
        }

        return [
            'valid'            => empty($errors),
            'errors'           => $errors,
            'memotong_tahunan' => $memotongTahunan,
            'hari_potong'      => $hariPotong,
            'masa_kerja_bulan' => $masaKerjaBulan,
        ];
    }
}
