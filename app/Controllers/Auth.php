<?php

namespace App\Controllers;

use App\Models\PegawaiModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $pegawaiModel;
    protected $session;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->session      = session();
    }

    /**
     * Tampilan Formulir Login
     */
    public function login()
    {
        $data = [
            'title' => 'Masuk Sistem | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak',
        ];

        return view('auth/login', $data);
    }

    /**
     * Memproses Autentikasi Pengguna
     */
    public function processLogin()
    {
        $rules = [
            'nip'      => 'required',
            'password' => 'required',
        ];

        $messages = [
            'nip' => [
                'required' => 'NIP (Nomor Induk Pegawai) wajib diisi.',
            ],
            'password' => [
                'required' => 'Kata sandi wajib diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $throttler = \Config\Services::throttler();
        $throttleKey = 'login_' . md5((string) $this->request->getIPAddress());
        if ($throttler->check($throttleKey, 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.');
        }

        $nip      = trim((string) $this->request->getPost('nip'));
        $password = (string) $this->request->getPost('password');

        $pegawai = $this->pegawaiModel->where('nip', $nip)->first();

        // Samakan pesan error untuk mencegah enumerasi NIP terdaftar
        if (!$pegawai || empty($pegawai['password']) || !password_verify($password, $pegawai['password'])) {
            return redirect()->back()->withInput()->with('error', 'NIP atau kata sandi yang Anda masukkan salah.');
        }

        if (array_key_exists('is_active', $pegawai) && (int) $pegawai['is_active'] === 0) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda berstatus nonaktif. Hubungi Administrator Kepegawaian.');
        }

        // Set session login aktif
        $this->setLoginSession($pegawai);
        (new \App\Models\AuditLogModel())->catat(
            (int) $pegawai['id'],
            'LOGIN',
            'pegawai',
            (int) $pegawai['id'],
            'Login berhasil sebagai ' . $pegawai['role'],
            (string) $this->request->getIPAddress()
        );

        return redirect()->to(base_url('pengajuan-cuti'))
            ->with('success', 'Selamat datang kembali, ' . $pegawai['nama'] . '! Anda berhasil masuk sebagai ' . $pegawai['role'] . '.');
    }



    /**
     * Tampilan Formulir Registrasi Pengguna Baru
     */
    public function register()
    {
        $data = [
            'title' => 'Pendaftaran Akun Pegawai | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak',
        ];

        return view('auth/register', $data);
    }

    /**
     * Memproses Registrasi Pengguna Baru
     */
    public function processRegister()
    {
        $rules = [
            'nip'              => 'required|min_length[5]|max_length[30]|is_unique[pegawai.nip]',
            'nama'             => 'required|min_length[3]|max_length[150]',
            'jabatan'          => 'required|max_length[150]',
            'golongan_ruang'   => 'required|max_length[50]',
            'unit_kerja'       => 'required|max_length[150]',
            'masa_kerja'          => 'required|max_length[50]',
            'tanggal_mulai_kerja' => 'permit_empty|valid_date',
            'role'                => 'required|in_list[Pegawai]',
            'nomor_telepon'    => 'required|min_length[6]|max_length[30]',
            'alamat'           => 'required|min_length[5]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'nip' => [
                'required'   => 'NIP wajib diisi.',
                'is_unique'  => 'NIP ini sudah terdaftar dalam sistem.',
                'min_length' => 'NIP minimal 5 karakter.',
            ],
            'nama' => [
                'required'   => 'Nama lengkap beserta gelar wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'jabatan' => [
                'required' => 'Jabatan wajib diisi.',
            ],
            'golongan_ruang' => [
                'required' => 'Golongan / Ruang wajib dipilih/diisi.',
            ],
            'unit_kerja' => [
                'required' => 'Unit kerja wajib diisi.',
            ],
            'masa_kerja' => [
                'required' => 'Masa kerja wajib diisi.',
            ],
            'role' => [
                'required' => 'Peran (Role) pengguna wajib ditentukan.',
                'in_list'  => 'Pendaftaran akun baru hanya tersedia untuk peran Pegawai.',
            ],
            'nomor_telepon' => [
                'required' => 'Nomor HP/Telepon wajib diisi.',
            ],
            'alamat' => [
                'required' => 'Alamat lengkap wajib diisi.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi kata sandi wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi tidak cocok dengan kata sandi yang dimasukkan.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tglMulaiKerja = trim((string) $this->request->getPost('tanggal_mulai_kerja'));
        $masaKerja     = trim((string) $this->request->getPost('masa_kerja'));
        if ($tglMulaiKerja !== '' && ($masaKerja === '' || $masaKerja === '-')) {
            $masaKerja = $this->pegawaiModel->formatMasaKerja(['tanggal_mulai_kerja' => $tglMulaiKerja]);
        }

        // Saldo awal dikunci standar (0/0/12) di kuota_cuti_pegawai agar tidak dapat dimanipulasi saat registrasi mandiri
        $newPegawai = [
            'nip'                 => trim((string) $this->request->getPost('nip')),
            'nama'                => trim((string) $this->request->getPost('nama')),
            'jabatan'             => trim((string) $this->request->getPost('jabatan')),
            'golongan_ruang'      => trim((string) $this->request->getPost('golongan_ruang')),
            'unit_kerja'          => trim((string) $this->request->getPost('unit_kerja')),
            'masa_kerja'          => $masaKerja,
            'tanggal_mulai_kerja' => $tglMulaiKerja !== '' ? $tglMulaiKerja : null,
            'role'                => 'Pegawai',
            'nomor_telepon'       => trim((string) $this->request->getPost('nomor_telepon')),
            'alamat'              => trim((string) $this->request->getPost('alamat')),
            'password'            => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
        ];

        $newId = $this->pegawaiModel->insert($newPegawai);

        if (!$newId) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan akun. Silakan periksa kembali data Anda.');
        }

        $this->pegawaiModel->setSaldoCuti((int) $newId, 0, 0, 12, (int) $newId, 'Kuota awal pendaftaran akun');

        // Ambil data lengkap yang baru dibuat
        $pegawai = $this->pegawaiModel->find($newId);

        // Langsung aktifkan sesi login pengguna baru
        $this->setLoginSession($pegawai);

        return redirect()->to(base_url('pengajuan-cuti'))
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di Sistem Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak, ' . $pegawai['nama'] . ' (' . $pegawai['role'] . ').');
    }

    /**
     * Logout Pengguna
     */
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Helper untuk Menyimpan Sesi Login
     */
    private function setLoginSession(array $pegawai): void
    {
        // Regenerasi ID sesi untuk mencegah session fixation
        $this->session->regenerate(true);
        $this->session->set([
            'logged_in'         => true,
            'active_pegawai_id' => $pegawai['id'],
            'active_role'       => $pegawai['role'],
            'active_nama'       => $pegawai['nama'],
            'active_nip'        => $pegawai['nip'],
            'active_jabatan'    => $pegawai['jabatan'],
            'active_unit_kerja' => $pegawai['unit_kerja'],
        ]);
    }
}
