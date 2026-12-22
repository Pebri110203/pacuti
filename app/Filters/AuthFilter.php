<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses sistem.');
        }

        // Pastikan akun pegawai masih aktif (jika dinonaktifkan Admin saat sesi berlangsung, langsung keluarkan)
        $activeId = (int) $session->get('active_pegawai_id');
        if ($activeId > 0) {
            $db = \Config\Database::connect();
            if ($db->fieldExists('is_active', 'pegawai')) {
                $row = $db->table('pegawai')->select('is_active')->where('id', $activeId)->get()->getRowArray();
                if (!$row || (int) ($row['is_active'] ?? 1) === 0) {
                    $session->destroy();
                    return redirect()->to(base_url('login'))->with('error', 'Akun Anda telah dinonaktifkan oleh Administrator.');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
