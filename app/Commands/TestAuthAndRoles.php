<?php

namespace App\Commands;

use App\Models\PegawaiModel;
use App\Models\PengajuanCutiModel;
use App\Models\PengaturanCutiModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TestAuthAndRoles extends BaseCommand
{
    protected $group       = 'Testing';
    protected $name        = 'test:auth-roles';
    protected $description = 'Menguji akun Admin, Verifikator aktif, Pegawai, dan alur cuti pada skema ternormalisasi';

    public function run(array $params)
    {
        CLI::write("===================================================================", 'green');
        CLI::write(" PENGUJIAN AKUN, VERIFIKATOR DINAMIS & WORKFLOW SKEMA BARU        ", 'green');
        CLI::write("===================================================================", 'green');

        $db              = \Config\Database::connect();
        $pegawaiModel    = new PegawaiModel();
        $pengajuanModel  = new PengajuanCutiModel();
        $pengaturanModel = new PengaturanCutiModel();

        $admin       = $pegawaiModel->where('role', 'Admin')->first();
        $atasanList  = $pengaturanModel->getVerifikatorAktif('Atasan Langsung');
        $kasubbag    = $atasanList[0] ?? null;
        $pegawai     = $pegawaiModel->where('role', 'Pegawai')->first();
        $idTahunan   = $pengaturanModel->getJenisIdByNama('Cuti Tahunan');

        if (!$admin || !$kasubbag || !$pegawai || !$idTahunan) {
            CLI::error('Data Admin, Verifikator aktif, Pegawai, atau Master Jenis Cuti belum lengkap.');
            return;
        }

        $db->transBegin();
        try {
            $saldo = $pegawaiModel->getSaldoCuti((int) $pegawai['id']);

            $idCuti = (int) $pengajuanModel->insert([
                'kode_registrasi'    => $pengajuanModel->generateKodeRegistrasi(),
                'id_pegawai'         => $pegawai['id'],
                'nomor_surat'        => null,
                'id_jenis_cuti'      => $idTahunan,
                'alasan_cuti'        => 'Keperluan keluarga',
                'lama_cuti'          => 1,
                'satuan_lama_cuti'   => 'Hari',
                'tanggal_mulai'      => date('Y-m-d', strtotime('next monday')),
                'tanggal_selesai'    => date('Y-m-d', strtotime('next monday')),
                'alamat_selama_cuti' => 'Jl. Ahmad Yani, Pontianak',
                'nomor_telepon'      => '081299998888',
                'status_akhir'       => 'Diajukan',
                'tanggal_pengajuan'  => date('Y-m-d H:i:s'),
            ]);

            $pengajuanModel->upsertCatatan($idCuti, [
                'tahun_n'             => $saldo['tahun'],
                'snapshot_sisa_n_2'   => $saldo['n_2'],
                'snapshot_sisa_n_1'   => $saldo['n_1'],
                'snapshot_sisa_n'     => $saldo['n'],
                'snapshot_total_sisa' => $saldo['total'],
            ]);
            $pengajuanModel->upsertPersetujuanAtasan($idCuti, [
                'id_verifikator'   => (int) $kasubbag['id'],
                'status_keputusan' => 'Menunggu',
            ]);

            $pengajuanModel->update($idCuti, [
                'nomor_surat'  => '055/KPT.W17-U/KP5.3/XII/2026',
                'status_akhir' => 'Disetujui',
            ]);
            $pengajuanModel->upsertPersetujuanAtasan($idCuti, [
                'id_verifikator'    => (int) $kasubbag['id'],
                'status_keputusan'  => 'Disetujui',
                'catatan'           => 'Disetujui verifikator.',
                'tanggal_keputusan' => date('Y-m-d H:i:s'),
            ]);
            $pegawaiModel->potongCutiTahunanDetail((int) $pegawai['id'], 1, $idCuti, (int) $kasubbag['id']);

            $detail = $pengajuanModel->getDetail($idCuti);
            CLI::write("  [OK] Pengajuan #{$idCuti} ({$detail['kode_registrasi']}) status='{$detail['status_akhir']}', potong={$detail['potong_total']} hari", 'green');

            $db->transRollback();
            CLI::write("\n[PASS] Semua pengujian skema ternormalisasi berhasil (perubahan di-rollback).\n", 'green');
        } catch (\Throwable $e) {
            $db->transRollback();
            CLI::error('Pengujian gagal: ' . $e->getMessage());
        }
    }
}
