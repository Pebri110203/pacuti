<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NormalizePengajuanCutiAndQuotaTables extends Migration
{
    public function up()
    {
        $now      = date('Y-m-d H:i:s');
        $tahunN   = (int) date('Y');
        $tahunN1  = $tahunN - 1;
        $tahunN2  = $tahunN - 2;
        $driver   = $this->db->DBDriver;

        // 1. Baca konfigurasi lama dari pengaturan_cuti (jika ada)
        $oldSettings = [
            'cuti_bersama_potong_tahunan' => 0,
            'cltn_min_masa_kerja_tahun'   => 5,
            'cltn_max_durasi_bulan'       => 36,
        ];
        if ($this->db->tableExists('pengaturan_cuti')) {
            $row = $this->db->table('pengaturan_cuti')->orderBy('id', 'ASC')->get()->getRowArray();
            if ($row) {
                $oldSettings['cuti_bersama_potong_tahunan'] = !empty($row['cuti_bersama_potong_tahunan']) ? 1 : 0;
                $oldSettings['cltn_min_masa_kerja_tahun']   = max(0, (int) ($row['cltn_min_masa_kerja_tahun'] ?? 5));
                $oldSettings['cltn_max_durasi_bulan']       = max(1, (int) ($row['cltn_max_durasi_bulan'] ?? 36));
            }
        }

        // 2. Buat tabel master_jenis_cuti
        if (!$this->db->tableExists('master_jenis_cuti')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kode_cuti' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'unique'     => true,
                ],
                'nama_jenis_cuti' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'unique'     => true,
                ],
                'satuan_default' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'Hari',
                ],
                'min_masa_kerja_bulan' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'max_durasi' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'satuan_max_durasi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'memotong_cuti_tahunan' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'batas_hari_tanpa_lampiran' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'butuh_keterangan_medis' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'butuh_persetujuan_pejabat' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('master_jenis_cuti', true);

            $jenisSeed = [
                [
                    'kode_cuti'                 => 'TAHUNAN',
                    'nama_jenis_cuti'           => 'Cuti Tahunan',
                    'satuan_default'            => 'Hari',
                    'min_masa_kerja_bulan'      => 12,
                    'max_durasi'                => 12,
                    'satuan_max_durasi'         => 'Hari',
                    'memotong_cuti_tahunan'     => 1,
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'BESAR',
                    'nama_jenis_cuti'           => 'Cuti Besar',
                    'satuan_default'            => 'Bulan',
                    'min_masa_kerja_bulan'      => 60,
                    'max_durasi'                => 3,
                    'satuan_max_durasi'         => 'Bulan',
                    'memotong_cuti_tahunan'     => 0,
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'SAKIT',
                    'nama_jenis_cuti'           => 'Cuti Sakit',
                    'satuan_default'            => 'Hari',
                    'min_masa_kerja_bulan'      => 0,
                    'max_durasi'                => null,
                    'satuan_max_durasi'         => null,
                    'memotong_cuti_tahunan'     => 0,
                    'batas_hari_tanpa_lampiran' => 1,
                    'butuh_keterangan_medis'    => 1,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'MELAHIRKAN',
                    'nama_jenis_cuti'           => 'Cuti Melahirkan',
                    'satuan_default'            => 'Bulan',
                    'min_masa_kerja_bulan'      => 0,
                    'max_durasi'                => 3,
                    'satuan_max_durasi'         => 'Bulan',
                    'memotong_cuti_tahunan'     => 0,
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'ALASAN_PENTING',
                    'nama_jenis_cuti'           => 'Cuti Karena Alasan Penting',
                    'satuan_default'            => 'Hari',
                    'min_masa_kerja_bulan'      => 0,
                    'max_durasi'                => 1,
                    'satuan_max_durasi'         => 'Bulan',
                    'memotong_cuti_tahunan'     => 0,
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'BERSAMA',
                    'nama_jenis_cuti'           => 'Cuti Bersama',
                    'satuan_default'            => 'Hari',
                    'min_masa_kerja_bulan'      => 0,
                    'max_durasi'                => null,
                    'satuan_max_durasi'         => null,
                    'memotong_cuti_tahunan'     => $oldSettings['cuti_bersama_potong_tahunan'],
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
                [
                    'kode_cuti'                 => 'CLTN',
                    'nama_jenis_cuti'           => 'Cuti Di Luar Tanggungan Negara',
                    'satuan_default'            => 'Bulan',
                    'min_masa_kerja_bulan'      => $oldSettings['cltn_min_masa_kerja_tahun'] * 12,
                    'max_durasi'                => $oldSettings['cltn_max_durasi_bulan'],
                    'satuan_max_durasi'         => 'Bulan',
                    'memotong_cuti_tahunan'     => 0,
                    'batas_hari_tanpa_lampiran' => null,
                    'butuh_keterangan_medis'    => 0,
                    'butuh_persetujuan_pejabat' => 0,
                    'is_active'                 => 1,
                    'created_at'                => $now,
                    'updated_at'                => $now,
                ],
            ];
            $this->db->table('master_jenis_cuti')->insertBatch($jenisSeed);
        }

        // Ambil peta nama_jenis_cuti => id
        $jenisMap = [];
        foreach ($this->db->table('master_jenis_cuti')->get()->getResultArray() as $jRow) {
            $jenisMap[$jRow['nama_jenis_cuti']] = (int) $jRow['id'];
        }

        // 3. Buat tabel konfigurasi_verifikator (menggantikan hardcode NIP Kasubbag)
        if (!$this->db->tableExists('konfigurasi_verifikator')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'jenis_peran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'urutan_tahap' => [
                    'type'       => 'TINYINT',
                    'constraint' => 3,
                    'unsigned'   => true,
                    'default'    => 1,
                ],
                'id_pegawai' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'berlaku_mulai' => [
                    'type' => 'DATE',
                ],
                'berlaku_selesai' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['jenis_peran', 'is_active']);
            $this->forge->addForeignKey('id_pegawai', 'pegawai', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('konfigurasi_verifikator', true);

            $atasanRows = $this->db->table('pegawai')->where('role', 'Atasan Langsung')->get()->getResultArray();
            foreach ($atasanRows as $atasan) {
                $this->db->table('konfigurasi_verifikator')->insert([
                    'jenis_peran'     => 'Atasan Langsung',
                    'urutan_tahap'    => 1,
                    'id_pegawai'      => (int) $atasan['id'],
                    'berlaku_mulai'   => date('Y-m-d'),
                    'berlaku_selesai' => null,
                    'is_active'       => 1,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
            }
        }

        // 4. Buat tabel kuota_cuti_pegawai dan backfill dari kolom sisa_cuti_n* pada pegawai
        if (!$this->db->tableExists('kuota_cuti_pegawai')) {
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
                'tahun' => [
                    'type'       => 'SMALLINT',
                    'constraint' => 5,
                    'unsigned'   => true,
                ],
                'kuota_awal' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 12,
                ],
                'kuota_terpakai' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'kuota_hangus' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'sisa_kuota' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 12,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['id_pegawai', 'tahun']);
            $this->forge->addForeignKey('id_pegawai', 'pegawai', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('kuota_cuti_pegawai', true);

            $pegawaiRows = $this->db->table('pegawai')->get()->getResultArray();
            $kuotaBatch  = [];
            foreach ($pegawaiRows as $p) {
                $sisaN2 = max(0, (int) ($p['sisa_cuti_n_2'] ?? 0));
                $sisaN1 = max(0, (int) ($p['sisa_cuti_n_1'] ?? 0));
                $sisaN  = max(0, (int) ($p['sisa_cuti_n'] ?? 12));

                $kuotaBatch[] = [
                    'id_pegawai'     => (int) $p['id'],
                    'tahun'          => $tahunN2,
                    'kuota_awal'     => $sisaN2,
                    'kuota_terpakai' => 0,
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => $sisaN2,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
                $kuotaBatch[] = [
                    'id_pegawai'     => (int) $p['id'],
                    'tahun'          => $tahunN1,
                    'kuota_awal'     => $sisaN1,
                    'kuota_terpakai' => 0,
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => $sisaN1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
                $kuotaBatch[] = [
                    'id_pegawai'     => (int) $p['id'],
                    'tahun'          => $tahunN,
                    'kuota_awal'     => max(12, $sisaN),
                    'kuota_terpakai' => max(0, max(12, $sisaN) - $sisaN),
                    'kuota_hangus'   => 0,
                    'sisa_kuota'     => $sisaN,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }
            if (!empty($kuotaBatch)) {
                $this->db->table('kuota_cuti_pegawai')->insertBatch($kuotaBatch);
            }
        }

        // 5. Backup data pengajuan_cuti lama sebelum dipecah
        $oldPengajuanRows = [];
        if ($this->db->tableExists('pengajuan_cuti') && $this->db->fieldExists('status_atasan_langsung', 'pengajuan_cuti')) {
            $oldPengajuanRows = $this->db->table('pengajuan_cuti')->orderBy('id', 'ASC')->get()->getResultArray();
        }

        // 6. Rebuild tabel pengajuan_cuti menjadi tabel inti yang ramping
        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = OFF');
        } elseif ($driver === 'MySQLi') {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        }

        if ($this->db->fieldExists('status_atasan_langsung', 'pengajuan_cuti')) {
            $this->forge->dropTable('pengajuan_cuti', true);

            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kode_registrasi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'unique'     => true,
                ],
                'id_pegawai' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'nomor_surat' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'id_jenis_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'alasan_cuti' => [
                    'type' => 'TEXT',
                ],
                'lama_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'satuan_lama_cuti' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'Hari',
                ],
                'tanggal_mulai' => [
                    'type' => 'DATE',
                ],
                'tanggal_selesai' => [
                    'type' => 'DATE',
                ],
                'alamat_selama_cuti' => [
                    'type' => 'TEXT',
                ],
                'nomor_telepon' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'status_akhir' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'Diajukan',
                ],
                'tanggal_pengajuan' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['id_pegawai', 'status_akhir']);
            $this->forge->addForeignKey('id_pegawai', 'pegawai', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('id_jenis_cuti', 'master_jenis_cuti', 'id', 'RESTRICT', 'CASCADE');
            $this->forge->createTable('pengajuan_cuti', true);
        }

        // 7. Buat tabel turunan untuk memecah Bagian V, Medis, Lampiran, Persetujuan (VII & VIII), dan Ledger Mutasi
        if (!$this->db->tableExists('pengajuan_cuti_catatan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_pengajuan_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'unique'     => true,
                ],
                'tahun_n' => [
                    'type'       => 'SMALLINT',
                    'constraint' => 5,
                    'unsigned'   => true,
                ],
                'snapshot_sisa_n_2' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'snapshot_sisa_n_1' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'snapshot_sisa_n' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'snapshot_total_sisa' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'kebijakan_cuti_bersama_potong' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => true,
                ],
                'keterangan_cuti_lainnya' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'id_petugas_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'tanggal_paraf_petugas' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addForeignKey('id_pengajuan_cuti', 'pengajuan_cuti', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('id_petugas_cuti', 'pegawai', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('pengajuan_cuti_catatan', true);
        }

        if (!$this->db->tableExists('pengajuan_cuti_medis')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_pengajuan_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'unique'     => true,
                ],
                'keterangan_medis' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'nama_faskes_dokter' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'tanggal_surat_dokter' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addForeignKey('id_pengajuan_cuti', 'pengajuan_cuti', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('pengajuan_cuti_medis', true);
        }

        if (!$this->db->tableExists('pengajuan_cuti_lampiran')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_pengajuan_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'jenis_lampiran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'SURAT_DOKTER',
                ],
                'nama_file_asli' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'nama_file_simpan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'mime_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                ],
                'ukuran_byte' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'diunggah_oleh' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('id_pengajuan_cuti');
            $this->forge->addForeignKey('id_pengajuan_cuti', 'pengajuan_cuti', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('diunggah_oleh', 'pegawai', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('pengajuan_cuti_lampiran', true);
        }

        if (!$this->db->tableExists('pengajuan_cuti_persetujuan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_pengajuan_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'urutan_tahap' => [
                    'type'       => 'TINYINT',
                    'constraint' => 3,
                    'unsigned'   => true,
                    'default'    => 1,
                ],
                'peran_verifikator' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'id_verifikator' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'status_keputusan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'Menunggu',
                ],
                'catatan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'tanggal_keputusan' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'is_aktif' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['id_pengajuan_cuti', 'is_aktif', 'urutan_tahap']);
            $this->forge->addKey(['id_verifikator', 'status_keputusan']);
            $this->forge->addForeignKey('id_pengajuan_cuti', 'pengajuan_cuti', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('id_verifikator', 'pegawai', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('pengajuan_cuti_persetujuan', true);
        }

        if (!$this->db->tableExists('mutasi_kuota_cuti')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'id_kuota_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'id_pengajuan_cuti' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'jenis_mutasi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'jumlah_hari' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'saldo_sebelum' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'saldo_sesudah' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'keterangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'dibuat_oleh' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('id_kuota_cuti');
            $this->forge->addKey('id_pengajuan_cuti');
            $this->forge->addForeignKey('id_kuota_cuti', 'kuota_cuti_pegawai', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('id_pengajuan_cuti', 'pengajuan_cuti', 'id', 'SET NULL', 'CASCADE');
            $this->forge->addForeignKey('dibuat_oleh', 'pegawai', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('mutasi_kuota_cuti', true);
        }

        // 8. Migrasikan seluruh data lama pengajuan_cuti ke struktur baru (jika ada)
        foreach ($oldPengajuanRows as $old) {
            $idPengajuan = (int) $old['id'];
            $idPegawai   = (int) $old['id_pegawai'];
            $tglBuat     = $old['created_at'] ?: $now;
            $tglPrefix   = date('Ymd', strtotime($tglBuat) ?: time());
            $kodeReg     = sprintf('CUTI-%s-%04d', $tglPrefix, $idPengajuan);
            $idJenis     = $jenisMap[$old['jenis_cuti']] ?? ($jenisMap['Cuti Tahunan'] ?? 1);

            $this->db->table('pengajuan_cuti')->insert([
                'id'                 => $idPengajuan,
                'kode_registrasi'    => $kodeReg,
                'id_pegawai'         => $idPegawai,
                'nomor_surat'        => $old['nomor_surat'] ?? null,
                'id_jenis_cuti'      => $idJenis,
                'alasan_cuti'        => $old['alasan_cuti'],
                'lama_cuti'          => (int) $old['lama_cuti'],
                'satuan_lama_cuti'   => $old['satuan_lama_cuti'] ?? 'Hari',
                'tanggal_mulai'      => $old['tanggal_mulai'],
                'tanggal_selesai'    => $old['tanggal_selesai'],
                'alamat_selama_cuti' => $old['alamat_selama_cuti'],
                'nomor_telepon'      => $old['nomor_telepon'],
                'status_akhir'       => $old['status_akhir'] ?? 'Diajukan',
                'tanggal_pengajuan'  => $tglBuat,
                'created_at'         => $old['created_at'],
                'updated_at'         => $old['updated_at'],
            ]);

            $tahunPengajuan = (int) date('Y', strtotime($tglBuat) ?: time());
            $this->db->table('pengajuan_cuti_catatan')->insert([
                'id_pengajuan_cuti'              => $idPengajuan,
                'tahun_n'                        => $tahunPengajuan,
                'snapshot_sisa_n_2'              => (int) ($old['sisa_n_2'] ?? 0),
                'snapshot_sisa_n_1'              => (int) ($old['sisa_n_1'] ?? 0),
                'snapshot_sisa_n'                => (int) ($old['sisa_n'] ?? 0),
                'snapshot_total_sisa'            => (int) ($old['catatan_cuti_tahunan_sisa'] ?? 0),
                'kebijakan_cuti_bersama_potong'  => ($old['jenis_cuti'] === 'Cuti Bersama') ? (int) !empty($old['memotong_cuti_tahunan']) : null,
                'keterangan_cuti_lainnya'        => ($old['keterangan_cuti_lainnya'] ?? '') !== '' ? $old['keterangan_cuti_lainnya'] : null,
                'created_at'                     => $old['created_at'],
                'updated_at'                     => $old['updated_at'],
            ]);

            if (trim((string) ($old['keterangan_medis'] ?? '')) !== '') {
                $this->db->table('pengajuan_cuti_medis')->insert([
                    'id_pengajuan_cuti' => $idPengajuan,
                    'keterangan_medis'  => $old['keterangan_medis'],
                    'created_at'        => $old['created_at'],
                    'updated_at'        => $old['updated_at'],
                ]);
            }

            if (!empty($old['lampiran_surat_dokter'])) {
                $filename = basename((string) $old['lampiran_surat_dokter']);
                $this->db->table('pengajuan_cuti_lampiran')->insert([
                    'id_pengajuan_cuti' => $idPengajuan,
                    'jenis_lampiran'    => 'SURAT_DOKTER',
                    'nama_file_asli'    => $filename,
                    'nama_file_simpan'  => $filename,
                    'diunggah_oleh'     => $idPegawai,
                    'created_at'        => $old['created_at'] ?: $now,
                ]);
            }

            // Tahap 1: Atasan Langsung
            $this->db->table('pengajuan_cuti_persetujuan')->insert([
                'id_pengajuan_cuti' => $idPengajuan,
                'urutan_tahap'      => 1,
                'peran_verifikator' => 'Atasan Langsung',
                'id_verifikator'    => !empty($old['id_atasan_langsung']) ? (int) $old['id_atasan_langsung'] : null,
                'status_keputusan'  => $old['status_atasan_langsung'] ?? 'Menunggu',
                'catatan'           => ($old['catatan_atasan_langsung'] ?? '') !== '' ? $old['catatan_atasan_langsung'] : null,
                'tanggal_keputusan' => $old['tanggal_pertimbangan_atasan'] ?? null,
                'is_aktif'          => 1,
                'created_at'        => $old['created_at'],
                'updated_at'        => $old['updated_at'],
            ]);

            // Tahap 2 (hanya jika data historis pernah diproses Pejabat Berwenang)
            if (!empty($old['id_pejabat_berwenang']) || ($old['status_pejabat_berwenang'] ?? 'Menunggu') !== 'Menunggu') {
                $this->db->table('pengajuan_cuti_persetujuan')->insert([
                    'id_pengajuan_cuti' => $idPengajuan,
                    'urutan_tahap'      => 2,
                    'peran_verifikator' => 'Pejabat Berwenang',
                    'id_verifikator'    => !empty($old['id_pejabat_berwenang']) ? (int) $old['id_pejabat_berwenang'] : null,
                    'status_keputusan'  => $old['status_pejabat_berwenang'] ?? 'Menunggu',
                    'catatan'           => ($old['catatan_pejabat_berwenang'] ?? '') !== '' ? $old['catatan_pejabat_berwenang'] : null,
                    'tanggal_keputusan' => $old['tanggal_keputusan_pejabat'] ?? null,
                    'is_aktif'          => 1,
                    'created_at'        => $old['created_at'],
                    'updated_at'        => $old['updated_at'],
                ]);
            }

            // Backfill mutasi kuota jika data lama sudah tercatat memotong kuota
            $potongMap = [
                $tahunPengajuan - 2 => (int) ($old['potong_n_2'] ?? 0),
                $tahunPengajuan - 1 => (int) ($old['potong_n_1'] ?? 0),
                $tahunPengajuan     => (int) ($old['potong_n'] ?? 0),
            ];
            foreach ($potongMap as $thn => $hari) {
                if ($hari <= 0) {
                    continue;
                }
                $kuotaRow = $this->db->table('kuota_cuti_pegawai')
                    ->where('id_pegawai', $idPegawai)
                    ->where('tahun', $thn)
                    ->get()
                    ->getRowArray();
                if ($kuotaRow) {
                    $this->db->table('mutasi_kuota_cuti')->insert([
                        'id_kuota_cuti'     => (int) $kuotaRow['id'],
                        'id_pengajuan_cuti' => $idPengajuan,
                        'jenis_mutasi'      => 'POTONG',
                        'jumlah_hari'       => -$hari,
                        'saldo_sebelum'     => (int) $kuotaRow['sisa_kuota'] + $hari,
                        'saldo_sesudah'     => (int) $kuotaRow['sisa_kuota'],
                        'keterangan'        => 'Migrasi riwayat pemotongan kuota pengajuan #' . $idPengajuan,
                        'dibuat_oleh'       => !empty($old['id_atasan_langsung']) ? (int) $old['id_atasan_langsung'] : null,
                        'created_at'        => $old['tanggal_pertimbangan_atasan'] ?: ($old['updated_at'] ?: $now),
                    ]);
                }
            }
        }

        // 9. Hapus kolom saldo statis dari tabel pegawai (karena sudah dipindah ke kuota_cuti_pegawai)
        if ($this->db->fieldExists('sisa_cuti_n_2', 'pegawai')) {
            if ($driver === 'SQLite3') {
                // Pastikan foreign_keys OFF sebelum rebuild tabel pegawai agar ON DELETE CASCADE tidak menghapus data yang baru dimigrasikan
                $this->db->query('PRAGMA foreign_keys = OFF');
                $this->db->query('DROP TABLE IF EXISTS `pegawai_new`');
                $this->db->query("
                    CREATE TABLE `pegawai_new` (
                        `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                        `nip` VARCHAR NOT NULL UNIQUE,
                        `nama` VARCHAR NOT NULL,
                        `jabatan` VARCHAR NOT NULL,
                        `golongan_ruang` VARCHAR NOT NULL,
                        `unit_kerja` VARCHAR NOT NULL,
                        `masa_kerja` VARCHAR NOT NULL,
                        `tanggal_mulai_kerja` DATE NULL,
                        `role` TEXT CHECK(`role` IN ('Pegawai','Atasan Langsung','Pejabat Berwenang','Admin')) NOT NULL DEFAULT 'Pegawai',
                        `password` VARCHAR NULL,
                        `nomor_telepon` VARCHAR NULL,
                        `alamat` TEXT NULL,
                        `created_at` DATETIME NULL,
                        `updated_at` DATETIME NULL
                    )
                ");
                $this->db->query("
                    INSERT INTO `pegawai_new` (
                        id, nip, nama, jabatan, golongan_ruang, unit_kerja, masa_kerja, tanggal_mulai_kerja,
                        role, password, nomor_telepon, alamat, created_at, updated_at
                    )
                    SELECT
                        id, nip, nama, jabatan, golongan_ruang, unit_kerja, masa_kerja, tanggal_mulai_kerja,
                        role, password, nomor_telepon, alamat, created_at, updated_at
                    FROM `pegawai`
                ");
                $this->db->query('DROP TABLE `pegawai`');
                $this->db->query('ALTER TABLE `pegawai_new` RENAME TO `pegawai`');
            } else {
                $this->forge->dropColumn('pegawai', ['sisa_cuti_n_2', 'sisa_cuti_n_1', 'sisa_cuti_n']);
            }
        }

        // 10. Hapus tabel pengaturan_cuti lama (sudah digantikan oleh master_jenis_cuti)
        if ($this->db->tableExists('pengaturan_cuti')) {
            $this->forge->dropTable('pengaturan_cuti', true);
        }

        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'MySQLi') {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
        }

        $this->db->resetDataCache();
    }

    public function down()
    {
        // Rollback dasar: pulihkan pengaturan_cuti & kolom saldo pada pegawai jika diperlukan
        $driver = $this->db->DBDriver;
        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = OFF');
        } elseif ($driver === 'MySQLi') {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        }

        $this->forge->dropTable('mutasi_kuota_cuti', true);
        $this->forge->dropTable('pengajuan_cuti_persetujuan', true);
        $this->forge->dropTable('pengajuan_cuti_lampiran', true);
        $this->forge->dropTable('pengajuan_cuti_medis', true);
        $this->forge->dropTable('pengajuan_cuti_catatan', true);
        $this->forge->dropTable('kuota_cuti_pegawai', true);
        $this->forge->dropTable('konfigurasi_verifikator', true);
        $this->forge->dropTable('master_jenis_cuti', true);

        if (!$this->db->fieldExists('sisa_cuti_n_2', 'pegawai')) {
            $this->forge->addColumn('pegawai', [
                'sisa_cuti_n_2' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'sisa_cuti_n_1' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'sisa_cuti_n'   => ['type' => 'INT', 'constraint' => 11, 'default' => 12],
            ]);
        }

        if ($driver === 'SQLite3') {
            $this->db->query('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'MySQLi') {
            $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
        }

        $this->db->resetDataCache();
    }
}
