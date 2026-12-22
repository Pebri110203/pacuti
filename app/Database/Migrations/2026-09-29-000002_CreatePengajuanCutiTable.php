<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengajuanCutiTable extends Migration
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
            'id_pegawai' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            // II. JENIS CUTI YANG DIAMBIL (Lampiran II SE Sekma No. 13 Tahun 2019)
            'jenis_cuti' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Cuti Tahunan',
                    'Cuti Besar',
                    'Cuti Sakit',
                    'Cuti Melahirkan',
                    'Cuti Karena Alasan Penting',
                    'Cuti Di Luar Tanggungan Negara'
                ],
            ],
            // III. ALASAN CUTI
            'alasan_cuti' => [
                'type' => 'TEXT',
            ],
            // IV. LAMANYA CUTI
            'lama_cuti' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'satuan_lama_cuti' => [
                'type'       => 'ENUM',
                'constraint' => ['Hari', 'Bulan', 'Tahun'],
                'default'    => 'Hari',
            ],
            'tanggal_mulai' => [
                'type' => 'DATE',
            ],
            'tanggal_selesai' => [
                'type' => 'DATE',
            ],
            // V. CATATAN CUTI (Snapshot data sisa cuti saat pengajuan dibuat)
            'catatan_cuti_tahunan_sisa' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Total sisa cuti tahunan (N + N-1 + N-2) saat pengajuan',
            ],
            'sisa_n_2' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Sisa cuti N-2 saat pengajuan',
            ],
            'sisa_n_1' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Sisa cuti N-1 saat pengajuan',
            ],
            'sisa_n' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Sisa cuti N saat pengajuan',
            ],
            'keterangan_cuti_lainnya' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Catatan riwayat cuti besar/sakit/melahirkan/alasan penting/CLTN',
            ],
            // VI. ALAMAT SELAMA MENJALANKAN CUTI
            'alamat_selama_cuti' => [
                'type' => 'TEXT',
            ],
            'nomor_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            // VII. PERTIMBANGAN ATASAN LANGSUNG
            'status_atasan_langsung' => [
                'type'       => 'ENUM',
                'constraint' => ['Menunggu', 'Disetujui', 'Perubahan', 'Ditangguhkan', 'Tidak Disetujui'],
                'default'    => 'Menunggu',
            ],
            'catatan_atasan_langsung' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'id_atasan_langsung' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'tanggal_pertimbangan_atasan' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            // VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI
            'status_pejabat_berwenang' => [
                'type'       => 'ENUM',
                'constraint' => ['Menunggu', 'Disetujui', 'Perubahan', 'Ditangguhkan', 'Tidak Disetujui'],
                'default'    => 'Menunggu',
            ],
            'catatan_pejabat_berwenang' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'id_pejabat_berwenang' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'tanggal_keputusan_pejabat' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            // Status Keseluruhan
            'status_akhir' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Diajukan',
                    'Disetujui Atasan',
                    'Ditolak Atasan',
                    'Disetujui',
                    'Perubahan',
                    'Ditangguhkan',
                    'Tidak Disetujui'
                ],
                'default'    => 'Diajukan',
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
        $this->forge->addForeignKey('id_pegawai', 'pegawai', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_atasan_langsung', 'pegawai', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('id_pejabat_berwenang', 'pegawai', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('pengajuan_cuti', true);
    }

    public function down()
    {
        $this->forge->dropTable('pengajuan_cuti', true);
    }
}
