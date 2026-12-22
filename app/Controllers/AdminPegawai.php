<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\PegawaiModel;
use CodeIgniter\Controller;

class AdminPegawai extends Controller
{
    protected $pegawaiModel;
    protected $auditModel;
    protected $session;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->auditModel   = new AuditLogModel();
        $this->session      = session();
    }

    private function ensureAdmin(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if ((string) $this->session->get('active_role') !== 'Admin') {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Halaman ini khusus untuk Administrator.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) ($this->request->getGet('status') ?? 'semua');
        $builder = $this->pegawaiModel->orderBy('id', 'ASC');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('nip', $keyword)
                ->orLike('jabatan', $keyword)
                ->orLike('role', $keyword)
            ->groupEnd();
        }

        if ($this->pegawaiModel->db->fieldExists('is_active', 'pegawai')) {
            if ($status === 'aktif') {
                $builder->where('is_active', 1);
            } elseif ($status === 'nonaktif') {
                $builder->where('is_active', 0);
            }
        }

        $rows = $builder->paginate(20);

        $data = [
            'title'       => 'Kelola Akun & Data Pegawai | Pelayanan & Administrasi Cuti',
            'pegawaiList' => $this->pegawaiModel->attachSaldoList($rows),
            'pager'       => $this->pegawaiModel->pager,
            'keyword'     => $keyword,
            'status'      => $status,
            'activeId'    => (int) $this->session->get('active_pegawai_id'),
        ];

        return view('admin/pegawai/index', $data);
    }

    public function create()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        return view('admin/pegawai/form', [
            'title'   => 'Tambah Pegawai Baru | Admin',
            'pegawai' => null,
            'isEdit'  => false,
        ]);
    }

    public function store()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $rules = [
            'nip'            => 'required|min_length[5]|max_length[30]|is_unique[pegawai.nip]',
            'nama'           => 'required|min_length[3]|max_length[150]',
            'jabatan'        => 'required|max_length[150]',
            'golongan_ruang' => 'required|max_length[50]',
            'unit_kerja'     => 'required|max_length[150]',
            'masa_kerja'          => 'required|max_length[50]',
            'tanggal_mulai_kerja' => 'permit_empty|valid_date',
            'role'                => 'required|in_list[Pegawai,Atasan Langsung,Pejabat Berwenang,Admin]',
            'password'       => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tglMulaiKerja = trim((string) $this->request->getPost('tanggal_mulai_kerja'));
        $masaKerja     = trim((string) $this->request->getPost('masa_kerja'));
        if ($tglMulaiKerja !== '' && ($masaKerja === '' || $masaKerja === '-')) {
            $masaKerja = $this->pegawaiModel->formatMasaKerja(['tanggal_mulai_kerja' => $tglMulaiKerja]);
        }

        $newId = $this->pegawaiModel->insert([
            'nip'                 => trim((string) $this->request->getPost('nip')),
            'nama'                => trim((string) $this->request->getPost('nama')),
            'jabatan'             => trim((string) $this->request->getPost('jabatan')),
            'golongan_ruang'      => trim((string) $this->request->getPost('golongan_ruang')),
            'unit_kerja'          => trim((string) $this->request->getPost('unit_kerja')),
            'masa_kerja'          => $masaKerja,
            'tanggal_mulai_kerja' => $tglMulaiKerja !== '' ? $tglMulaiKerja : null,
            'role'                => (string) $this->request->getPost('role'),
            'nomor_telepon'       => trim((string) $this->request->getPost('nomor_telepon')),
            'alamat'              => trim((string) $this->request->getPost('alamat')),
            'password'            => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
        ]);

        if ($newId) {
            $this->pegawaiModel->setSaldoCuti(
                (int) $newId,
                max(0, (int) $this->request->getPost('sisa_cuti_n_2')),
                max(0, (int) $this->request->getPost('sisa_cuti_n_1')),
                max(0, (int) ($this->request->getPost('sisa_cuti_n') ?? 12)),
                (int) $this->session->get('active_pegawai_id'),
                'Penetapan kuota awal pegawai oleh Admin'
            );
            $this->auditModel->catat(
                (int) $this->session->get('active_pegawai_id'),
                'CREATE_PEGAWAI',
                'pegawai',
                (int) $newId,
                'Tambah pegawai baru: ' . trim((string) $this->request->getPost('nama')),
                (string) $this->request->getIPAddress()
            );
        }

        return redirect()->to(base_url('admin/pegawai'))->with('success', 'Akun pegawai baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->find((int) $id);
        if (!$pegawai) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('admin/pegawai/form', [
            'title'   => 'Edit Data Pegawai - ' . $pegawai['nama'],
            'pegawai' => $this->pegawaiModel->attachSaldo($pegawai),
            'isEdit'  => true,
        ]);
    }

    public function update($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->find((int) $id);
        if (!$pegawai) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        $rules = [
            'nip'            => "required|min_length[5]|max_length[30]|is_unique[pegawai.nip,id,{$id}]",
            'nama'           => 'required|min_length[3]|max_length[150]',
            'jabatan'        => 'required|max_length[150]',
            'golongan_ruang' => 'required|max_length[50]',
            'unit_kerja'     => 'required|max_length[150]',
            'masa_kerja'          => 'required|max_length[50]',
            'tanggal_mulai_kerja' => 'permit_empty|valid_date',
            'role'                => 'required|in_list[Pegawai,Atasan Langsung,Pejabat Berwenang,Admin]',
            'password'       => 'permit_empty|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tglMulaiKerja = trim((string) $this->request->getPost('tanggal_mulai_kerja'));
        $masaKerja     = trim((string) $this->request->getPost('masa_kerja'));
        if ($tglMulaiKerja !== '' && ($masaKerja === '' || $masaKerja === '-')) {
            $masaKerja = $this->pegawaiModel->formatMasaKerja(['tanggal_mulai_kerja' => $tglMulaiKerja]);
        }

        $updateData = [
            'nip'                 => trim((string) $this->request->getPost('nip')),
            'nama'                => trim((string) $this->request->getPost('nama')),
            'jabatan'             => trim((string) $this->request->getPost('jabatan')),
            'golongan_ruang'      => trim((string) $this->request->getPost('golongan_ruang')),
            'unit_kerja'          => trim((string) $this->request->getPost('unit_kerja')),
            'masa_kerja'          => $masaKerja,
            'tanggal_mulai_kerja' => $tglMulaiKerja !== '' ? $tglMulaiKerja : null,
            'role'                => (string) $this->request->getPost('role'),
            'nomor_telepon'       => trim((string) $this->request->getPost('nomor_telepon')),
            'alamat'              => trim((string) $this->request->getPost('alamat')),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->pegawaiModel->update((int) $id, $updateData);
        $this->pegawaiModel->setSaldoCuti(
            (int) $id,
            max(0, (int) $this->request->getPost('sisa_cuti_n_2')),
            max(0, (int) $this->request->getPost('sisa_cuti_n_1')),
            max(0, (int) $this->request->getPost('sisa_cuti_n')),
            (int) $this->session->get('active_pegawai_id'),
            'Penyesuaian saldo cuti oleh Admin'
        );

        if ((int) $this->session->get('active_pegawai_id') === (int) $id) {
            $this->session->set([
                'active_nama'       => $updateData['nama'],
                'active_nip'        => $updateData['nip'],
                'active_jabatan'    => $updateData['jabatan'],
                'active_unit_kerja' => $updateData['unit_kerja'],
                'active_role'       => $updateData['role'],
            ]);
        }

        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'UPDATE_PEGAWAI',
            'pegawai',
            (int) $id,
            'Perbarui data pegawai: ' . $updateData['nama'] . ' (role=' . $updateData['role'] . ')',
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('admin/pegawai'))->with('success', 'Data pegawai ' . $updateData['nama'] . ' berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pegawai (pensiun/mutasi tanpa menghapus riwayat cuti).
     */
    public function toggleStatus($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $targetId = (int) $id;
        $activeId = (int) $this->session->get('active_pegawai_id');
        if ($targetId === $activeId) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $pegawai = $this->pegawaiModel->find($targetId);
        if (!$pegawai) {
            return redirect()->to(base_url('admin/pegawai'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        $newStatus = ((int) ($pegawai['is_active'] ?? 1) === 1) ? 0 : 1;
        $this->pegawaiModel->update($targetId, ['is_active' => $newStatus]);

        $label = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
        $this->auditModel->catat(
            $activeId,
            $newStatus === 1 ? 'ACTIVATE_PEGAWAI' : 'DEACTIVATE_PEGAWAI',
            'pegawai',
            $targetId,
            "Akun {$pegawai['nama']} ({$pegawai['nip']}) {$label}",
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('admin/pegawai'))->with('success', "Akun pegawai {$pegawai['nama']} berhasil {$label}.");
    }
}
