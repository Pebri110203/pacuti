<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLeaveRulesAttachmentsAndTracking extends Migration
{
    public function up()
    {
        // 1. Tambah kolom tanggal_mulai_kerja pada tabel pegawai
        if (!$this->db->fieldExists('tanggal_mulai_kerja', 'pegawai')) {
            $this->forge->addColumn('pegawai', [
                'tanggal_mulai_kerja' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'masa_kerja',
                ],
            ]);

            // Backfill tanggal_mulai_kerja dari NIP 18 digit jika format TMT CPNS valid (YYYYMM)
            $pegawaiRows = $this->db->table('pegawai')->select('id, nip')->get()->getResultArray();
            foreach ($pegawaiRows as $row) {
                $nip = (string) ($row['nip'] ?? '');
                if (strlen($nip) === 18 && ctype_digit($nip)) {
                    $year  = (int) substr($nip, 8, 4);
                    $month = (int) substr($nip, 12, 2);
                    if ($year >= 1960 && $year <= (int) date('Y') && $month >= 1 && $month <= 12) {
                        $tmtDate = sprintf('%04d-%02d-01', $year, $month);
                        $this->db->table('pegawai')
                            ->where('id', $row['id'])
                            ->update(['tanggal_mulai_kerja' => $tmtDate]);
                    }
                }
            }
        }

        // 2. Perbarui tabel pengajuan_cuti untuk mendukung 7 jenis cuti, lampiran medis, dan pelacakan pemotongan kuota
        $driver = $this->db->DBDriver;
        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = OFF');
            $this->db->query('DROP TABLE IF EXISTS `pengajuan_cuti_new`');
            $this->db->query("
                CREATE TABLE `pengajuan_cuti_new` (
                    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                    `id_pegawai` INT NOT NULL,
                    `nomor_surat` VARCHAR NULL,
                    `jenis_cuti` TEXT CHECK(`jenis_cuti` IN ('Cuti Tahunan','Cuti Besar','Cuti Sakit','Cuti Melahirkan','Cuti Karena Alasan Penting','Cuti Bersama','Cuti Di Luar Tanggungan Negara')) NOT NULL,
                    `alasan_cuti` TEXT NOT NULL,
                    `lama_cuti` INT NOT NULL,
                    `satuan_lama_cuti` TEXT CHECK(`satuan_lama_cuti` IN ('Hari','Bulan','Tahun')) NOT NULL DEFAULT 'Hari',
                    `tanggal_mulai` DATE NOT NULL,
                    `tanggal_selesai` DATE NOT NULL,
                    `catatan_cuti_tahunan_sisa` INT NOT NULL DEFAULT 0,
                    `sisa_n_2` INT NOT NULL DEFAULT 0,
                    `sisa_n_1` INT NOT NULL DEFAULT 0,
                    `sisa_n` INT NOT NULL DEFAULT 0,
                    `keterangan_cuti_lainnya` TEXT NULL,
                    `keterangan_medis` TEXT NULL,
                    `lampiran_surat_dokter` VARCHAR NULL,
                    `memotong_cuti_tahunan` INT NOT NULL DEFAULT 0,
                    `potong_n_2` INT NOT NULL DEFAULT 0,
                    `potong_n_1` INT NOT NULL DEFAULT 0,
                    `potong_n` INT NOT NULL DEFAULT 0,
                    `alamat_selama_cuti` TEXT NOT NULL,
                    `nomor_telepon` VARCHAR NOT NULL,
                    `status_atasan_langsung` TEXT CHECK(`status_atasan_langsung` IN ('Menunggu','Disetujui','Perubahan','Ditangguhkan','Tidak Disetujui')) NOT NULL DEFAULT 'Menunggu',
                    `catatan_atasan_langsung` TEXT NULL,
                    `id_atasan_langsung` INT NULL,
                    `tanggal_pertimbangan_atasan` DATETIME NULL,
                    `status_pejabat_berwenang` TEXT CHECK(`status_pejabat_berwenang` IN ('Menunggu','Disetujui','Perubahan','Ditangguhkan','Tidak Disetujui')) NOT NULL DEFAULT 'Menunggu',
                    `catatan_pejabat_berwenang` TEXT NULL,
                    `id_pejabat_berwenang` INT NULL,
                    `tanggal_keputusan_pejabat` DATETIME NULL,
                    `status_akhir` TEXT CHECK(`status_akhir` IN ('Diajukan','Disetujui Atasan','Ditolak Atasan','Disetujui','Perubahan','Ditangguhkan','Tidak Disetujui')) NOT NULL DEFAULT 'Diajukan',
                    `created_at` DATETIME NULL,
                    `updated_at` DATETIME NULL,
                    CONSTRAINT `pengajuan_cuti_id_pegawai_foreign` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                    CONSTRAINT `pengajuan_cuti_id_atasan_langsung_foreign` FOREIGN KEY (`id_atasan_langsung`) REFERENCES `pegawai`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
                    CONSTRAINT `pengajuan_cuti_id_pejabat_berwenang_foreign` FOREIGN KEY (`id_pejabat_berwenang`) REFERENCES `pegawai`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
                )
            ");

            $this->db->query("
                INSERT INTO `pengajuan_cuti_new` (
                    id, id_pegawai, nomor_surat, jenis_cuti, alasan_cuti, lama_cuti, satuan_lama_cuti,
                    tanggal_mulai, tanggal_selesai, catatan_cuti_tahunan_sisa, sisa_n_2, sisa_n_1, sisa_n,
                    keterangan_cuti_lainnya, keterangan_medis, lampiran_surat_dokter,
                    memotong_cuti_tahunan, potong_n_2, potong_n_1, potong_n,
                    alamat_selama_cuti, nomor_telepon, status_atasan_langsung, catatan_atasan_langsung,
                    id_atasan_langsung, tanggal_pertimbangan_atasan, status_pejabat_berwenang,
                    catatan_pejabat_berwenang, id_pejabat_berwenang, tanggal_keputusan_pejabat,
                    status_akhir, created_at, updated_at
                )
                SELECT
                    id, id_pegawai, nomor_surat, jenis_cuti, alasan_cuti, lama_cuti, satuan_lama_cuti,
                    tanggal_mulai, tanggal_selesai, catatan_cuti_tahunan_sisa, sisa_n_2, sisa_n_1, sisa_n,
                    keterangan_cuti_lainnya, NULL, NULL,
                    0, 0, 0, 0,
                    alamat_selama_cuti, nomor_telepon, status_atasan_langsung, catatan_atasan_langsung,
                    id_atasan_langsung, tanggal_pertimbangan_atasan, status_pejabat_berwenang,
                    catatan_pejabat_berwenang, id_pejabat_berwenang, tanggal_keputusan_pejabat,
                    status_akhir, created_at, updated_at
                FROM `pengajuan_cuti`
            ");

            $this->db->query('DROP TABLE `pengajuan_cuti`');
            $this->db->query('ALTER TABLE `pengajuan_cuti_new` RENAME TO `pengajuan_cuti`');
            $this->db->query('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'MySQLi') {
            $this->db->query("
                ALTER TABLE `pengajuan_cuti`
                MODIFY COLUMN `jenis_cuti` ENUM(
                    'Cuti Tahunan',
                    'Cuti Besar',
                    'Cuti Sakit',
                    'Cuti Melahirkan',
                    'Cuti Karena Alasan Penting',
                    'Cuti Bersama',
                    'Cuti Di Luar Tanggungan Negara'
                ) NOT NULL
            ");

            $newCols = [];
            if (!$this->db->fieldExists('keterangan_medis', 'pengajuan_cuti')) {
                $newCols['keterangan_medis'] = ['type' => 'TEXT', 'null' => true, 'after' => 'keterangan_cuti_lainnya'];
            }
            if (!$this->db->fieldExists('lampiran_surat_dokter', 'pengajuan_cuti')) {
                $newCols['lampiran_surat_dokter'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'keterangan_medis'];
            }
            if (!$this->db->fieldExists('memotong_cuti_tahunan', 'pengajuan_cuti')) {
                $newCols['memotong_cuti_tahunan'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'lampiran_surat_dokter'];
            }
            if (!$this->db->fieldExists('potong_n_2', 'pengajuan_cuti')) {
                $newCols['potong_n_2'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'memotong_cuti_tahunan'];
            }
            if (!$this->db->fieldExists('potong_n_1', 'pengajuan_cuti')) {
                $newCols['potong_n_1'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'potong_n_2'];
            }
            if (!$this->db->fieldExists('potong_n', 'pengajuan_cuti')) {
                $newCols['potong_n'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'potong_n_1'];
            }
            if (!empty($newCols)) {
                $this->forge->addColumn('pengajuan_cuti', $newCols);
            }
        }

        // 3. Buat tabel pengaturan_cuti untuk konfigurasi Cuti Bersama & CLTN
        if (!$this->db->tableExists('pengaturan_cuti')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'cuti_bersama_potong_tahunan' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'comment'    => '1 = Cuti Bersama memotong jatah Cuti Tahunan, 0 = Tidak memotong',
                ],
                'cltn_min_masa_kerja_tahun' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 5,
                ],
                'cltn_max_durasi_bulan' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 36,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('pengaturan_cuti', true);

            $now = date('Y-m-d H:i:s');
            $this->db->table('pengaturan_cuti')->insert([
                'cuti_bersama_potong_tahunan' => 0,
                'cltn_min_masa_kerja_tahun'   => 5,
                'cltn_max_durasi_bulan'       => 36,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('pengaturan_cuti')) {
            $this->forge->dropTable('pengaturan_cuti', true);
        }

        if ($this->db->fieldExists('tanggal_mulai_kerja', 'pegawai')) {
            $this->forge->dropColumn('pegawai', 'tanggal_mulai_kerja');
        }
    }
}
