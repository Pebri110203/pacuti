<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanCutiModel extends Model
{
    protected $table            = 'pengajuan_cuti';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_registrasi',
        'id_pegawai',
        'nomor_surat',
        'id_jenis_cuti',
        'alasan_cuti',
        'lama_cuti',
        'satuan_lama_cuti',
        'tanggal_mulai',
        'tanggal_selesai',
        'alamat_selama_cuti',
        'nomor_telepon',
        'status_akhir',
        'tanggal_pengajuan',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id_pegawai'         => 'required|is_natural_no_zero',
        'id_jenis_cuti'      => 'required|is_natural_no_zero',
        'alasan_cuti'        => 'required|min_length[5]',
        'lama_cuti'          => 'required|is_natural_no_zero',
        'satuan_lama_cuti'   => 'required|in_list[Hari,Bulan,Tahun]',
        'tanggal_mulai'      => 'required|valid_date',
        'tanggal_selesai'    => 'required|valid_date',
        'alamat_selama_cuti' => 'required|min_length[5]',
        'nomor_telepon'      => 'required|min_length[6]|max_length[30]',
    ];

    /**
     * Menghasilkan kode registrasi unik format CUTI-YYYYMMDD-XXXX.
     */
    public function generateKodeRegistrasi(): string
    {
        $prefix = 'CUTI-' . date('Ymd') . '-';
        $last   = $this->select('kode_registrasi')
            ->like('kode_registrasi', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $seq = 1;
        if ($last && preg_match('/-(\d+)$/', (string) $last['kode_registrasi'], $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        do {
            $kode   = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $exists = $this->where('kode_registrasi', $kode)->countAllResults() > 0;
            $seq++;
        } while ($exists);

        return $kode;
    }

    /**
     * Query dasar JOIN seluruh tabel ternormalisasi dengan alias kompatibel untuk Views & Controller.
     */
    private function baseJoinedBuilder()
    {
        $latestLampiranSub = '(SELECT l1.id_pengajuan_cuti, l1.nama_file_simpan FROM pengajuan_cuti_lampiran l1 '
            . 'INNER JOIN (SELECT id_pengajuan_cuti, MAX(id) AS max_id FROM pengajuan_cuti_lampiran GROUP BY id_pengajuan_cuti) l2 '
            . 'ON l1.id = l2.max_id) AS pcl';

        return $this->select('pengajuan_cuti.*,
                mjc.kode_cuti, mjc.nama_jenis_cuti AS jenis_cuti,
                pcc.tahun_n, pcc.snapshot_sisa_n_2 AS sisa_n_2, pcc.snapshot_sisa_n_1 AS sisa_n_1,
                pcc.snapshot_sisa_n AS sisa_n, pcc.snapshot_total_sisa AS catatan_cuti_tahunan_sisa,
                pcc.kebijakan_cuti_bersama_potong, pcc.keterangan_cuti_lainnya,
                pcm.keterangan_medis,
                pcl.nama_file_simpan AS lampiran_surat_dokter,
                pcp.id_verifikator AS id_atasan_langsung,
                COALESCE(pcp.status_keputusan, \'Menunggu\') AS status_atasan_langsung,
                pcp.catatan AS catatan_atasan_langsung,
                pcp.tanggal_keputusan AS tanggal_pertimbangan_atasan,
                pemohon.nama AS nama_pegawai, pemohon.nip AS nip_pegawai, pemohon.jabatan AS jabatan_pegawai,
                pemohon.golongan_ruang AS golongan_pegawai, pemohon.unit_kerja AS unit_kerja_pegawai,
                pemohon.masa_kerja AS masa_kerja_pegawai, pemohon.tanggal_mulai_kerja AS tanggal_mulai_kerja_pegawai,
                atasan.nama AS nama_atasan, atasan.nip AS nip_atasan, atasan.jabatan AS jabatan_atasan', false)
            ->join('master_jenis_cuti AS mjc', 'mjc.id = pengajuan_cuti.id_jenis_cuti', 'left')
            ->join('pengajuan_cuti_catatan AS pcc', 'pcc.id_pengajuan_cuti = pengajuan_cuti.id', 'left')
            ->join('pengajuan_cuti_medis AS pcm', 'pcm.id_pengajuan_cuti = pengajuan_cuti.id', 'left')
            ->join($latestLampiranSub, 'pcl.id_pengajuan_cuti = pengajuan_cuti.id', 'left', false)
            ->join('pengajuan_cuti_persetujuan AS pcp', 'pcp.id_pengajuan_cuti = pengajuan_cuti.id AND pcp.urutan_tahap = 1 AND pcp.is_aktif = 1', 'left')
            ->join('pegawai AS pemohon', 'pemohon.id = pengajuan_cuti.id_pegawai', 'left')
            ->join('pegawai AS atasan', 'atasan.id = pcp.id_verifikator', 'left');
    }

    /**
     * Mengambil detail lengkap pengajuan cuti beserta ringkasan potongan kuota dari ledger mutasi.
     */
    public function getDetail(int $id): ?array
    {
        $row = $this->baseJoinedBuilder()
            ->where('pengajuan_cuti.id', $id)
            ->first();

        if (!$row) {
            return null;
        }

        $deduction = $this->getDeductionByPengajuan($id, (int) ($row['tahun_n'] ?? date('Y')));
        $row['memotong_cuti_tahunan'] = $deduction['deducted'] ? 1 : 0;
        $row['potong_n_2']            = $deduction['n_2'];
        $row['potong_n_1']            = $deduction['n_1'];
        $row['potong_n']              = $deduction['n'];
        $row['potong_total']          = $deduction['total'];

        return $row;
    }

    /**
     * Menghitung jumlah pengajuan per tab dengan query agregasi ringan (pengganti 3x load seluruh tabel).
     *
     * @return array{my_requests: int, pending_atasan: int, completed: int}
     */
    public function getTabCounts(int $viewerId, string $viewerRole): array
    {
        $myRequests = (int) $this->db->table('pengajuan_cuti')
            ->where('id_pegawai', $viewerId)
            ->countAllResults();

        $builder = $this->db->table('pengajuan_cuti AS pc')
            ->select("SUM(CASE WHEN COALESCE(pcp.status_keputusan, 'Menunggu') = 'Menunggu' THEN 1 ELSE 0 END) AS pending_cnt,
                      SUM(CASE WHEN COALESCE(pcp.status_keputusan, 'Menunggu') != 'Menunggu' THEN 1 ELSE 0 END) AS completed_cnt", false)
            ->join('pengajuan_cuti_persetujuan AS pcp', 'pcp.id_pengajuan_cuti = pc.id AND pcp.urutan_tahap = 1 AND pcp.is_aktif = 1', 'left');

        if ($viewerRole !== 'Admin') {
            if (in_array($viewerRole, ['Atasan Langsung', 'Pejabat Berwenang'], true)) {
                $builder->groupStart()
                    ->where('pc.id_pegawai', $viewerId)
                    ->orWhere('pcp.id_verifikator', $viewerId)
                ->groupEnd();
            } else {
                $builder->where('pc.id_pegawai', $viewerId);
            }
        }

        $row = $builder->get()->getRowArray();

        return [
            'my_requests'    => $myRequests,
            'pending_atasan' => (int) ($row['pending_cnt'] ?? 0),
            'completed'      => (int) ($row['completed_cnt'] ?? 0),
        ];
    }

    /**
     * Mengambil daftar pengajuan cuti sesuai hak akses viewer dengan dukungan filter & pagination.
     */
    public function getDaftarPengajuan(
        ?string $statusFilter = null,
        ?int $idPegawai = null,
        ?int $viewerId = null,
        ?string $viewerRole = null,
        array $filters = [],
        ?int $perPage = null
    ): array {
        $builder = $this->baseJoinedBuilder();

        if ($idPegawai !== null) {
            $builder->where('pengajuan_cuti.id_pegawai', $idPegawai);
        } elseif ($viewerRole === 'Admin') {
            // Admin melihat seluruh pengajuan
        } elseif ($viewerId !== null) {
            if (in_array($viewerRole, ['Atasan Langsung', 'Pejabat Berwenang'], true)) {
                $builder->groupStart()
                    ->where('pengajuan_cuti.id_pegawai', $viewerId)
                    ->orWhere('pcp.id_verifikator', $viewerId)
                ->groupEnd();
            } else {
                $builder->where('pengajuan_cuti.id_pegawai', $viewerId);
            }
        }

        if ($statusFilter !== null && $statusFilter !== '') {
            if ($statusFilter === 'menunggu_atasan') {
                $builder->where('pcp.status_keputusan', 'Menunggu');
            } elseif ($statusFilter === 'selesai') {
                $builder->where('pcp.status_keputusan !=', 'Menunggu');
            }
        }

        $keyword = trim((string) ($filters['q'] ?? ''));
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('pemohon.nama', $keyword)
                ->orLike('pemohon.nip', $keyword)
                ->orLike('pengajuan_cuti.kode_registrasi', $keyword)
                ->orLike('pengajuan_cuti.nomor_surat', $keyword)
                ->orLike('pengajuan_cuti.alasan_cuti', $keyword)
            ->groupEnd();
        }

        $jenis = trim((string) ($filters['jenis_cuti'] ?? ''));
        if ($jenis !== '') {
            $builder->where('mjc.nama_jenis_cuti', $jenis);
        }

        $bulan = trim((string) ($filters['bulan'] ?? ''));
        if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $startMonth = $bulan . '-01';
            $endMonth   = date('Y-m-t', strtotime($startMonth));
            $builder->where('pengajuan_cuti.tanggal_mulai <=', $endMonth)
                ->where('pengajuan_cuti.tanggal_selesai >=', $startMonth);
        }

        $builder->orderBy('pengajuan_cuti.id', 'DESC');
        $rows = $perPage !== null ? $builder->paginate($perPage) : $builder->findAll();
        if (empty($rows)) {
            return [];
        }

        // Batch ambil total potongan netto dari mutasi_kuota_cuti (1 query)
        $ids = array_map(static fn ($r) => (int) $r['id'], $rows);
        $mutasiRows = $this->db->table('mutasi_kuota_cuti')
            ->select('id_pengajuan_cuti, SUM(jumlah_hari) AS net_hari', false)
            ->whereIn('id_pengajuan_cuti', $ids)
            ->groupBy('id_pengajuan_cuti')
            ->get()
            ->getResultArray();

        $potongMap = [];
        foreach ($mutasiRows as $m) {
            $net = (int) $m['net_hari'];
            if ($net < 0) {
                $potongMap[(int) $m['id_pengajuan_cuti']] = abs($net);
            }
        }

        foreach ($rows as &$r) {
            $totalPotong = $potongMap[(int) $r['id']] ?? 0;
            $r['memotong_cuti_tahunan'] = $totalPotong > 0 ? 1 : 0;
            $r['potong_total']          = $totalPotong;
        }
        unset($r);

        return $rows;
    }

    /**
     * Memeriksa apakah pegawai sudah mengambil Cuti Besar yang disetujui pada tahun berjalan (BKN 24/2017).
     */
    public function hasCutiBesarDisetujuiDiTahun(int $idPegawai, int $tahun, ?int $excludeId = null): bool
    {
        $startYear = sprintf('%04d-01-01', $tahun);
        $endYear   = sprintf('%04d-12-31', $tahun);

        $builder = $this->db->table('pengajuan_cuti AS pc')
            ->join('master_jenis_cuti AS mjc', 'mjc.id = pc.id_jenis_cuti', 'inner')
            ->where('pc.id_pegawai', $idPegawai)
            ->where('mjc.kode_cuti', 'BESAR')
            ->where('pc.status_akhir', 'Disetujui')
            ->where('pc.tanggal_mulai <=', $endYear)
            ->where('pc.tanggal_selesai >=', $startYear);

        if ($excludeId !== null) {
            $builder->where('pc.id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Menghasilkan saran nomor surat otomatis pola NNN/KPT.W17-U/KP5.3/{ROMAWI}/{TAHUN}.
     */
    public function suggestNomorSurat(?string $tanggal = null): string
    {
        $ts      = $tanggal ? (strtotime($tanggal) ?: time()) : time();
        $tahun   = (int) date('Y', $ts);
        $bulan   = (int) date('n', $ts);
        $romawi  = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $blnRom  = $romawi[$bulan] ?? 'I';

        $countTahun = (int) $this->db->table('pengajuan_cuti')
            ->where('nomor_surat IS NOT NULL', null, false)
            ->where('nomor_surat !=', '')
            ->like('nomor_surat', '/' . $tahun, 'before')
            ->countAllResults();

        return sprintf('%03d/KPT.W17-U/KP5.3/%s/%04d', $countTahun + 1, $blnRom, $tahun);
    }

    /**
     * Mengambil data laporan & jadwal cuti per periode (tahun / bulan) untuk kalender & export.
     */
    public function getLaporanPeriode(int $tahun, ?int $bulan = null, ?string $jenisCuti = null, ?string $status = null): array
    {
        $start = $bulan !== null
            ? sprintf('%04d-%02d-01', $tahun, $bulan)
            : sprintf('%04d-01-01', $tahun);
        $end = $bulan !== null
            ? date('Y-m-t', strtotime($start))
            : sprintf('%04d-12-31', $tahun);

        $builder = $this->baseJoinedBuilder()
            ->where('pengajuan_cuti.tanggal_mulai <=', $end)
            ->where('pengajuan_cuti.tanggal_selesai >=', $start);

        if ($jenisCuti !== null && $jenisCuti !== '') {
            $builder->where('mjc.nama_jenis_cuti', $jenisCuti);
        }
        if ($status !== null && $status !== '') {
            $builder->where('pengajuan_cuti.status_akhir', $status);
        }

        return $builder->orderBy('pengajuan_cuti.tanggal_mulai', 'ASC')->findAll();
    }

    /**
     * Menghitung potongan netto kuota cuti tahunan untuk 1 pengajuan langsung dari ledger mutasi_kuota_cuti.
     *
     * @return array{deducted: bool, n_2: int, n_1: int, n: int, total: int, by_year: array<int, int>}
     */
    public function getDeductionByPengajuan(int $idPengajuan, ?int $tahunBasis = null): array
    {
        $rows = $this->db->table('mutasi_kuota_cuti AS m')
            ->select('k.tahun, SUM(m.jumlah_hari) AS net_hari', false)
            ->join('kuota_cuti_pegawai AS k', 'k.id = m.id_kuota_cuti', 'inner')
            ->where('m.id_pengajuan_cuti', $idPengajuan)
            ->groupBy('k.tahun')
            ->get()
            ->getResultArray();

        $tahunN  = $tahunBasis ?? (int) date('Y');
        $byYear  = [];
        $total   = 0;

        foreach ($rows as $r) {
            $net = (int) $r['net_hari'];
            if ($net < 0) {
                $hari               = abs($net);
                $byYear[(int) $r['tahun']] = $hari;
                $total             += $hari;
            }
        }

        return [
            'deducted' => $total > 0,
            'n_2'      => $byYear[$tahunN - 2] ?? 0,
            'n_1'      => $byYear[$tahunN - 1] ?? 0,
            'n'        => $byYear[$tahunN] ?? 0,
            'total'    => $total,
            'by_year'  => $byYear,
        ];
    }

    /**
     * Memeriksa apakah terdapat pengajuan cuti lain milik pegawai yang rentang tanggalnya tumpang tindih.
     */
    public function hasOverlap(int $idPegawai, string $tglMulai, string $tglSelesai, ?int $excludeId = null): ?array
    {
        $builder = $this->select('pengajuan_cuti.id, pengajuan_cuti.kode_registrasi, pengajuan_cuti.tanggal_mulai, pengajuan_cuti.tanggal_selesai, pengajuan_cuti.status_akhir, mjc.nama_jenis_cuti AS jenis_cuti')
            ->join('master_jenis_cuti AS mjc', 'mjc.id = pengajuan_cuti.id_jenis_cuti', 'left')
            ->where('pengajuan_cuti.id_pegawai', $idPegawai)
            ->whereIn('pengajuan_cuti.status_akhir', ['Diajukan', 'Disetujui', 'Perubahan', 'Ditangguhkan'])
            ->where('pengajuan_cuti.tanggal_mulai <=', $tglSelesai)
            ->where('pengajuan_cuti.tanggal_selesai >=', $tglMulai);

        if ($excludeId !== null) {
            $builder->where('pengajuan_cuti.id !=', $excludeId);
        }

        return $builder->first() ?: null;
    }

    /**
     * Menghitung total hari cuti tahunan (dan cuti bersama saat mode potong aktif) yang masih antri verifikasi
     * agar pegawai tidak bisa mengajukan melebihi sisa kuota secara paralel.
     */
    public function getPendingTahunanDays(
        int $idPegawai,
        ?int $excludeId = null,
        bool $cutiBersamaPotong = false,
        array $hariLibur = []
    ): int {
        $kodeList = ['TAHUNAN'];
        if ($cutiBersamaPotong) {
            $kodeList[] = 'BERSAMA';
        }

        $builder = $this->select('pengajuan_cuti.lama_cuti, pengajuan_cuti.satuan_lama_cuti, pengajuan_cuti.tanggal_mulai, pengajuan_cuti.tanggal_selesai')
            ->join('master_jenis_cuti AS mjc', 'mjc.id = pengajuan_cuti.id_jenis_cuti', 'inner')
            ->where('pengajuan_cuti.id_pegawai', $idPegawai)
            ->whereIn('pengajuan_cuti.status_akhir', ['Diajukan', 'Perubahan'])
            ->whereIn('mjc.kode_cuti', $kodeList);

        if ($excludeId !== null) {
            $builder->where('pengajuan_cuti.id !=', $excludeId);
        }

        $rows    = $builder->findAll();
        $service = new \App\Libraries\AturanCutiService();
        $total   = 0;
        foreach ($rows as $row) {
            $total += $service->hitungHariPotong(
                (int) $row['lama_cuti'],
                (string) $row['satuan_lama_cuti'],
                (string) $row['tanggal_mulai'],
                (string) $row['tanggal_selesai'],
                $hariLibur
            );
        }

        return $total;
    }

    /**
     * Mengambil riwayat khusus Cuti Di Luar Tanggungan Negara (CLTN) milik pegawai.
     */
    public function getRiwayatCltn(int $idPegawai, ?int $excludeId = null): array
    {
        $builder = $this->select('pengajuan_cuti.*')
            ->join('master_jenis_cuti AS mjc', 'mjc.id = pengajuan_cuti.id_jenis_cuti', 'inner')
            ->where('pengajuan_cuti.id_pegawai', $idPegawai)
            ->where('mjc.kode_cuti', 'CLTN');

        if ($excludeId !== null) {
            $builder->where('pengajuan_cuti.id !=', $excludeId);
        }

        return $builder->orderBy('pengajuan_cuti.id', 'DESC')->findAll();
    }

    public function upsertCatatan(int $idPengajuan, array $data): void
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->db->table('pengajuan_cuti_catatan')->where('id_pengajuan_cuti', $idPengajuan)->get()->getRowArray();
        $data['updated_at'] = $now;

        if ($existing) {
            $this->db->table('pengajuan_cuti_catatan')->where('id', (int) $existing['id'])->update($data);
            return;
        }

        $data['id_pengajuan_cuti'] = $idPengajuan;
        $data['created_at']        = $now;
        $this->db->table('pengajuan_cuti_catatan')->insert($data);
    }

    public function upsertMedis(int $idPengajuan, ?string $keteranganMedis): void
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->db->table('pengajuan_cuti_medis')->where('id_pengajuan_cuti', $idPengajuan)->get()->getRowArray();
        $trimmed  = trim((string) $keteranganMedis);

        if ($trimmed === '') {
            if ($existing) {
                $this->db->table('pengajuan_cuti_medis')->where('id', (int) $existing['id'])->delete();
            }
            return;
        }

        if ($existing) {
            $this->db->table('pengajuan_cuti_medis')->where('id', (int) $existing['id'])->update([
                'keterangan_medis' => $trimmed,
                'updated_at'       => $now,
            ]);
            return;
        }

        $this->db->table('pengajuan_cuti_medis')->insert([
            'id_pengajuan_cuti' => $idPengajuan,
            'keterangan_medis'  => $trimmed,
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);
    }

    public function replaceLampiran(int $idPengajuan, string $namaAsli, string $namaSimpan, ?string $mime, ?int $ukuran, ?int $diunggahOleh): void
    {
        $this->db->table('pengajuan_cuti_lampiran')
            ->where('id_pengajuan_cuti', $idPengajuan)
            ->where('jenis_lampiran', 'SURAT_DOKTER')
            ->delete();

        $this->db->table('pengajuan_cuti_lampiran')->insert([
            'id_pengajuan_cuti' => $idPengajuan,
            'jenis_lampiran'    => 'SURAT_DOKTER',
            'nama_file_asli'    => $namaAsli,
            'nama_file_simpan'  => $namaSimpan,
            'mime_type'         => $mime,
            'ukuran_byte'       => $ukuran,
            'diunggah_oleh'     => $diunggahOleh,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
    }

    public function upsertPersetujuanAtasan(int $idPengajuan, array $data): void
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->db->table('pengajuan_cuti_persetujuan')
            ->where('id_pengajuan_cuti', $idPengajuan)
            ->where('urutan_tahap', 1)
            ->where('is_aktif', 1)
            ->get()
            ->getRowArray();

        $data['updated_at'] = $now;
        if ($existing) {
            $this->db->table('pengajuan_cuti_persetujuan')->where('id', (int) $existing['id'])->update($data);
            return;
        }

        $this->db->table('pengajuan_cuti_persetujuan')->insert(array_merge([
            'id_pengajuan_cuti' => $idPengajuan,
            'urutan_tahap'      => 1,
            'peran_verifikator' => 'Atasan Langsung',
            'status_keputusan'  => 'Menunggu',
            'is_aktif'          => 1,
            'created_at'        => $now,
        ], $data));
    }
}
