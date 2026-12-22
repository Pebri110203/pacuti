<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SetSingleAtasanLangsungStNinaMaulia extends Migration
{
    public function up()
    {
        // Ubah seluruh pengguna lain yang sebelumnya Atasan Langsung menjadi Pegawai
        $this->db->table('pegawai')
            ->where('role', 'Atasan Langsung')
            ->where('nip !=', '198611192009122005')
            ->update(['role' => 'Pegawai']);

        // Pastikan St Nina Maulia, S.T. (NIP 198611192009122005) berstatus Atasan Langsung
        $nina = $this->db->table('pegawai')
            ->where('nip', '198611192009122005')
            ->get()
            ->getRowArray();

        if ($nina) {
            $this->db->table('pegawai')
                ->where('id', $nina['id'])
                ->update([
                    'nama'    => 'St Nina Maulia, S.T.',
                    'role'    => 'Atasan Langsung',
                    'jabatan' => $nina['jabatan'] ?: 'Kepala Subbagian Kepegawaian dan Teknologi Informasi',
                ]);
        } else {
            $now = date('Y-m-d H:i:s');
            $this->db->table('pegawai')->insert([
                'nip'            => '198611192009122005',
                'nama'           => 'St Nina Maulia, S.T.',
                'jabatan'        => 'Kepala Subbagian Kepegawaian dan Teknologi Informasi',
                'golongan_ruang' => 'Penata Tk.I (III/d)',
                'unit_kerja'     => 'Pengadilan Tinggi Pontianak',
                'masa_kerja'     => '17 Tahun 0 Bulan',
                'role'           => 'Atasan Langsung',
                'sisa_cuti_n_2'  => 0,
                'sisa_cuti_n_1'  => 0,
                'sisa_cuti_n'    => 12,
                'password'       => password_hash('password123', PASSWORD_BCRYPT),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }
    }

    public function down()
    {
        // Tidak ada rollback paksa untuk penetapan role tunggal
    }
}
