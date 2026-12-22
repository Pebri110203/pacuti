<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePegawaiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nip' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'unique'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'jabatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'golongan_ruang' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'unit_kerja' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'masa_kerja' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['Pegawai', 'Atasan Langsung', 'Pejabat Berwenang'],
                'default'    => 'Pegawai',
            ],
            // Sisa Cuti Tahunan sesuai SE Sekma No. 13 Tahun 2019
            'sisa_cuti_n_2' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Sisa cuti 2 tahun sebelumnya (N-2)',
            ],
            'sisa_cuti_n_1' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Sisa cuti 1 tahun sebelumnya (N-1)',
            ],
            'sisa_cuti_n' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 12,
                'comment'    => 'Sisa cuti tahun berjalan (N)',
            ],
            'nomor_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->createTable('pegawai', true);
    }

    public function down()
    {
        $this->forge->dropTable('pegawai', true);
    }
}
