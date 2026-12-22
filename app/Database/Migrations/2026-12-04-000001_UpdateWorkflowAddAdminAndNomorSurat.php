<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateWorkflowAddAdminAndNomorSurat extends Migration
{
    public function up()
    {
        // 1. Tambah kolom nomor_surat pada tabel pengajuan_cuti jika belum ada
        if (!$this->db->fieldExists('nomor_surat', 'pengajuan_cuti')) {
            $this->forge->addColumn('pengajuan_cuti', [
                'nomor_surat' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'id_pegawai',
                ],
            ]);
        }

        // 2. Perbarui constraint role pada tabel pegawai agar mendukung role 'Admin'
        $driver = $this->db->DBDriver;
        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = OFF');
            $this->db->query('DROP TABLE IF EXISTS pegawai_new');
            $this->db->query("
                CREATE TABLE `pegawai_new` (
                    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                    `nip` VARCHAR NOT NULL UNIQUE,
                    `nama` VARCHAR NOT NULL,
                    `jabatan` VARCHAR NOT NULL,
                    `golongan_ruang` VARCHAR NOT NULL,
                    `unit_kerja` VARCHAR NOT NULL,
                    `masa_kerja` VARCHAR NOT NULL,
                    `role` TEXT CHECK(`role` IN ('Pegawai','Atasan Langsung','Pejabat Berwenang','Admin')) NOT NULL DEFAULT 'Pegawai',
                    `sisa_cuti_n_2` INT NOT NULL DEFAULT 0,
                    `sisa_cuti_n_1` INT NOT NULL DEFAULT 0,
                    `sisa_cuti_n` INT NOT NULL DEFAULT 12,
                    `nomor_telepon` VARCHAR NULL,
                    `alamat` TEXT NULL,
                    `created_at` DATETIME NULL,
                    `updated_at` DATETIME NULL,
                    `password` VARCHAR NULL
                )
            ");
            $this->db->query("
                INSERT INTO `pegawai_new` (
                    id, nip, nama, jabatan, golongan_ruang, unit_kerja, masa_kerja, role,
                    sisa_cuti_n_2, sisa_cuti_n_1, sisa_cuti_n, nomor_telepon, alamat,
                    created_at, updated_at, password
                )
                SELECT
                    id, nip, nama, jabatan, golongan_ruang, unit_kerja, masa_kerja, role,
                    sisa_cuti_n_2, sisa_cuti_n_1, sisa_cuti_n, nomor_telepon, alamat,
                    created_at, updated_at, password
                FROM `pegawai`
            ");
            $this->db->query('DROP TABLE `pegawai`');
            $this->db->query('ALTER TABLE `pegawai_new` RENAME TO `pegawai`');
            $this->db->query('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'MySQLi') {
            $this->db->query("
                ALTER TABLE `pegawai`
                MODIFY COLUMN `role` ENUM('Pegawai','Atasan Langsung','Pejabat Berwenang','Admin') NOT NULL DEFAULT 'Pegawai'
            ");
        }

        // 3. Migrasi status lama 'Disetujui Atasan' -> 'Disetujui' karena tahap 3 telah dihapus
        $this->db->table('pengajuan_cuti')
            ->where('status_akhir', 'Disetujui Atasan')
            ->update(['status_akhir' => 'Disetujui']);

        // 4. Buat 1 akun khusus Admin jika belum ada
        $existingAdmin = $this->db->table('pegawai')->where('nip', 'admin')->get()->getRowArray();
        if (!$existingAdmin) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('pegawai')->insert([
                'nip'            => 'admin',
                'nama'           => 'Administrator Sistem',
                'jabatan'        => 'Administrator',
                'golongan_ruang' => '-',
                'unit_kerja'     => 'Pengadilan Tinggi Pontianak',
                'masa_kerja'     => '-',
                'role'           => 'Admin',
                'sisa_cuti_n_2'  => 0,
                'sisa_cuti_n_1'  => 0,
                'sisa_cuti_n'    => 12,
                'nomor_telepon'  => '-',
                'alamat'         => 'Jl. Jenderal Ahmad Yani No. 12, Pontianak',
                'password'       => password_hash('admin123', PASSWORD_BCRYPT),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }
    }

    public function down()
    {
        $this->db->table('pegawai')->where('nip', 'admin')->delete();

        if ($this->db->fieldExists('nomor_surat', 'pengajuan_cuti')) {
            $this->forge->dropColumn('pengajuan_cuti', 'nomor_surat');
        }
    }
}
