<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table            = 'pegawai';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nip',
        'nama',
        'jabatan',
        'golongan_ruang',
        'unit_kerja',
        'masa_kerja',
        'tanggal_mulai_kerja',
        'role',
        'is_active',
        'nomor_telepon',
        'alamat',
        'password',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nip'            => 'required|min_length[5]|max_length[30]',
        'nama'           => 'required|min_length[3]|max_length[150]',
        'jabatan'        => 'required|max_length[150]',
        'golongan_ruang' => 'required|max_length[50]',
        'unit_kerja'     => 'required|max_length[150]',
        'masa_kerja'     => 'required|max_length[50]',
        'role'           => 'in_list[Pegawai,Atasan Langsung,Pejabat Berwenang,Admin]',
    ];

    /**
     * Memastikan baris kuota tahunan untuk (id_pegawai, tahun) tersedia di kuota_cuti_pegawai.
     */
    public function ensureKuotaRow(int $idPegawai, int $tahun, int $defaultAwal = 0): array
    {
        $row = $this->db->table('kuota_cuti_pegawai')
            ->where('id_pegawai', $idPegawai)
            ->where('tahun', $tahun)
            ->get()
            ->getRowArray();

        if ($row) {
            return $row;
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'id_pegawai'     => $idPegawai,
            'tahun'          => $tahun,
            'kuota_awal'     => max(0, $defaultAwal),
            'kuota_terpakai' => 0,
            'kuota_hangus'   => 0,
            'sisa_kuota'     => max(0, $defaultAwal),
            'created_at'     => $now,
            'updated_at'     => $now,
        ];
        $this->db->table('kuota_cuti_pegawai')->insert($payload);
        $payload['id'] = (int) $this->db->insertID();

        return $payload;
    }

    /**
     * Mengambil rincian saldo cuti tahunan pegawai (N-2, N-1, N) dari kuota_cuti_pegawai.
     *
     * @return array{n_2: int, n_1: int, n: int, total: int, tahun: int}
     */
    public function getSaldoCuti(int $idPegawai, ?int $tahun = null): array
    {
        $tahunN  = $tahun ?? (int) date('Y');
        $tahunN1 = $tahunN - 1;
        $tahunN2 = $tahunN - 2;

        $rows = $this->db->table('kuota_cuti_pegawai')
            ->where('id_pegawai', $idPegawai)
            ->whereIn('tahun', [$tahunN2, $tahunN1, $tahunN])
            ->get()
            ->getResultArray();

        $byYear = [];
        foreach ($rows as $r) {
            $byYear[(int) $r['tahun']] = (int) $r['sisa_kuota'];
        }

        if (!array_key_exists($tahunN, $byYear)) {
            $created        = $this->ensureKuotaRow($idPegawai, $tahunN, 12);
            $byYear[$tahunN] = (int) $created['sisa_kuota'];
        }

        $n2 = max(0, $byYear[$tahunN2] ?? 0);
        $n1 = max(0, $byYear[$tahunN1] ?? 0);
        $n  = max(0, $byYear[$tahunN] ?? 0);

        return [
            'n_2'   => $n2,
            'n_1'   => $n1,
            'n'     => $n,
            'total' => $n2 + $n1 + $n,
            'tahun' => $tahunN,
        ];
    }

    /**
     * Melampirkan kunci sisa_cuti_n_2, sisa_cuti_n_1, sisa_cuti_n ke satu array pegawai.
     */
    public function attachSaldo(array $pegawai, ?int $tahun = null): array
    {
        $saldo = $this->getSaldoCuti((int) $pegawai['id'], $tahun);
        $pegawai['sisa_cuti_n_2'] = $saldo['n_2'];
        $pegawai['sisa_cuti_n_1'] = $saldo['n_1'];
        $pegawai['sisa_cuti_n']   = $saldo['n'];

        return $pegawai;
    }

    /**
     * Melampirkan saldo N-2/N-1/N ke daftar pegawai dalam 1 query batch (bebas N+1).
     */
    public function attachSaldoList(array $pegawaiList, ?int $tahun = null): array
    {
        if (empty($pegawaiList)) {
            return [];
        }

        $tahunN  = $tahun ?? (int) date('Y');
        $tahunN1 = $tahunN - 1;
        $tahunN2 = $tahunN - 2;
        $ids     = array_map(static fn ($p) => (int) $p['id'], $pegawaiList);

        $rows = $this->db->table('kuota_cuti_pegawai')
            ->whereIn('id_pegawai', $ids)
            ->whereIn('tahun', [$tahunN2, $tahunN1, $tahunN])
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $map[(int) $r['id_pegawai']][(int) $r['tahun']] = (int) $r['sisa_kuota'];
        }

        foreach ($pegawaiList as &$p) {
            $pid = (int) $p['id'];
            $p['sisa_cuti_n_2'] = $map[$pid][$tahunN2] ?? 0;
            $p['sisa_cuti_n_1'] = $map[$pid][$tahunN1] ?? 0;
            $p['sisa_cuti_n']   = array_key_exists($tahunN, $map[$pid] ?? []) ? $map[$pid][$tahunN] : 12;
        }
        unset($p);

        return $pegawaiList;
    }

    /**
     * Menetapkan saldo N-2, N-1, N untuk pegawai dan mencatat mutasi PENYESUAIAN jika berubah.
     */
    public function setSaldoCuti(
        int $idPegawai,
        int $n2,
        int $n1,
        int $n,
        ?int $actorId = null,
        string $keterangan = 'Penyesuaian saldo cuti oleh Admin',
        ?int $tahun = null
    ): void {
        $tahunN = $tahun ?? (int) date('Y');
        $now    = date('Y-m-d H:i:s');
        $target = [
            $tahunN - 2 => max(0, $n2),
            $tahunN - 1 => max(0, $n1),
            $tahunN     => max(0, $n),
        ];

        foreach ($target as $thn => $newSisa) {
            $existing = $this->db->table('kuota_cuti_pegawai')
                ->where('id_pegawai', $idPegawai)
                ->where('tahun', $thn)
                ->get()
                ->getRowArray();

            if (!$existing) {
                $kuotaAwal = ($thn === $tahunN) ? max(12, $newSisa) : $newSisa;
                $terpakai  = max(0, $kuotaAwal - $newSisa);
                $this->db->table('kuota_cuti_pegawai')->insert([
                    'id_pegawai'     => $idPegawai,
                    'tahun'          => $thn,
                    'kuota_awal'     => $kuotaAwal,
                    'kuota_terpakai' => $terpakai,
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => $newSisa,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $idKuota = (int) $this->db->insertID();
                if ($newSisa > 0) {
                    $this->db->table('mutasi_kuota_cuti')->insert([
                        'id_kuota_cuti'     => $idKuota,
                        'id_pengajuan_cuti' => null,
                        'jenis_mutasi'      => 'PENYESUAIAN',
                        'jumlah_hari'       => $newSisa,
                        'saldo_sebelum'     => 0,
                        'saldo_sesudah'     => $newSisa,
                        'keterangan'        => $keterangan,
                        'dibuat_oleh'       => $actorId,
                        'created_at'        => $now,
                    ]);
                }
                continue;
            }

            $oldSisa = (int) $existing['sisa_kuota'];
            if ($oldSisa === $newSisa) {
                continue;
            }

            $delta = $newSisa - $oldSisa;
            $this->db->table('kuota_cuti_pegawai')
                ->where('id', (int) $existing['id'])
                ->update([
                    'kuota_awal' => max((int) $existing['kuota_awal'], $newSisa + (int) $existing['kuota_terpakai'] + (int) $existing['kuota_hangus']),
                    'sisa_kuota' => $newSisa,
                    'updated_at' => $now,
                ]);

            $this->db->table('mutasi_kuota_cuti')->insert([
                'id_kuota_cuti'     => (int) $existing['id'],
                'id_pengajuan_cuti' => null,
                'jenis_mutasi'      => 'PENYESUAIAN',
                'jumlah_hari'       => $delta,
                'saldo_sebelum'     => $oldSisa,
                'saldo_sesudah'     => $newSisa,
                'keterangan'        => $keterangan,
                'dibuat_oleh'       => $actorId,
                'created_at'        => $now,
            ]);
        }
    }

    /**
     * Menghitung total sisa cuti tahunan (N-2 + N-1 + N).
     */
    public function getTotalSisaCutiTahunan(int $idPegawai, ?int $tahun = null): int
    {
        if (!$this->find($idPegawai)) {
            return 0;
        }

        return $this->getSaldoCuti($idPegawai, $tahun)['total'];
    }

    /**
     * Menghitung masa kerja pegawai dalam total bulan dari tanggal_mulai_kerja atau string masa_kerja.
     */
    public function getMasaKerjaBulan(array $pegawai, ?string $refDate = null): int
    {
        $tglMulai = trim((string) ($pegawai['tanggal_mulai_kerja'] ?? ''));
        if ($tglMulai !== '' && strtotime($tglMulai) !== false) {
            try {
                $start = new \DateTimeImmutable($tglMulai);
                $end   = $refDate && strtotime($refDate) !== false
                    ? new \DateTimeImmutable($refDate)
                    : new \DateTimeImmutable('today');

                if ($end <= $start) {
                    return 0;
                }

                $diff = $start->diff($end);
                return ($diff->y * 12) + $diff->m;
            } catch (\Throwable $e) {
                // fallback ke parsing teks masa_kerja
            }
        }

        $teks = trim((string) ($pegawai['masa_kerja'] ?? ''));
        if ($teks === '' || $teks === '-') {
            return 0;
        }

        $tahun = 0;
        $bulan = 0;
        if (preg_match('/(\d+)\s*tahun/i', $teks, $m)) {
            $tahun = (int) $m[1];
        }
        if (preg_match('/(\d+)\s*bulan/i', $teks, $m)) {
            $bulan = (int) $m[1];
        }

        if ($tahun === 0 && $bulan === 0 && is_numeric($teks)) {
            $tahun = (int) $teks;
        }

        return max(0, ($tahun * 12) + $bulan);
    }

    /**
     * Memformat masa kerja untuk ditampilkan secara konsisten.
     */
    public function formatMasaKerja(array $pegawai, ?string $refDate = null): string
    {
        $totalBulan = $this->getMasaKerjaBulan($pegawai, $refDate);
        if ($totalBulan === 0 && trim((string) ($pegawai['masa_kerja'] ?? '')) === '-' && empty($pegawai['tanggal_mulai_kerja'])) {
            return '0 Tahun 0 Bulan';
        }

        $tahun = intdiv($totalBulan, 12);
        $bulan = $totalBulan % 12;

        return "{$tahun} Tahun {$bulan} Bulan";
    }

    /**
     * Memotong saldo cuti tahunan di kuota_cuti_pegawai (prioritas N-2 -> N-1 -> N)
     * dan mencatat setiap mutasi ke mutasi_kuota_cuti.
     *
     * @return array{n_2: int, n_1: int, n: int, tahun: int}|false
     */
    public function potongCutiTahunanDetail(
        int $idPegawai,
        int $jumlahHari,
        ?int $idPengajuan = null,
        ?int $actorId = null,
        ?int $tahun = null
    ) {
        if ($jumlahHari <= 0 || !$this->find($idPegawai)) {
            return false;
        }

        $tahunN  = $tahun ?? (int) date('Y');
        $buckets = [
            'n_2' => $this->ensureKuotaRow($idPegawai, $tahunN - 2, 0),
            'n_1' => $this->ensureKuotaRow($idPegawai, $tahunN - 1, 0),
            'n'   => $this->ensureKuotaRow($idPegawai, $tahunN, 12),
        ];

        $totalSisa = (int) $buckets['n_2']['sisa_kuota']
            + (int) $buckets['n_1']['sisa_kuota']
            + (int) $buckets['n']['sisa_kuota'];

        if ($jumlahHari > $totalSisa) {
            return false;
        }

        $now       = date('Y-m-d H:i:s');
        $sisaAmbil = $jumlahHari;
        $potong    = ['n_2' => 0, 'n_1' => 0, 'n' => 0];

        foreach (['n_2', 'n_1', 'n'] as $key) {
            if ($sisaAmbil <= 0) {
                break;
            }
            $row  = $buckets[$key];
            $sisa = (int) $row['sisa_kuota'];
            if ($sisa <= 0) {
                continue;
            }

            $ambil         = min($sisaAmbil, $sisa);
            $saldoSesudah  = $sisa - $ambil;
            $potong[$key]  = $ambil;
            $sisaAmbil    -= $ambil;

            $this->db->table('kuota_cuti_pegawai')
                ->where('id', (int) $row['id'])
                ->update([
                    'kuota_terpakai' => (int) $row['kuota_terpakai'] + $ambil,
                    'sisa_kuota'     => $saldoSesudah,
                    'updated_at'     => $now,
                ]);

            $this->db->table('mutasi_kuota_cuti')->insert([
                'id_kuota_cuti'     => (int) $row['id'],
                'id_pengajuan_cuti' => $idPengajuan,
                'jenis_mutasi'      => 'POTONG',
                'jumlah_hari'       => -$ambil,
                'saldo_sebelum'     => $sisa,
                'saldo_sesudah'     => $saldoSesudah,
                'keterangan'        => $idPengajuan ? "Pemotongan kuota pengajuan #{$idPengajuan}" : 'Pemotongan kuota cuti tahunan',
                'dibuat_oleh'       => $actorId,
                'created_at'        => $now,
            ]);
        }

        $potong['tahun'] = $tahunN;
        return $potong;
    }

    public function potongCutiTahunan(int $idPegawai, int $jumlahHari, ?int $idPengajuan = null, ?int $actorId = null): bool
    {
        return $this->potongCutiTahunanDetail($idPegawai, $jumlahHari, $idPengajuan, $actorId) !== false;
    }

    /**
     * Mengembalikan kuota cuti tahunan berdasarkan peta [tahun => jumlah_hari] atau (n2, n1, n).
     */
    public function kembalikanCutiTahunanByYear(
        int $idPegawai,
        array $hariPerTahun,
        ?int $idPengajuan = null,
        ?int $actorId = null,
        string $keterangan = 'Pengembalian kuota cuti'
    ): bool {
        if (!$this->find($idPegawai)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        foreach ($hariPerTahun as $thn => $hari) {
            $hari = (int) $hari;
            if ($hari <= 0) {
                continue;
            }
            $row          = $this->ensureKuotaRow($idPegawai, (int) $thn, 0);
            $saldoSebelum = (int) $row['sisa_kuota'];
            $saldoSesudah = $saldoSebelum + $hari;

            $this->db->table('kuota_cuti_pegawai')
                ->where('id', (int) $row['id'])
                ->update([
                    'kuota_terpakai' => max(0, (int) $row['kuota_terpakai'] - $hari),
                    'sisa_kuota'     => $saldoSesudah,
                    'updated_at'     => $now,
                ]);

            $this->db->table('mutasi_kuota_cuti')->insert([
                'id_kuota_cuti'     => (int) $row['id'],
                'id_pengajuan_cuti' => $idPengajuan,
                'jenis_mutasi'      => 'KEMBALI',
                'jumlah_hari'       => $hari,
                'saldo_sebelum'     => $saldoSebelum,
                'saldo_sesudah'     => $saldoSesudah,
                'keterangan'        => $idPengajuan ? "{$keterangan} (pengajuan #{$idPengajuan})" : $keterangan,
                'dibuat_oleh'       => $actorId,
                'created_at'        => $now,
            ]);
        }

        return true;
    }

    public function kembalikanCutiTahunan(
        int $idPegawai,
        int $n2,
        int $n1,
        int $n,
        ?int $idPengajuan = null,
        ?int $actorId = null,
        ?int $tahun = null
    ): bool {
        $tahunN = $tahun ?? (int) date('Y');
        return $this->kembalikanCutiTahunanByYear($idPegawai, [
            $tahunN - 2 => max(0, $n2),
            $tahunN - 1 => max(0, $n1),
            $tahunN     => max(0, $n),
        ], $idPengajuan, $actorId);
    }

    /**
     * Rollover kuota cuti tahunan sesuai PP 11/2017 & Peraturan BKN 24/2017:
     * - Sisa tahun <= N-3 hangus seluruhnya
     * - Sisa tahun N-2 dan N-1 maksimal 6 hari per tahun (kelebihannya hangus)
     * - Tahun N dibuka dengan kuota awal 12 hari bagi seluruh pegawai yang belum memiliki baris tahun N.
     *
     * @return array{tahun: int, pegawai_dibuat: int, hari_hangus: int}
     */
    public function rolloverKuotaTahunan(int $tahunBaru, ?int $actorId = null): array
    {
        $now           = date('Y-m-d H:i:s');
        $pegawaiDibuat = 0;
        $hariHangus    = 0;

        $this->db->transBegin();
        try {
            // 1. Hanguskan seluruh sisa kuota yang lebih tua dari N-2 (tahun <= tahunBaru - 3)
            $expiredRows = $this->db->table('kuota_cuti_pegawai')
                ->where('tahun <=', $tahunBaru - 3)
                ->where('sisa_kuota >', 0)
                ->get()
                ->getResultArray();

            foreach ($expiredRows as $row) {
                $sisa = (int) $row['sisa_kuota'];
                $this->db->table('kuota_cuti_pegawai')
                    ->where('id', (int) $row['id'])
                    ->update([
                        'kuota_hangus' => (int) $row['kuota_hangus'] + $sisa,
                        'sisa_kuota'   => 0,
                        'updated_at'   => $now,
                    ]);
                $this->db->table('mutasi_kuota_cuti')->insert([
                    'id_kuota_cuti'     => (int) $row['id'],
                    'id_pengajuan_cuti' => null,
                    'jenis_mutasi'      => 'ROLLOVER',
                    'jumlah_hari'       => -$sisa,
                    'saldo_sebelum'     => $sisa,
                    'saldo_sesudah'     => 0,
                    'keterangan'        => "Rollover tahun {$tahunBaru}: sisa kuota tahun {$row['tahun']} hangus (> 2 tahun)",
                    'dibuat_oleh'       => $actorId,
                    'created_at'        => $now,
                ]);
                $hariHangus += $sisa;
            }

            // 2. Batasi carry-over N-2 dan N-1 maksimal 6 hari per tahun
            $carryRows = $this->db->table('kuota_cuti_pegawai')
                ->whereIn('tahun', [$tahunBaru - 2, $tahunBaru - 1])
                ->where('sisa_kuota >', 6)
                ->get()
                ->getResultArray();

            foreach ($carryRows as $row) {
                $sisa   = (int) $row['sisa_kuota'];
                $hangus = $sisa - 6;
                $this->db->table('kuota_cuti_pegawai')
                    ->where('id', (int) $row['id'])
                    ->update([
                        'kuota_hangus' => (int) $row['kuota_hangus'] + $hangus,
                        'sisa_kuota'   => 6,
                        'updated_at'   => $now,
                    ]);
                $this->db->table('mutasi_kuota_cuti')->insert([
                    'id_kuota_cuti'     => (int) $row['id'],
                    'id_pengajuan_cuti' => null,
                    'jenis_mutasi'      => 'ROLLOVER',
                    'jumlah_hari'       => -$hangus,
                    'saldo_sebelum'     => $sisa,
                    'saldo_sesudah'     => 6,
                    'keterangan'        => "Rollover tahun {$tahunBaru}: batas bawaan tahun {$row['tahun']} maks 6 hari",
                    'dibuat_oleh'       => $actorId,
                    'created_at'        => $now,
                ]);
                $hariHangus += $hangus;
            }

            // 3. Buka kuota tahun berjalan (12 hari) untuk semua pegawai aktif yang belum memiliki baris tahunBaru
            $pegawaiQuery = $this->select('id');
            if ($this->db->fieldExists('is_active', 'pegawai')) {
                $pegawaiQuery->where('is_active', 1);
            }
            $allPegawai = $pegawaiQuery->findAll();
            $existingN  = $this->db->table('kuota_cuti_pegawai')
                ->select('id_pegawai')
                ->where('tahun', $tahunBaru)
                ->get()
                ->getResultArray();
            $existingMap = array_flip(array_map(static fn ($r) => (int) $r['id_pegawai'], $existingN));

            foreach ($allPegawai as $p) {
                $pid = (int) $p['id'];
                if (isset($existingMap[$pid])) {
                    continue;
                }
                $this->db->table('kuota_cuti_pegawai')->insert([
                    'id_pegawai'     => $pid,
                    'tahun'          => $tahunBaru,
                    'kuota_awal'     => 12,
                    'kuota_terpakai' => 0,
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => 12,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $idKuota = (int) $this->db->insertID();
                $this->db->table('mutasi_kuota_cuti')->insert([
                    'id_kuota_cuti'     => $idKuota,
                    'id_pengajuan_cuti' => null,
                    'jenis_mutasi'      => 'ROLLOVER',
                    'jumlah_hari'       => 12,
                    'saldo_sebelum'     => 0,
                    'saldo_sesudah'     => 12,
                    'keterangan'        => "Pembukaan hak cuti tahunan {$tahunBaru}",
                    'dibuat_oleh'       => $actorId,
                    'created_at'        => $now,
                ]);
                $pegawaiDibuat++;
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }

        return [
            'tahun'          => $tahunBaru,
            'pegawai_dibuat' => $pegawaiDibuat,
            'hari_hangus'    => $hariHangus,
        ];
    }
}
