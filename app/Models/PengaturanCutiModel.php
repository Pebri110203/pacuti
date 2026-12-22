<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanCutiModel extends Model
{
    protected $table            = 'master_jenis_cuti';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_cuti',
        'nama_jenis_cuti',
        'satuan_default',
        'min_masa_kerja_bulan',
        'max_durasi',
        'satuan_max_durasi',
        'memotong_cuti_tahunan',
        'batas_hari_tanpa_lampiran',
        'butuh_keterangan_medis',
        'butuh_persetujuan_pejabat',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil konfigurasi aturan cuti aktif dari master_jenis_cuti.
     */
    public function getSettings(): array
    {
        $defaults = [
            'cuti_bersama_potong_tahunan' => 0,
            'cltn_min_masa_kerja_tahun'   => 5,
            'cltn_max_durasi_bulan'       => 36,
        ];

        try {
            $rows = $this->whereIn('kode_cuti', ['BERSAMA', 'CLTN'])->findAll();
            $byKode = [];
            foreach ($rows as $row) {
                $byKode[$row['kode_cuti']] = $row;
            }

            $bersama = $byKode['BERSAMA'] ?? null;
            $cltn    = $byKode['CLTN'] ?? null;

            return [
                'cuti_bersama_potong_tahunan' => !empty($bersama['memotong_cuti_tahunan']) ? 1 : 0,
                'cltn_min_masa_kerja_tahun'   => $cltn ? max(0, intdiv((int) $cltn['min_masa_kerja_bulan'], 12)) : 5,
                'cltn_max_durasi_bulan'       => $cltn ? max(1, (int) ($cltn['max_durasi'] ?? 36)) : 36,
                'updated_at'                  => $cltn['updated_at'] ?? ($bersama['updated_at'] ?? null),
            ];
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Memperbarui konfigurasi Cuti Bersama & CLTN langsung di master_jenis_cuti.
     */
    public function updateSettings(array $data): bool
    {
        $now        = date('Y-m-d H:i:s');
        $potong     = !empty($data['cuti_bersama_potong_tahunan']) ? 1 : 0;
        $minTahun   = max(0, (int) ($data['cltn_min_masa_kerja_tahun'] ?? 5));
        $maxBulan   = max(1, (int) ($data['cltn_max_durasi_bulan'] ?? 36));

        $ok1 = $this->db->table('master_jenis_cuti')
            ->where('kode_cuti', 'BERSAMA')
            ->update([
                'memotong_cuti_tahunan' => $potong,
                'updated_at'            => $now,
            ]);

        $ok2 = $this->db->table('master_jenis_cuti')
            ->where('kode_cuti', 'CLTN')
            ->update([
                'min_masa_kerja_bulan' => $minTahun * 12,
                'max_durasi'           => $maxBulan,
                'updated_at'           => $now,
            ]);

        return (bool) ($ok1 && $ok2);
    }

    /**
     * Mengambil ID jenis cuti dari master_jenis_cuti berdasarkan nama.
     */
    public function getJenisIdByNama(string $namaJenis): ?int
    {
        $row = $this->where('nama_jenis_cuti', $namaJenis)->first();
        return $row ? (int) $row['id'] : null;
    }

    /**
     * Mengambil daftar verifikator aktif berdasarkan jenis peran dari konfigurasi_verifikator.
     */
    public function getVerifikatorAktif(string $jenisPeran): array
    {
        $today = date('Y-m-d');
        $rows  = $this->db->table('konfigurasi_verifikator AS kv')
            ->select('p.*, kv.id AS config_id, kv.jenis_peran, kv.urutan_tahap, kv.berlaku_mulai, kv.berlaku_selesai')
            ->join('pegawai AS p', 'p.id = kv.id_pegawai', 'inner')
            ->where('kv.jenis_peran', $jenisPeran)
            ->where('kv.is_active', 1)
            ->where('kv.berlaku_mulai <=', $today)
            ->groupStart()
                ->where('kv.berlaku_selesai IS NULL', null, false)
                ->orWhere('kv.berlaku_selesai >=', $today)
            ->groupEnd()
            ->orderBy('kv.urutan_tahap', 'ASC')
            ->orderBy('kv.id', 'ASC')
            ->get()
            ->getResultArray();

        if (!empty($rows)) {
            return $rows;
        }

        // Fallback aman jika konfigurasi belum diisi: baca pegawai berdasarkan role
        return $this->db->table('pegawai')
            ->where('role', $jenisPeran)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Memeriksa apakah pegawai merupakan verifikator aktif pada konfigurasi_verifikator.
     */
    public function isVerifikatorAktif(int $idPegawai, ?string $jenisPeran = null): bool
    {
        $peranList = $jenisPeran !== null ? [$jenisPeran] : ['Atasan Langsung', 'Pejabat Berwenang'];
        foreach ($peranList as $peran) {
            foreach ($this->getVerifikatorAktif($peran) as $v) {
                if ((int) $v['id'] === $idPegawai) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Menetapkan pegawai aktif sebagai verifikator untuk jenis peran tertentu (menggantikan hardcode NIP).
     */
    public function setVerifikatorAktif(string $jenisPeran, int $idPegawai, int $urutanTahap = 1): bool
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();
        try {
            $this->db->table('konfigurasi_verifikator')
                ->where('jenis_peran', $jenisPeran)
                ->where('is_active', 1)
                ->update([
                    'is_active'       => 0,
                    'berlaku_selesai' => date('Y-m-d'),
                    'updated_at'      => $now,
                ]);

            $this->db->table('konfigurasi_verifikator')->insert([
                'jenis_peran'     => $jenisPeran,
                'urutan_tahap'    => $urutanTahap,
                'id_pegawai'      => $idPegawai,
                'berlaku_mulai'   => date('Y-m-d'),
                'berlaku_selesai' => null,
                'is_active'       => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);

            // Sinkronkan role pegawai terpilih (kecuali Admin agar tidak kehilangan hak admin)
            $pegawai = $this->db->table('pegawai')->where('id', $idPegawai)->get()->getRowArray();
            if ($pegawai && ($pegawai['role'] ?? '') !== 'Admin') {
                $this->db->table('pegawai')->where('id', $idPegawai)->update([
                    'role'       => $jenisPeran,
                    'updated_at' => $now,
                ]);
            }

            $this->db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return false;
        }
    }

    /**
     * Mengambil daftar hari libur nasional.
     */
    public function getHariLibur(?int $tahun = null): array
    {
        if (!$this->db->tableExists('hari_libur')) {
            return [];
        }

        $builder = $this->db->table('hari_libur')->orderBy('tanggal', 'ASC');
        if ($tahun !== null) {
            $builder->where('tanggal >=', sprintf('%04d-01-01', $tahun))
                ->where('tanggal <=', sprintf('%04d-12-31', $tahun));
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Mengambil daftar string tanggal 'YYYY-MM-DD' dari master hari libur.
     *
     * @return string[]
     */
    public function getHariLiburDates(?string $start = null, ?string $end = null): array
    {
        if (!$this->db->tableExists('hari_libur')) {
            return [];
        }

        $builder = $this->db->table('hari_libur')->select('tanggal')->orderBy('tanggal', 'ASC');
        if ($start !== null && $start !== '') {
            $builder->where('tanggal >=', $start);
        }
        if ($end !== null && $end !== '') {
            $builder->where('tanggal <=', $end);
        }

        return array_map(static fn ($r) => (string) $r['tanggal'], $builder->get()->getResultArray());
    }

    public function addHariLibur(string $tanggal, string $keterangan, bool $isCutiBersama = false): bool
    {
        $now      = date('Y-m-d H:i:s');
        $existing = $this->db->table('hari_libur')->where('tanggal', $tanggal)->get()->getRowArray();
        if ($existing) {
            return (bool) $this->db->table('hari_libur')->where('id', (int) $existing['id'])->update([
                'keterangan'      => trim($keterangan),
                'is_cuti_bersama' => $isCutiBersama ? 1 : 0,
                'updated_at'      => $now,
            ]);
        }

        return (bool) $this->db->table('hari_libur')->insert([
            'tanggal'         => $tanggal,
            'keterangan'      => trim($keterangan),
            'is_cuti_bersama' => $isCutiBersama ? 1 : 0,
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);
    }

    public function deleteHariLibur(int $id): bool
    {
        return (bool) $this->db->table('hari_libur')->where('id', $id)->delete();
    }
}
