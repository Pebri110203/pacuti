<?php

namespace App\Controllers;

use App\Libraries\AturanCutiService;
use App\Models\AuditLogModel;
use App\Models\PengajuanCutiModel;
use CodeIgniter\Controller;

class LaporanCuti extends Controller
{
    protected PengajuanCutiModel $pengajuanModel;
    protected AuditLogModel $auditModel;
    protected $session;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanCutiModel();
        $this->auditModel     = new AuditLogModel();
        $this->session        = session();
    }

    private function canAccess(): bool
    {
        return in_array((string) $this->session->get('active_role'), ['Admin', 'Atasan Langsung', 'Pejabat Berwenang'], true);
    }

    /**
     * Halaman Kalender Jadwal Cuti, Rekap Periode, & Riwayat Audit Log (Admin).
     */
    public function index()
    {
        if (!$this->canAccess()) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Halaman laporan hanya untuk Pimpinan, Atasan Langsung, atau Admin.');
        }

        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $bulanRaw = (string) $this->request->getGet('bulan');
        $bulan = ($bulanRaw !== '' && (int) $bulanRaw >= 1 && (int) $bulanRaw <= 12) ? (int) $bulanRaw : null;
        $jenis = trim((string) $this->request->getGet('jenis_cuti'));
        $status = trim((string) $this->request->getGet('status'));

        $rows = $this->pengajuanModel->getLaporanPeriode(
            $tahun,
            $bulan,
            $jenis !== '' ? $jenis : null,
            $status !== '' ? $status : null
        );

        $summary = [
            'total'       => count($rows),
            'disetujui'   => 0,
            'menunggu'    => 0,
            'lainnya'     => 0,
            'sedang_cuti' => 0,
        ];
        $today = date('Y-m-d');
        foreach ($rows as $r) {
            if ($r['status_akhir'] === 'Disetujui') {
                $summary['disetujui']++;
                if ($r['tanggal_mulai'] <= $today && $r['tanggal_selesai'] >= $today) {
                    $summary['sedang_cuti']++;
                }
            } elseif ($r['status_akhir'] === 'Diajukan') {
                $summary['menunggu']++;
            } else {
                $summary['lainnya']++;
            }
        }

        $activeRole = (string) $this->session->get('active_role');

        return view('laporan/index', [
            'title'         => 'Laporan, Kalender Cuti & Audit | Pelayanan & Administrasi Cuti',
            'rows'          => $rows,
            'summary'       => $summary,
            'tahun'         => $tahun,
            'bulan'         => $bulan,
            'jenis'         => $jenis,
            'status'        => $status,
            'jenisCutiList' => AturanCutiService::JENIS_CUTI_LIST,
            'activeRole'    => $activeRole,
            'auditLogs'     => $activeRole === 'Admin' ? $this->auditModel->getRecentLogs(100) : [],
        ]);
    }

    /**
     * Export Rekap Cuti ke CSV UTF-8 BOM (siap buka di Microsoft Excel) dengan proteksi CSV formula injection.
     */
    public function export()
    {
        if (!$this->canAccess()) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak.');
        }

        $tahun    = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $bulanRaw = (string) $this->request->getGet('bulan');
        $bulan    = ($bulanRaw !== '' && (int) $bulanRaw >= 1 && (int) $bulanRaw <= 12) ? (int) $bulanRaw : null;
        $jenis    = trim((string) $this->request->getGet('jenis_cuti'));
        $status   = trim((string) $this->request->getGet('status'));

        $rows = $this->pengajuanModel->getLaporanPeriode(
            $tahun,
            $bulan,
            $jenis !== '' ? $jenis : null,
            $status !== '' ? $status : null
        );

        $handle = fopen('php://temp', 'r+');
        // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'No',
            'Kode Registrasi',
            'Nomor Surat',
            'Nama Pegawai',
            'NIP',
            'Jabatan',
            'Unit Kerja',
            'Jenis Cuti',
            'Lama Cuti',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Alasan Cuti',
            'Verifikator',
            'Status Akhir',
            'Tanggal Pengajuan',
        ]);

        $no = 1;
        foreach ($rows as $r) {
            fputcsv($handle, [
                $no++,
                $this->csvSafe((string) ($r['kode_registrasi'] ?? '')),
                $this->csvSafe((string) ($r['nomor_surat'] ?? '-')),
                $this->csvSafe((string) ($r['nama_pegawai'] ?? '')),
                "'" . (string) ($r['nip_pegawai'] ?? ''), // prefix ' agar Excel tidak mengubah NIP 18 digit menjadi notasi ilmiah
                $this->csvSafe((string) ($r['jabatan_pegawai'] ?? '')),
                $this->csvSafe((string) ($r['unit_kerja_pegawai'] ?? '')),
                $this->csvSafe((string) ($r['jenis_cuti'] ?? '')),
                ($r['lama_cuti'] ?? '') . ' ' . ($r['satuan_lama_cuti'] ?? ''),
                (string) ($r['tanggal_mulai'] ?? ''),
                (string) ($r['tanggal_selesai'] ?? ''),
                $this->csvSafe((string) ($r['alasan_cuti'] ?? '')),
                $this->csvSafe((string) ($r['nama_atasan'] ?? '-')),
                $this->csvSafe((string) ($r['status_akhir'] ?? '')),
                (string) ($r['created_at'] ?? ''),
            ]);
        }

        rewind($handle);
        $csvContent = (string) stream_get_contents($handle);
        fclose($handle);

        $suffix   = $bulan ? sprintf('%04d-%02d', $tahun, $bulan) : (string) $tahun;
        $filename = "rekap-cuti-pt-pontianak-{$suffix}.csv";

        $this->auditModel->catat(
            (int) $this->session->get('active_pegawai_id'),
            'EXPORT_LAPORAN',
            'pengajuan_cuti',
            null,
            "Export rekap cuti periode {$suffix} (" . count($rows) . ' baris)',
            (string) $this->request->getIPAddress()
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }

    /**
     * Mencegah formula injection (=, +, -, @, tab, CR) saat CSV dibuka di Excel.
     */
    private function csvSafe(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }
        return $value;
    }
}
