<?php

namespace App\Controllers;

use App\Models\PegawaiModel;
use CodeIgniter\Controller;

class Profile extends Controller
{
    protected $pegawaiModel;
    protected $session;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->session      = session();
    }

    /**
     * Halaman Edit Profil & Ubah Kata Sandi (untuk semua aktor)
     */
    public function index()
    {
        $activeId = (int) $this->session->get('active_pegawai_id');
        $pegawai  = $this->pegawaiModel->find($activeId);

        if (!$pegawai) {
            $this->session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Sesi tidak valid. Silakan masuk kembali.');
        }

        $data = [
            'title'   => 'Profil & Keamanan Akun | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak',
            'pegawai' => $this->pegawaiModel->attachSaldo($pegawai),
        ];

        return view('profile/index', $data);
    }

    /**
     * Memproses pembaruan data profil pengguna aktif
     */
    public function updateProfile()
    {
        $activeId = (int) $this->session->get('active_pegawai_id');
        $pegawai  = $this->pegawaiModel->find($activeId);

        if (!$pegawai) {
            $this->session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Sesi tidak valid. Silakan masuk kembali.');
        }

        $rules = [
            'nomor_telepon' => 'permit_empty|max_length[30]',
            'alamat'        => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data kepegawaian resmi (jabatan, golongan, TMT/masa kerja, saldo) hanya dikelola oleh Admin
        $updateData = [
            'nomor_telepon' => trim((string) $this->request->getPost('nomor_telepon')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
        ];

        if (!$this->pegawaiModel->update($activeId, $updateData)) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil. Periksa kembali data yang dimasukkan.');
        }

        return redirect()->to(base_url('profil'))->with('success', 'Kontak dan alamat profil Anda berhasil diperbarui.');
    }

    /**
     * Memproses perubahan kata sandi pengguna aktif
     */
    public function updatePassword()
    {
        $activeId = (int) $this->session->get('active_pegawai_id');
        $pegawai  = $this->pegawaiModel->find($activeId);

        if (!$pegawai) {
            $this->session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Sesi tidak valid. Silakan masuk kembali.');
        }

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        $messages = [
            'current_password' => [
                'required' => 'Kata sandi saat ini wajib diisi.',
            ],
            'new_password' => [
                'required'   => 'Kata sandi baru wajib diisi.',
                'min_length' => 'Kata sandi baru minimal 6 karakter.',
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi kata sandi baru wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi baru tidak cocok.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = (string) $this->request->getPost('current_password');
        $newPassword     = (string) $this->request->getPost('new_password');

        if (empty($pegawai['password']) || !password_verify($currentPassword, $pegawai['password'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini yang Anda masukkan salah.');
        }

        $this->pegawaiModel->update($activeId, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);
        $this->session->regenerate(true);

        return redirect()->to(base_url('profil'))->with('success', 'Kata sandi Anda berhasil diubah.');
    }
}
