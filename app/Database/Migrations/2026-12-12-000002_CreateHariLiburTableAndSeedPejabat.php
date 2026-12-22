<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHariLiburTableAndSeedPejabat extends Migration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Tabel master hari libur nasional & cuti bersama untuk perhitungan hari kerja
        if (!$this->db->tableExists('hari_libur')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'tanggal' => [
                    'type'   => 'DATE',
                    'unique' => true,
                ],
                'keterangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'is_cuti_bersama' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('hari_libur', true);
        }

        // 2. Pastikan Pejabat Berwenang aktif terdaftar di konfigurasi_verifikator (tanpa hardcode NIP)
        if ($this->db->tableExists('konfigurasi_verifikator') && $this->db->tableExists('pegawai')) {
            $existingPejabat = $this->db->table('konfigurasi_verifikator')
                ->where('jenis_peran', 'Pejabat Berwenang')
                ->where('is_active', 1)
                ->get()
                ->getRowArray();

            if (!$existingPejabat) {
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
                        'berlaku_mulai'   => date('Y-m-d'),
                        'berlaku_selesai' => null,
                        'is_active'       => 1,
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('hari_libur', true);
    }
}
