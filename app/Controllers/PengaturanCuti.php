<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\PegawaiModel;
use App\Models\PengaturanCutiModel;
use CodeIgniter\Controller;

class PengaturanCuti extends Controller
{
    protected PegawaiModel $pegawaiModel;
    protected PengaturanCutiModel $pengaturanModel;
    protected AuditLogModel $auditModel;
    protected $session;

    public function __construct()
    {
        $this->pegawaiModel    = new PegawaiModel();
        $this->pengaturanModel = new PengaturanCutiModel();
        $this->auditModel      = new AuditLogModel();
        $this->session         = session();
    }

    private function canManage(string $role): bool
    {
        return in_array($role, ['Admin', 'Atasan Langsung'], true);
    }

    public function index()
    {
        $activeRole = (string) $this->session->get('active_role');
        if (!$this->canManage($activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Pengaturan aturan cuti hanya dapat diubah oleh Admin atau Atasan Langsung.');
        }

        $atasanAktif  = $this->pengaturanModel->getVerifikatorAktif('Atasan Langsung');
        $pejabatAktif = $this->pengaturanModel->getVerifikatorAktif('Pejabat Berwenang');

        return view('pengajuan_cuti/pengaturan', [
            'title'          => 'Pengaturan Aturan Cuti | Pelayanan & Administrasi Cuti',
            'settings'       => $this->pengaturanModel->getSettings(),
            'activeRole'     => $activeRole,
            'atasanAktif'    => $atasanAktif[0] ?? null,
            'pejabatAktif'   => $pejabatAktif[0] ?? null,
            'pegawaiOptions' => $this->pegawaiModel->orderBy('nama', 'ASC')->findAll(),
            'hariLiburList'  => $this->pengaturanModel->getHariLibur(),
        ]);
    }

    public function update()
    {
        $activeRole = (string) $this->session->get('active_role');
        if (!$this->canManage($activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak.');
        }

        $rules = [
            'cltn_min_masa_kerja_tahun' => 'required|is_natural|less_than_equal_to[40]',
            'cltn_max_durasi_bulan'     => 'required|is_natural_no_zero|less_than_equal_to[60]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $potong   = $this->request->getPost('cuti_bersama_potong_tahunan') ? 1 : 0;
        $minTahun = (int) $this->request->getPost('cltn_min_masa_kerja_tahun');
        $maxBulan = (int) $this->request->getPost('cltn_max_durasi_bulan');

        $this->pengaturanModel->updateSettings([
            'cuti_bersama_potong_tahunan' => $potong,
            'cltn_min_masa_kerja_tahun'   => $minTahun,
            'cltn_max_durasi_bulan'       => $maxBulan,
        ]);

        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'UPDATE_PENGATURAN',
            'master_jenis_cuti',
            null,
            "Ubah kebijakan: Cuti Bersama potong={$potong}, CLTN min={$minTahun} thn, maks={$maxBulan} bln",
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('pengaturan-cuti'))->with('success', 'Pengaturan aturan cuti (Cuti Bersama & CLTN) berhasil disimpan.');
    }

    public function updateVerifikator()
    {
        if ((string) $this->session->get('active_role') !== 'Admin') {
            return redirect()->to(base_url('pengaturan-cuti'))->with('error', 'Hanya Administrator yang dapat mengubah penetapan verifikator.');
        }

        $idAtasan  = (int) $this->request->getPost('id_atasan_langsung');
        $idPejabat = (int) $this->request->getPost('id_pejabat_berwenang');

        if ($idAtasan > 0 && $this->pegawaiModel->find($idAtasan)) {
            $this->pengaturanModel->setVerifikatorAktif('Atasan Langsung', $idAtasan, 1);
        }
        if ($idPejabat > 0 && $this->pegawaiModel->find($idPejabat)) {
            $this->pengaturanModel->setVerifikatorAktif('Pejabat Berwenang', $idPejabat, 2);
        }

        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'UPDATE_VERIFIKATOR',
            'konfigurasi_verifikator',
            null,
            "Tetapkan verifikator aktif: Atasan #{$idAtasan}, Pejabat #{$idPejabat}",
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('pengaturan-cuti'))->with('success', 'Konfigurasi Atasan Langsung dan Pejabat Berwenang berhasil diperbarui.');
    }

    public function storeHariLibur()
    {
        $activeRole = (string) $this->session->get('active_role');
        if (!$this->canManage($activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak.');
        }

        $rules = [
            'tanggal'    => 'required|valid_date',
            'keterangan' => 'required|min_length[3]|max_length[150]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggal    = (string) $this->request->getPost('tanggal');
        $keterangan = (string) $this->request->getPost('keterangan');

        $this->pengaturanModel->addHariLibur($tanggal, $keterangan, (bool) $this->request->getPost('is_cuti_bersama'));

        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'ADD_HARI_LIBUR',
            'hari_libur',
            null,
            "Tambah hari libur {$tanggal}: {$keterangan}",
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('pengaturan-cuti'))->with('success', 'Hari libur nasional berhasil ditambahkan.');
    }

    public function deleteHariLibur($id)
    {
        $activeRole = (string) $this->session->get('active_role');
        if (!$this->canManage($activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak.');
        }

        $this->pengaturanModel->deleteHariLibur((int) $id);
        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'DELETE_HARI_LIBUR',
            'hari_libur',
            (int) $id,
            "Hapus hari libur #{$id}",
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('pengaturan-cuti'))->with('success', 'Hari libur berhasil dihapus.');
    }

    public function rolloverKuota()
    {
        if ((string) $this->session->get('active_role') !== 'Admin') {
            return redirect()->to(base_url('pengaturan-cuti'))->with('error', 'Hanya Administrator yang dapat menjalankan rollover kuota tahunan.');
        }

        $tahun = (int) ($this->request->getPost('tahun_rollover') ?: date('Y'));
        if ($tahun < 2020 || $tahun > ((int) date('Y') + 2)) {
            return redirect()->to(base_url('pengaturan-cuti'))->with('error', 'Tahun rollover tidak valid.');
        }

        try {
            $actorId = (int) $this->session->get('active_pegawai_id');
            $hasil   = $this->pegawaiModel->rolloverKuotaTahunan($tahun, $actorId);

            $this->auditModel->catat(
                $actorId,
                'ROLLOVER_KUOTA',
                'kuota_cuti_pegawai',
                null,
                "Rollover kuota {$hasil['tahun']}: {$hasil['pegawai_dibuat']} dibuka, {$hasil['hari_hangus']} hari hangus",
                (string) $this->request->getIPAddress()
            );

            return redirect()->to(base_url('pengaturan-cuti'))->with(
                'success',
                "Rollover kuota tahun {$hasil['tahun']} selesai: {$hasil['pegawai_dibuat']} kuota baru dibuka, {$hasil['hari_hangus']} hari hangus sesuai batas maksimal carry-over (6 hari/tahun & maks 2 tahun)."
            );
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menjalankan rollover kuota tahun {tahun}: {message}', ['tahun' => $tahun, 'message' => $e->getMessage()]);
            return redirect()->to(base_url('pengaturan-cuti'))->with('error', 'Gagal menjalankan rollover kuota tahunan.');
        }
    }
}
