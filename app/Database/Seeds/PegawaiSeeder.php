<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    public function run()
    {
        $passwordHash = password_hash('password123', PASSWORD_BCRYPT);
        $now          = date('Y-m-d H:i:s');

        // Daftar pegawai resmi Pengadilan Tinggi Pontianak
        // Format: [id, nama, nip, jabatan, golongan_ruang, unit_kerja, role]
        $pegawaiList = [
            [1, 'Dr. Pontas Efendi, S.H., M.H.', '196003101985121001', 'Ketua', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pejabat Berwenang'],
            [2, 'Erwin Djong, S.H., M.H.', '196201071992121001', 'Wakil Ketua', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pejabat Berwenang'],
            [3, 'Boko, S.H., M.H.', '196305231992121001', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [4, 'Tri Andita Juristiawati, S.H., M.Hum.', '196204301989032003', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [5, 'Bambang Nurcahyono, S.H., M.Hum.', '196508121992031004', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [6, 'Asep Sumirat Danaatmaja, S.H., M.H.', '196307021992121001', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [7, 'Sudira, S.H., M.H.', '196408141992121001', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [8, 'Imam Supriyadi, S.H., M.H.', '196401141991031001', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [9, 'Teguh Sarosa, S.H., M.H.', '196601141992121001', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [10, 'Kadarisman Al Riskandar, S.H., M.H.', '196703301990031004', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [11, 'Febry Widjajanto, S.H.,M.H.', '196902021994031003', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [12, 'Tuty Budhi Utami, S.H., M.H.', '197105021996032001', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [13, 'Gatot Sarwadi, S.H.,M.H.', '196805101990031003', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [14, 'Darius Naftali, S.H., M.H.', '197011261996031002', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [15, 'Emmy Evelina Marpaung, S.H.,M.H.', '196510081996032003', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [16, 'Intan Widiastuti, S.H., MKn.', '3401025305700001', 'Hakim Ad Hoc Tipikor', '-', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [17, 'Diah Purwadani, S.H.,M.H', '198405152007042001', 'Hakim Ad Hoc Tipikor', '-', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [18, 'Meidyawati, S.E., M.E.', '197205142006042001', 'Sekretaris', 'Pembina Utama Muda (IV/c)', 'Pengadilan Tinggi Pontianak', 'Pejabat Berwenang'],
            [19, 'Jon Makmur Saragih, S.H., M.H.', '196505081992031006', 'Panitera', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', 'Pejabat Berwenang'],
            [20, 'Subari, S.H.', '197202201994031002', 'Kepala Bagian Perencanaan dan Kepegawaian', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [21, 'Nurpiah, S.Sos.', '197007151989032001', 'Kepala Bagian Umum dan Keuangan', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [22, 'Ali Rahman, S.H., M.H.', '196908041990031005', 'Panitera Muda Pidana', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [23, 'Sawardi, S.H., M.H.', '196502061992031005', 'Panitera Muda Perdata', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [24, 'Fendensius Helmi, S.H., M.H.', '198411192008051001', 'Panitera Muda Hukum', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [25, 'M Isya, S.H.', '196704181988031003', 'Panitera Muda Khusus Tindak Pidana Korupsi', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [26, 'Irsandi Susila Adjie, S.H., M.H.', '197809072008051001', 'Panitera Pengganti', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [27, 'Sab`Al Anwar, S.H.', '197512292001121001', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [28, 'Irwan Junaidi, S.H.', '196506211993031006', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [29, 'Aprianti, S.H.', '197104031990032002', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [30, 'Tulus Suwarso, S.H.', '196612211988031001', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [31, 'Mulyana, S.H.', '196808171993032001', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [32, 'Syuaidi, S.H.', '196512271992031002', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [33, 'Edy Swadesi, S.H.', '197007171993031002', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [34, 'Hery Zuhairi, S.H.', '197306231994031004', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [35, 'Samza Januardi, S.T., M.A.P', '197501292005021001', 'Kepala Subbagian Tata Usaha dan Rumah Tangga', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [36, 'Zulnida, S.T.', '198308232006042003', 'Kepala Subbagian Rencana Program dan Anggaran', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [37, 'St Nina Maulia, S.T.', '198611192009122005', 'Kepala Subbagian Kepegawaian dan Teknologi Informasi', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Atasan Langsung'],
            [38, 'Rahania, S.Kom.', '197803192009042003', 'Kepala Subbagian Keuangan dan Pelaporan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [39, 'Haifa, S.E., S.H.', '198606012009042007', 'Analis Sumber Daya Manusia Aparatur Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [40, 'Indri Dwi Pratiwi, S.E.', '198607182009042009', 'Klerek - Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [41, 'Maysaroh, S.H.', '198309032008052001', 'Klerek - Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [42, 'Teofilus Heri Saswari, S.E.,S.H. M.Ak.', '198801092011011007', 'Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [43, 'Alex Sanjaya, S.H.', '198705302012121001', 'Pengelola Pengadaan Barang/Jasa Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [44, 'Tuti Wulandari, S.E.', '198204202006042005', 'Penelaah Teknis Kebijakan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [45, 'Ilham Setyadi, S.Sos.', '197910292009041004', 'Penata Layanan Operasional', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [46, 'Weni Kurniasari, S.IP., M.M.', '198703272011012019', 'Penata Layanan Operasional', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [47, 'Fadiyah, S.E.', '198307262009122003', 'Analis Pengelolaan Keuangan APBN Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [48, 'Eka Fitriyani, S.E.', '198612292009122004', 'Analis Pengelolaan Keuangan APBN Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [49, 'Siska, S.E.', '197912052006042005', 'Penata Keprotokolan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [50, 'Dwi Wahyu Prasetyo, S.Kom.', '198507052011011006', 'Pranata Komputer Ahli Muda', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [51, 'Eni Iariati, A.Md.', '198609052009122003', 'Arsiparis Penyelia', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [52, 'Rika Putri Andriani, A.Md S.H.', '198909292011012010', 'Arsiparis Penyelia', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [53, 'Desi Herawati, S.H.,M.H.', '197702022009122001', 'Pustakawan Ahli Muda', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [54, 'A.Estelita. J Hutagalung, S.I.P.', '199907092022032008', 'Penata Layanan Operasional', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [55, 'Darma Hadi Sunarno', '196906241993031004', 'Pengadministrasi Perkantoran', 'Penata Muda Tk.I (III/b)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [56, 'Haerudin Soyan Pratama, S.H.', '200104272024051002', 'Klerek - Analis Perkara Peradilan', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [57, 'Nita Mardiana, S.H.', '198605062009042007', 'Pranata Keuangan APBN Pelaksana/Terampil', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [58, 'Chritian Giovani Simbolon, S.T.', '199812182025061002', 'Penata Kelola Sistem dan Teknologi Informasi', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [59, 'Rizki Dwi Novita, S.T.', '199911172025062017', 'Teknisi Sarana dan Prasarana', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [60, 'Devia Ayu Wardani, A.Md', '199006072022032008', 'Pengelola Penanganan Perkara', 'Pengatur Tk.I (II/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [61, 'Saparudin', '197103102014081002', 'Pengadministrasi Perkantoran', 'Pengatur Tk.I (II/d)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [62, 'Mardhiyana Nur Eko Prasetyo, A.Md.', '199703302025061002', 'Dokumentalis Hukum', 'Pengatur (II/c)', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [63, 'Andri Mahbub, S.M.', '199105012023211031', 'Perencana Ahli Pertama', 'IX', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [64, 'Radita Dwi Stitaningrum, S.I.Pust.', '199207192023212035', 'Arsiparis Ahli Pertama', 'IX', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [65, 'Elyda Diana Lubis, S.H.', '198707012025212057', 'Penata Layanan Operasional', 'IX', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [66, 'Normah, S.H.', '199907052025212016', 'Penata Layanan Operasional', 'IX', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [67, 'Sayid Waliyuddin', '200107272025211003', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [68, 'Rudi Rusbandi', '197608102025211028', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [69, 'Wandi Suriadi', '197804102025211037', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [70, 'Rahmad Berliansyah', '198603072025211042', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [71, 'Seluki', '198510172025211037', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [72, 'Lungkangk', '197507012025211033', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [73, 'Dedi Supardi', '197602222025211012', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', 'Pegawai'],
            [74, 'Administrator Sistem', 'admin', 'Administrator', '-', 'Pengadilan Tinggi Pontianak', 'Admin'],
        ];

        $this->db->resetDataCache();
        $hasLegacySaldo = $this->db->fieldExists('sisa_cuti_n', 'pegawai');
        $hasTglMulai    = $this->db->fieldExists('tanggal_mulai_kerja', 'pegawai');

        $data = [];
        foreach ($pegawaiList as [$id, $nama, $nip, $jabatan, $golongan, $unitKerja, $role]) {
            $pass = ($role === 'Admin') ? password_hash('admin123', PASSWORD_BCRYPT) : $passwordHash;
            $row = [
                'nip'            => $nip,
                'nama'           => $nama,
                'jabatan'        => $jabatan,
                'golongan_ruang' => $golongan,
                'unit_kerja'     => $unitKerja,
                'masa_kerja'     => $this->hitungMasaKerjaDariNip($nip),
                'role'           => $role,
                'nomor_telepon'  => null,
                'alamat'         => null,
                'password'       => $pass,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
            if ($hasTglMulai) {
                $row['tanggal_mulai_kerja'] = $this->hitungTmtDariNip($nip);
            }
            if ($hasLegacySaldo) {
                $row['sisa_cuti_n_2'] = 0;
                $row['sisa_cuti_n_1'] = 0;
                $row['sisa_cuti_n']   = 12;
            }
            $data[] = $row;
        }

        $this->db->table('pegawai')->ignore(true)->insertBatch($data);

        // Isi kuota awal jika tabel kuota_cuti_pegawai sudah dimigrasi (gunakan ID aktual dari tabel pegawai)
        if ($this->db->tableExists('kuota_cuti_pegawai')) {
            $tahunN     = (int) date('Y');
            $actualRows = $this->db->table('pegawai')->select('id')->get()->getResultArray();
            $kuotaBatch = [];
            foreach ($actualRows as $r) {
                $kuotaBatch[] = [
                    'id_pegawai'     => (int) $r['id'],
                    'tahun'          => $tahunN,
                    'kuota_awal'     => 12,
                    'kuota_terpakai' => 0,
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => 12,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }
            if (!empty($kuotaBatch)) {
                $this->db->table('kuota_cuti_pegawai')->ignore(true)->insertBatch($kuotaBatch);
            }
        }

        // Pastikan konfigurasi_verifikator memiliki Atasan Langsung & Pejabat Berwenang aktif saat fresh install
        if ($this->db->tableExists('konfigurasi_verifikator')) {
            $today = date('Y-m-d');

            $activeAtasan = $this->db->table('konfigurasi_verifikator')
                ->where('jenis_peran', 'Atasan Langsung')
                ->where('is_active', 1)
                ->get()
                ->getRowArray();

            if (!$activeAtasan) {
                $atasan = $this->db->table('pegawai')
                    ->where('role', 'Atasan Langsung')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getRowArray();

                if ($atasan) {
                    $this->db->table('konfigurasi_verifikator')->insert([
                        'jenis_peran'     => 'Atasan Langsung',
                        'urutan_tahap'    => 1,
                        'id_pegawai'      => (int) $atasan['id'],
                        'berlaku_mulai'   => $today,
                        'berlaku_selesai' => null,
                        'is_active'       => 1,
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                }
            }

            $activePejabat = $this->db->table('konfigurasi_verifikator')
                ->where('jenis_peran', 'Pejabat Berwenang')
                ->where('is_active', 1)
                ->get()
                ->getRowArray();

            if (!$activePejabat) {
                $pejabat = $this->db->table('pegawai')
                    ->groupStart()
                        ->where('jabatan', 'Ketua')
                        ->orWhere('jabatan', 'Ketua Pengadilan Tinggi Pontianak')
                        ->orWhere('role', 'Pejabat Berwenang')
                    ->groupEnd()
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getRowArray();

                if ($pejabat) {
                    $this->db->table('konfigurasi_verifikator')->insert([
                        'jenis_peran'     => 'Pejabat Berwenang',
                        'urutan_tahap'    => 2,
                        'id_pegawai'      => (int) $pejabat['id'],
                        'berlaku_mulai'   => $today,
                        'berlaku_selesai' => null,
                        'is_active'       => 1,
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                }
            }
        }
    }

    private function hitungTmtDariNip(string $nip): ?string
    {
        if (strlen($nip) !== 18 || !ctype_digit($nip)) {
            return null;
        }
        $year  = (int) substr($nip, 8, 4);
        $month = (int) substr($nip, 12, 2);
        if ($year >= 1960 && $year <= (int) date('Y') && $month >= 1 && $month <= 12) {
            return sprintf('%04d-%02d-01', $year, $month);
        }
        return null;
    }

    /**
     * Menghitung perkiraan masa kerja dari NIP 18 digit (TMT CPNS/PPPK)
     */
    private function hitungMasaKerjaDariNip(string $nip): string
    {
        if (strlen($nip) !== 18 || !ctype_digit($nip)) {
            return '-';
        }

        $tmtYear  = (int) substr($nip, 8, 4);
        $tmtMonth = (int) substr($nip, 12, 2);
        $curYear  = (int) date('Y');
        $curMonth = (int) date('n');

        if ($tmtYear < 1960 || $tmtYear > $curYear) {
            return '-';
        }

        // Untuk NIP PPPK (kode bulan 21), hitung berdasarkan tahun pengangkatan
        if ($tmtMonth < 1 || $tmtMonth > 12) {
            $tahun = max(0, $curYear - $tmtYear);
            return $tahun . ' Tahun';
        }

        $totalBulan = (($curYear - $tmtYear) * 12) + ($curMonth - $tmtMonth);
        if ($totalBulan < 0) {
            return '0 Tahun';
        }

        $tahun = intdiv($totalBulan, 12);
        $bulan = $totalBulan % 12;

        return $tahun . ' Tahun ' . $bulan . ' Bulan';
    }
}
