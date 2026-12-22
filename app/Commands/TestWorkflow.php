<?php

namespace App\Commands;

use App\Models\PegawaiModel;
use App\Models\PengajuanCutiModel;
use App\Models\PengaturanCutiModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TestWorkflow extends BaseCommand
{
    protected $group       = 'Testing';
    protected $name        = 'test:workflow';
    protected $description = 'Menjalankan pengujian workflow cuti 2 tahap pada skema ternormalisasi';

    public function run(array $params)
    {
        CLI::write("=== PENGUJIAN WORKFLOW CUTI (SKEMA TERNORMALISASI) ===", 'green');

        $db              = \Config\Database::connect();
        $pegawaiModel    = new PegawaiModel();
        $pengajuanModel  = new PengajuanCutiModel();
        $pengaturanModel = new PengaturanCutiModel();

        $pemohon    = $pegawaiModel->where('role', 'Pegawai')->first();
        $atasanList = $pengaturanModel->getVerifikatorAktif('Atasan Langsung');
        $atasan     = $atasanList[0] ?? null;
        $idTahunan  = $pengaturanModel->getJenisIdByNama('Cuti Tahunan');

        if (!$pemohon || !$atasan || !$idTahunan) {
            CLI::error('Data Pegawai, Verifikator aktif, atau Master Jenis Cuti tidak ditemukan.');
            return;
        }

        $db->transBegin();
        try {
            $saldoAwal = $pegawaiModel->getSaldoCuti((int) $pemohon['id']);
            $idCuti    = (int) $pengajuanModel->insert([
                'kode_registrasi'    => $pengajuanModel->generateKodeRegistrasi(),
                'id_pegawai'         => $pemohon['id'],
                'nomor_surat'        => '100/KPT.W17-U/KP5.3/XII/2026',
                'id_jenis_cuti'      => $idTahunan,
                'alasan_cuti'        => 'Pengujian workflow cuti ternormalisasi',
                'lama_cuti'          => 2,
                'satuan_lama_cuti'   => 'Hari',
                'tanggal_mulai'      => date('Y-m-d', strtotime('next monday')),
                'tanggal_selesai'    => date('Y-m-d', strtotime('next tuesday')),
                'alamat_selama_cuti' => 'Jl. Ahmad Yani No. 12, Pontianak',
                'nomor_telepon'      => '081234567890',
                'status_akhir'       => 'Diajukan',
                'tanggal_pengajuan'  => date('Y-m-d H:i:s'),
            ]);

            $pengajuanModel->upsertCatatan($idCuti, [
                'tahun_n'             => $saldoAwal['tahun'],
                'snapshot_sisa_n_2'   => $saldoAwal['n_2'],
                'snapshot_sisa_n_1'   => $saldoAwal['n_1'],
                'snapshot_sisa_n'     => $saldoAwal['n'],
                'snapshot_total_sisa' => $saldoAwal['total'],
            ]);
            $pengajuanModel->upsertPersetujuanAtasan($idCuti, [
                'id_verifikator'    => (int) $atasan['id'],
                'status_keputusan'  => 'Disetujui',
                'catatan'           => 'Disetujui verifikator.',
                'tanggal_keputusan' => date('Y-m-d H:i:s'),
            ]);
            $pengajuanModel->update($idCuti, ['status_akhir' => 'Disetujui']);
            $pegawaiModel->potongCutiTahunanDetail((int) $pemohon['id'], 2, $idCuti, (int) $atasan['id']);

            $saldoAkhir = $pegawaiModel->getTotalSisaCutiTahunan((int) $pemohon['id']);
            CLI::write(" -> Saldo Baru : {$saldoAkhir} Hari (Sebelumnya {$saldoAwal['total']} Hari)", 'green');

            $db->transRollback();
            CLI::write("[SUKSES] Pengujian workflow berhasil (perubahan di-rollback).\n", 'green');
        } catch (\Throwable $e) {
            $db->transRollback();
            CLI::error('Pengujian gagal: ' . $e->getMessage());
        }
    }
}
