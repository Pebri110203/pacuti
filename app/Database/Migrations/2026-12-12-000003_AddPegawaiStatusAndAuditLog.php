<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPegawaiStatusAndAuditLog extends Migration
{
    public function up()
    {
        // 1. Tambah status aktif/nonaktif pada tabel pegawai (untuk pensiun/mutasi tanpa hapus riwayat)
        if ($this->db->tableExists('pegawai') && !$this->db->fieldExists('is_active', 'pegawai')) {
            $this->forge->addColumn('pegawai', [
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'after'      => 'role',
                ],
            ]);
        }

        // 2. Buat tabel audit_log untuk jejak aktivitas penting sistem
        if (!$this->db->tableExists('audit_log')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_aktor' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'aksi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                ],
                'entitas' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                ],
                'id_entitas' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'ringkasan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'ip_address' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 45,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['entitas', 'id_entitas']);
            $this->forge->addKey('created_at');
            $this->forge->addForeignKey('id_aktor', 'pegawai', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('audit_log', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('audit_log', true);

        if ($this->db->fieldExists('is_active', 'pegawai')) {
            $this->forge->dropColumn('pegawai', 'is_active');
        }
    }
}
