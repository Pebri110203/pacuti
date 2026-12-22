<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPasswordToPegawaiTable extends Migration
{
    public function up()
    {
        $fields = [
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'role',
            ],
        ];
        $this->forge->addColumn('pegawai', $fields);

        // Update default password for existing pegawai records
        $defaultHash = password_hash('password123', PASSWORD_BCRYPT);
        $this->db->table('pegawai')->update(['password' => $defaultHash]);
    }

    public function down()
    {
        $this->forge->dropColumn('pegawai', 'password');
    }
}
