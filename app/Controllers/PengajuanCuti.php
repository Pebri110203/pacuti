<?php

namespace App\Controllers;

use App\Libraries\AturanCutiService;
use App\Models\AuditLogModel;
use App\Models\PegawaiModel;
use App\Models\PengajuanCutiModel;
use App\Models\PengaturanCutiModel;
use CodeIgniter\Controller;

/**
 * Controller Pengajuan Cuti
 * Mengacu pada Surat Edaran Sekretaris Mahkamah Agung Nomor 13 Tahun 2019
 * menggunakan skema database ternormalisasi dan konfigurasi verifikator dinamis.
 */
class PengajuanCuti extends Controller
{
    protected $pegawaiModel;
    protected $pengajuanModel;
    protected $pengaturanModel;
    protected $auditModel;
    protected $aturanService;
    protected $session;

    public function __construct()
    {
        $this->pegawaiModel    = new PegawaiModel();
        $this->pengajuanModel  = new PengajuanCutiModel();
        $this->pengaturanModel = new PengaturanCutiModel();
        $this->auditModel      = new AuditLogModel();
        $this->aturanService   = new AturanCutiService($this->pegawaiModel);
        $this->session         = session();
    }

    /**
     * Mengambil daftar verifikator yang valid untuk pemohon.
     * Jika pemohon adalah Atasan Langsung itu sendiri, alihkan ke Pejabat Berwenang aktif (cegah self-approval).
     */
    private function getVerifikatorListForPemohon(int $pemohonId): array
    {
        $atasanList = $this->pengaturanModel->getVerifikatorAktif('Atasan Langsung');
        $nonSelf    = array_values(array_filter($atasanList, static fn ($v) => (int) $v['id'] !== $pemohonId));

        if (!empty($nonSelf)) {
            return $nonSelf;
        }

        $pejabatList = array_values(array_filter(
            $this->pengaturanModel->getVerifikatorAktif('Pejabat Berwenang'),
            static fn ($v) => (int) $v['id'] !== $pemohonId
        ));

        return !empty($pejabatList) ? $pejabatList : $atasanList;
    }

    /**
     * Menentukan ID & peran verifikator yang sah untuk pemohon.
     *
     * @return array{id: int, peran: string}|null
     */
    private function resolveVerifikator(?string $requestedId, int $pemohonId): ?array
    {
        $list = $this->getVerifikatorListForPemohon($pemohonId);
        if (empty($list)) {
            return null;
        }

        if ($requestedId !== null && $requestedId !== '') {
            foreach ($list as $v) {
                if ((int) $v['id'] === (int) $requestedId) {
                    return [
                        'id'    => (int) $v['id'],
                        'peran' => (string) ($v['jenis_peran'] ?? $v['role'] ?? 'Atasan Langsung'),
                    ];
                }
            }
        }

        return [
            'id'    => (int) $list[0]['id'],
            'peran' => (string) ($list[0]['jenis_peran'] ?? $list[0]['role'] ?? 'Atasan Langsung'),
        ];
    }

    private function getPejabatBerwenangAktif(): ?array
    {
        $list = $this->pengaturanModel->getVerifikatorAktif('Pejabat Berwenang');
        return $list[0] ?? null;
    }

    private function isAuthorizedVerifikator(array $pengajuan, int $activeId): bool
    {
        return (int) ($pengajuan['id_atasan_langsung'] ?? 0) === $activeId
            && $this->pengaturanModel->isVerifikatorAktif($activeId);
    }

    private function canViewPengajuan(array $pengajuan, int $activeId, string $activeRole): bool
    {
        if ($activeRole === 'Admin') {
            return true;
        }

        if ((int) $pengajuan['id_pegawai'] === $activeId) {
            return true;
        }

        if ((int) ($pengajuan['id_atasan_langsung'] ?? 0) === $activeId) {
            return true;
        }

        return false;
    }

    private function canEditPengajuan(array $pengajuan, int $activeId, string $activeRole): bool
    {
        if ($activeRole === 'Admin') {
            return true;
        }

        if ((int) $pengajuan['id_pegawai'] === $activeId) {
            return in_array($pengajuan['status_atasan_langsung'], ['Menunggu', 'Perubahan'], true);
        }

        return false;
    }

    private function canDeletePengajuan(array $pengajuan, int $activeId, string $activeRole): bool
    {
        if ($activeRole === 'Admin') {
            return true;
        }

        // Pemohon tidak boleh menghapus pengajuan yang sudah Disetujui/Ditangguhkan agar jejak & kuota cuti tidak dimanipulasi
        if ((int) $pengajuan['id_pegawai'] === $activeId) {
            return in_array($pengajuan['status_atasan_langsung'], ['Menunggu', 'Perubahan', 'Tidak Disetujui'], true);
        }

        return false;
    }

    private function canManagePengaturan(string $activeRole): bool
    {
        return in_array($activeRole, ['Admin', 'Atasan Langsung'], true);
    }

    private function getFormRules(): array
    {
        return [
            'jenis_cuti'         => 'required|in_list[Cuti Tahunan,Cuti Besar,Cuti Sakit,Cuti Melahirkan,Cuti Karena Alasan Penting,Cuti Bersama,Cuti Di Luar Tanggungan Negara]',
            'alasan_cuti'        => 'required|min_length[5]',
            'lama_cuti'          => 'required|is_natural_no_zero',
            'satuan_lama_cuti'   => 'required|in_list[Hari,Bulan,Tahun]',
            'tanggal_mulai'      => 'required|valid_date',
            'tanggal_selesai'    => 'required|valid_date',
            'alamat_selama_cuti' => 'required|min_length[5]',
            'nomor_telepon'      => 'required|min_length[6]|max_length[30]',
            'nomor_surat'        => 'permit_empty|max_length[100]',
            'keterangan_medis'   => 'permit_empty|max_length[2000]',
        ];
    }

    /**
     * Memvalidasi file lampiran Surat Keterangan Dokter sebelum dipindahkan ke disk.
     *
     * @return array{hasFile: bool, valid: bool, error: ?string, file: ?\CodeIgniter\HTTP\Files\UploadedFile}
     */
    private function inspectDoctorAttachment(): array
    {
        $file = $this->request->getFile('lampiran_surat_dokter');
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['hasFile' => false, 'valid' => true, 'error' => null, 'file' => null];
        }

        if (!$file->isValid()) {
            return ['hasFile' => true, 'valid' => false, 'error' => 'Gagal mengunggah file Surat Keterangan Dokter: ' . $file->getErrorString(), 'file' => null];
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            return ['hasFile' => true, 'valid' => false, 'error' => 'Format Surat Keterangan Dokter harus berupa PDF, JPG, JPEG, atau PNG.', 'file' => null];
        }

        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
        $mimeType     = (string) $file->getMimeType();
        if (!in_array($mimeType, $allowedMimes, true)) {
            return ['hasFile' => true, 'valid' => false, 'error' => 'Isi berkas Surat Keterangan Dokter tidak valid. Pastikan file benar-benar berformat PDF, JPG, atau PNG.', 'file' => null];
        }

        if ($file->getSize() > (2 * 1024 * 1024)) {
            return ['hasFile' => true, 'valid' => false, 'error' => 'Ukuran file Surat Keterangan Dokter maksimal 2 MB.', 'file' => null];
        }

        return ['hasFile' => true, 'valid' => true, 'error' => null, 'file' => $file];
    }

    /**
     * Memindahkan file Surat Keterangan Dokter ke folder upload dan menghapus file lama jika ada.
     *
     * @return array{saved: string, original: string, mime: string, size: int}
     */
    private function saveDoctorAttachment(\CodeIgniter\HTTP\Files\UploadedFile $file, ?string $oldFilename = null): array
    {
        $uploadDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'surat_dokter';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $meta = [
            'original' => (string) $file->getClientName(),
            'mime'     => (string) $file->getMimeType(),
            'size'     => (int) $file->getSize(),
        ];

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);
        $meta['saved'] = $newName;

        if (!empty($oldFilename)) {
            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . basename($oldFilename);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        return $meta;
    }

    /**
     * Menampilkan daftar pengajuan cuti
     */
    public function index()
    {
        $filterTab  = (string) ($this->request->getGet('tab') ?? 'semua');
        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');

        $filters = [
            'q'          => trim((string) $this->request->getGet('q')),
            'jenis_cuti' => trim((string) $this->request->getGet('jenis_cuti')),
            'bulan'      => trim((string) $this->request->getGet('bulan')),
        ];

        if ($filterTab === 'pengajuan_saya') {
            $daftarPengajuan = $this->pengajuanModel->getDaftarPengajuan(null, $activeId, null, null, $filters, 15);
        } else {
            $filterStatus = null;
            if ($filterTab === 'menunggu_atasan') {
                $filterStatus = 'menunggu_atasan';
            } elseif ($filterTab === 'selesai') {
                $filterStatus = 'selesai';
            }
            $daftarPengajuan = $this->pengajuanModel->getDaftarPengajuan($filterStatus, null, $activeId, $activeRole, $filters, 15);
        }

        $counts   = $this->pengajuanModel->getTabCounts($activeId, $activeRole);
        $settings = $this->pengaturanModel->getSettings();

        $data = [
            'title'               => 'Daftar Pengajuan Cuti | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak',
            'pengajuan'           => $daftarPengajuan,
            'pager'               => $this->pengajuanModel->pager,
            'filters'             => $filters,
            'jenisCutiList'       => AturanCutiService::JENIS_CUTI_LIST,
            'activeRole'          => $activeRole,
            'activeId'            => $activeId,
            'isVerifikatorAktif'  => $this->pengaturanModel->isVerifikatorAktif($activeId),
            'currentFilter'       => $filterTab,
            'myRequestsCount'     => $counts['my_requests'],
            'pendingAtasanCount'  => $counts['pending_atasan'],
            'completedCount'      => $counts['completed'],
            'settings'            => $settings,
            'canManagePengaturan' => $this->canManagePengaturan($activeRole),
        ];

        return view('pengajuan_cuti/index', $data);
    }

    /**
     * TAHAP 1: Pengisian formulir pengajuan cuti
     */
    public function create()
    {
        $activeId = (int) $this->session->get('active_pegawai_id');
        $pegawai  = $this->pegawaiModel->find($activeId);

        if (!$pegawai) {
            return redirect()->to(base_url('login'))->with('error', 'Sesi tidak valid. Silakan masuk kembali.');
        }

        $pegawai         = $this->pegawaiModel->attachSaldo($pegawai);
        $atasanList      = $this->getVerifikatorListForPemohon($activeId);
        $settings        = $this->pengaturanModel->getSettings();
        $hariLiburDates  = $this->pengaturanModel->getHariLiburDates();
        $pendingTahunan  = $this->pengajuanModel->getPendingTahunanDays($activeId, null, !empty($settings['cuti_bersama_potong_tahunan']), $hariLiburDates);
        $masaKerjaBulan  = $this->pegawaiModel->getMasaKerjaBulan($pegawai);
        $masaKerjaTeks   = $this->pegawaiModel->formatMasaKerja($pegawai);
        $riwayatCltn     = $this->pengajuanModel->getRiwayatCltn($activeId);

        $data = [
            'title'           => 'Formulir Permintaan dan Pemberian Cuti (Lampiran II SE Sekma 13/2019)',
            'pegawai'         => $pegawai,
            'atasanList'      => $atasanList,
            'settings'        => $settings,
            'hariLiburDates'  => $hariLiburDates,
            'pendingTahunan'  => $pendingTahunan,
            'masaKerjaBulan'  => $masaKerjaBulan,
            'masaKerjaTeks'   => $masaKerjaTeks,
            'riwayatCltn'     => $riwayatCltn,
            'validation'      => \Config\Services::validation(),
        ];

        return view('pengajuan_cuti/create', $data);
    }

    /**
     * Simpan pengajuan cuti baru oleh Pemohon (Tahap 1)
     */
    public function store()
    {
        $activeId   = (int) $this->session->get('active_pegawai_id');
        $activeRole = (string) $this->session->get('active_role');
        $pegawai    = $this->pegawaiModel->find($activeId);

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data pegawai pemohon tidak valid.');
        }

        if (!$this->validate($this->getFormRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileCheck = $this->inspectDoctorAttachment();
        if (!$fileCheck['valid']) {
            return redirect()->back()->withInput()->with('error', $fileCheck['error']);
        }

        $pegawai        = $this->pegawaiModel->attachSaldo($pegawai);
        $settings       = $this->pengaturanModel->getSettings();
        $hariLiburDates = $this->pengaturanModel->getHariLiburDates();
        $postData       = [
            'jenis_cuti'       => (string) $this->request->getPost('jenis_cuti'),
            'alasan_cuti'      => (string) $this->request->getPost('alasan_cuti'),
            'lama_cuti'        => (int) $this->request->getPost('lama_cuti'),
            'satuan_lama_cuti' => (string) $this->request->getPost('satuan_lama_cuti'),
            'tanggal_mulai'    => (string) $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai'  => (string) $this->request->getPost('tanggal_selesai'),
            'keterangan_medis' => (string) $this->request->getPost('keterangan_medis'),
        ];

        $overlap             = $this->pengajuanModel->hasOverlap($activeId, $postData['tanggal_mulai'], $postData['tanggal_selesai']);
        $pendingTahunan      = $this->pengajuanModel->getPendingTahunanDays($activeId, null, !empty($settings['cuti_bersama_potong_tahunan']), $hariLiburDates);
        $tahunMulai          = (int) date('Y', strtotime($postData['tanggal_mulai']) ?: time());
        $hasCutiBesarTahun   = $this->pengajuanModel->hasCutiBesarDisetujuiDiTahun($activeId, $tahunMulai);

        $validasiAturan = $this->aturanService->validasiPengajuan(
            $pegawai,
            $postData,
            $settings,
            null,
            $fileCheck['hasFile'],
            $hariLiburDates,
            $pendingTahunan,
            $overlap,
            $hasCutiBesarTahun
        );

        if (!$validasiAturan['valid']) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validasiAturan['errors'])
                ->with('error', $validasiAturan['errors'][0]);
        }

        $idJenisCuti = $this->pengaturanModel->getJenisIdByNama($postData['jenis_cuti']);
        if (!$idJenisCuti) {
            return redirect()->back()->withInput()->with('error', 'Master jenis cuti tidak ditemukan. Hubungi Administrator.');
        }

        $verifikator = $this->resolveVerifikator((string) $this->request->getPost('id_atasan_langsung'), $activeId);
        if (!$verifikator) {
            return redirect()->back()->withInput()->with('error', 'Belum ada verifikator aktif yang dikonfigurasi oleh Administrator.');
        }

        $lampiranMeta = null;
        if ($fileCheck['hasFile'] && $fileCheck['file'] !== null) {
            $lampiranMeta = $this->saveDoctorAttachment($fileCheck['file']);
        }

        $totalSisa  = (int) $pegawai['sisa_cuti_n_2'] + (int) $pegawai['sisa_cuti_n_1'] + (int) $pegawai['sisa_cuti_n'];
        $nomorSurat = $activeRole === 'Admin' ? trim((string) $this->request->getPost('nomor_surat')) : null;

        $keteranganLainnya = trim((string) $this->request->getPost('keterangan_cuti_lainnya'));
        if ($postData['jenis_cuti'] === 'Cuti Bersama' && $keteranganLainnya === '') {
            $keteranganLainnya = !empty($settings['cuti_bersama_potong_tahunan'])
                ? 'Cuti Bersama (Memotong jatah Cuti Tahunan sesuai konfigurasi)'
                : 'Cuti Bersama (Tidak memotong jatah Cuti Tahunan sesuai Keppres/kebijakan)';
        } elseif ($postData['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara' && $keteranganLainnya === '') {
            $keteranganLainnya = 'Riwayat Khusus CLTN (Tidak memotong jatah Cuti Tahunan)';
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $idPengajuan = (int) $this->pengajuanModel->insert([
                'kode_registrasi'    => $this->pengajuanModel->generateKodeRegistrasi(),
                'id_pegawai'         => (int) $pegawai['id'],
                'nomor_surat'        => $nomorSurat !== '' ? $nomorSurat : null,
                'id_jenis_cuti'      => $idJenisCuti,
                'alasan_cuti'        => $postData['alasan_cuti'],
                'lama_cuti'          => $postData['lama_cuti'],
                'satuan_lama_cuti'   => $postData['satuan_lama_cuti'],
                'tanggal_mulai'      => $postData['tanggal_mulai'],
                'tanggal_selesai'    => $postData['tanggal_selesai'],
                'alamat_selama_cuti' => (string) $this->request->getPost('alamat_selama_cuti'),
                'nomor_telepon'      => (string) $this->request->getPost('nomor_telepon'),
                'status_akhir'       => 'Diajukan',
                'tanggal_pengajuan'  => date('Y-m-d H:i:s'),
            ]);

            $this->pengajuanModel->upsertCatatan($idPengajuan, [
                'tahun_n'                       => (int) date('Y'),
                'snapshot_sisa_n_2'             => (int) $pegawai['sisa_cuti_n_2'],
                'snapshot_sisa_n_1'             => (int) $pegawai['sisa_cuti_n_1'],
                'snapshot_sisa_n'               => (int) $pegawai['sisa_cuti_n'],
                'snapshot_total_sisa'           => $totalSisa,
                'kebijakan_cuti_bersama_potong' => ($postData['jenis_cuti'] === 'Cuti Bersama')
                    ? (!empty($settings['cuti_bersama_potong_tahunan']) ? 1 : 0)
                    : null,
                'keterangan_cuti_lainnya'       => $keteranganLainnya !== '' ? $keteranganLainnya : null,
            ]);

            $this->pengajuanModel->upsertMedis($idPengajuan, $postData['keterangan_medis']);

            if ($lampiranMeta !== null) {
                $this->pengajuanModel->replaceLampiran(
                    $idPengajuan,
                    $lampiranMeta['original'],
                    $lampiranMeta['saved'],
                    $lampiranMeta['mime'],
                    $lampiranMeta['size'],
                    $activeId
                );
            }

            $this->pengajuanModel->upsertPersetujuanAtasan($idPengajuan, [
                'peran_verifikator' => $verifikator['peran'],
                'id_verifikator'    => $verifikator['id'],
                'status_keputusan'  => 'Menunggu',
                'catatan'           => null,
                'tanggal_keputusan' => null,
            ]);

            $db->transCommit();
            $this->auditModel->catat(
                $activeId,
                'CREATE_PENGAJUAN',
                'pengajuan_cuti',
                $idPengajuan,
                "Ajukan {$postData['jenis_cuti']} ({$postData['lama_cuti']} {$postData['satuan_lama_cuti']}) {$postData['tanggal_mulai']} s/d {$postData['tanggal_selesai']}",
                (string) $this->request->getIPAddress()
            );
            return redirect()->to(base_url('pengajuan-cuti'))->with('success', 'Formulir permohonan cuti berhasil diajukan! Menunggu verifikasi atasan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal menyimpan pengajuan cuti baru: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan pengajuan cuti. Silakan coba lagi.');
        }
    }

    /**
     * Form Edit Pengajuan Cuti
     */
    public function edit($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);
        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');

        if (!$this->canEditPengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Pengajuan cuti ini tidak dapat diedit karena Anda tidak berwenang atau sudah diverifikasi.');
        }

        $pemohon = $this->pegawaiModel->find((int) $pengajuan['id_pegawai']);
        if (!$pemohon) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pegawai pemohon tidak ditemukan.');
        }

        $pemohon       = $this->pegawaiModel->attachSaldo($pemohon);
        $prevDeduction = $this->pengajuanModel->getDeductionByPengajuan((int) $id, (int) ($pengajuan['tahun_n'] ?? date('Y')));
        $saldoEfektif  = [
            'n_2' => (int) $pemohon['sisa_cuti_n_2'] + $prevDeduction['n_2'],
            'n_1' => (int) $pemohon['sisa_cuti_n_1'] + $prevDeduction['n_1'],
            'n'   => (int) $pemohon['sisa_cuti_n'] + $prevDeduction['n'],
        ];
        $saldoEfektif['total'] = $saldoEfektif['n_2'] + $saldoEfektif['n_1'] + $saldoEfektif['n'];

        $atasanList     = $this->getVerifikatorListForPemohon((int) $pengajuan['id_pegawai']);
        $settings       = $this->pengaturanModel->getSettings();
        $hariLiburDates = $this->pengaturanModel->getHariLiburDates();
        $pendingTahunan = $this->pengajuanModel->getPendingTahunanDays((int) $pengajuan['id_pegawai'], (int) $id, !empty($settings['cuti_bersama_potong_tahunan']), $hariLiburDates);
        $masaKerjaBulan = $this->pegawaiModel->getMasaKerjaBulan($pemohon);
        $masaKerjaTeks  = $this->pegawaiModel->formatMasaKerja($pemohon);
        $riwayatCltn    = $this->pengajuanModel->getRiwayatCltn((int) $pengajuan['id_pegawai'], (int) $id);

        $data = [
            'title'          => 'Edit Pengajuan Cuti #' . $pengajuan['id'],
            'pengajuan'      => $pengajuan,
            'pegawai'        => $pemohon,
            'saldoEfektif'   => $saldoEfektif,
            'atasanList'     => $atasanList,
            'activeRole'     => $activeRole,
            'settings'       => $settings,
            'hariLiburDates' => $hariLiburDates,
            'pendingTahunan' => $pendingTahunan,
            'masaKerjaBulan' => $masaKerjaBulan,
            'masaKerjaTeks'  => $masaKerjaTeks,
            'riwayatCltn'    => $riwayatCltn,
            'validation'     => \Config\Services::validation(),
        ];

        return view('pengajuan_cuti/edit', $data);
    }

    /**
     * Proses Update Pengajuan Cuti (dengan validasi ulang & penyesuaian sisa jatah cuti di ledger)
     */
    public function update($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);
        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');

        if (!$this->canEditPengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Pengajuan cuti ini tidak dapat diedit.');
        }

        if (!$this->validate($this->getFormRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileCheck = $this->inspectDoctorAttachment();
        if (!$fileCheck['valid']) {
            return redirect()->back()->withInput()->with('error', $fileCheck['error']);
        }

        $settings       = $this->pengaturanModel->getSettings();
        $hariLiburDates = $this->pengaturanModel->getHariLiburDates();
        $postData       = [
            'jenis_cuti'       => (string) $this->request->getPost('jenis_cuti'),
            'alasan_cuti'      => (string) $this->request->getPost('alasan_cuti'),
            'lama_cuti'        => (int) $this->request->getPost('lama_cuti'),
            'satuan_lama_cuti' => (string) $this->request->getPost('satuan_lama_cuti'),
            'tanggal_mulai'    => (string) $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai'  => (string) $this->request->getPost('tanggal_selesai'),
            'keterangan_medis' => (string) $this->request->getPost('keterangan_medis'),
        ];

        $idJenisCuti = $this->pengaturanModel->getJenisIdByNama($postData['jenis_cuti']);
        if (!$idJenisCuti) {
            return redirect()->back()->withInput()->with('error', 'Master jenis cuti tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // 1. Jika pengajuan lama sudah memotong kuota, kembalikan sementara agar hitung ulang akurat
            $prevDeduction = $this->pengajuanModel->getDeductionByPengajuan((int) $id, (int) ($pengajuan['tahun_n'] ?? date('Y')));
            if ($prevDeduction['deducted']) {
                $this->pegawaiModel->kembalikanCutiTahunanByYear(
                    (int) $pengajuan['id_pegawai'],
                    $prevDeduction['by_year'],
                    (int) $id,
                    $activeId,
                    'Penyesuaian pengeditan pengajuan'
                );
            }

            // 2. Ambil data pegawai terbaru beserta saldo yang sudah dikembalikan sementara
            $pemohon = $this->pegawaiModel->find((int) $pengajuan['id_pegawai']);
            if (!$pemohon) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Data pegawai pemohon tidak ditemukan.');
            }
            $pemohon = $this->pegawaiModel->attachSaldo($pemohon);

            // 3. Jalankan ulang validasi lengkap aturan 7 jenis cuti + overlap + pending quota + Cuti Besar
            $overlap           = $this->pengajuanModel->hasOverlap((int) $pengajuan['id_pegawai'], $postData['tanggal_mulai'], $postData['tanggal_selesai'], (int) $id);
            $pendingTahunan    = $this->pengajuanModel->getPendingTahunanDays((int) $pengajuan['id_pegawai'], (int) $id, !empty($settings['cuti_bersama_potong_tahunan']), $hariLiburDates);
            $tahunMulai        = (int) date('Y', strtotime($postData['tanggal_mulai']) ?: time());
            $hasCutiBesarTahun = $this->pengajuanModel->hasCutiBesarDisetujuiDiTahun((int) $pengajuan['id_pegawai'], $tahunMulai, (int) $id);

            $validasiAturan = $this->aturanService->validasiPengajuan(
                $pemohon,
                $postData,
                $settings,
                $pengajuan,
                $fileCheck['hasFile'],
                $hariLiburDates,
                $pendingTahunan,
                $overlap,
                $hasCutiBesarTahun
            );

            if (!$validasiAturan['valid']) {
                $db->transRollback();
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $validasiAturan['errors'])
                    ->with('error', $validasiAturan['errors'][0]);
            }

            // 4. Simpan lampiran baru jika diunggah
            $lampiranMeta = null;
            if ($fileCheck['hasFile'] && $fileCheck['file'] !== null) {
                $lampiranMeta = $this->saveDoctorAttachment($fileCheck['file'], $pengajuan['lampiran_surat_dokter'] ?? null);
            }

            $totalSisaSebelumPotong = (int) $pemohon['sisa_cuti_n_2'] + (int) $pemohon['sisa_cuti_n_1'] + (int) $pemohon['sisa_cuti_n'];
            $verifikator            = $this->resolveVerifikator((string) $this->request->getPost('id_atasan_langsung'), (int) $pengajuan['id_pegawai']);

            $keteranganLainnya = trim((string) $this->request->getPost('keterangan_cuti_lainnya'));
            if ($postData['jenis_cuti'] === 'Cuti Bersama' && $keteranganLainnya === '') {
                $keteranganLainnya = !empty($settings['cuti_bersama_potong_tahunan'])
                    ? 'Cuti Bersama (Memotong jatah Cuti Tahunan sesuai konfigurasi)'
                    : 'Cuti Bersama (Tidak memotong jatah Cuti Tahunan sesuai Keppres/kebijakan)';
            } elseif ($postData['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara' && $keteranganLainnya === '') {
                $keteranganLainnya = 'Riwayat Khusus CLTN (Tidak memotong jatah Cuti Tahunan)';
            }

            $updateData = [
                'id_jenis_cuti'      => $idJenisCuti,
                'alasan_cuti'        => $postData['alasan_cuti'],
                'lama_cuti'          => $postData['lama_cuti'],
                'satuan_lama_cuti'   => $postData['satuan_lama_cuti'],
                'tanggal_mulai'      => $postData['tanggal_mulai'],
                'tanggal_selesai'    => $postData['tanggal_selesai'],
                'alamat_selama_cuti' => (string) $this->request->getPost('alamat_selama_cuti'),
                'nomor_telepon'      => (string) $this->request->getPost('nomor_telepon'),
            ];

            if ($activeRole === 'Admin') {
                $nomorSurat = trim((string) $this->request->getPost('nomor_surat'));
                $updateData['nomor_surat'] = $nomorSurat !== '' ? $nomorSurat : null;
            }

            $newStatusAkhir = $pengajuan['status_akhir'];
            $persetujuanUpdate = [
                'id_verifikator'    => $verifikator['id'] ?? $pengajuan['id_atasan_langsung'],
                'peran_verifikator' => $verifikator['peran'] ?? 'Atasan Langsung',
            ];

            // Jika pemohon mengedit pengajuan berstatus Perubahan, kembalikan ke antrian verifikasi
            if ($activeRole !== 'Admin' && $pengajuan['status_atasan_langsung'] === 'Perubahan') {
                $persetujuanUpdate['status_keputusan']  = 'Menunggu';
                $persetujuanUpdate['catatan']           = null;
                $persetujuanUpdate['tanggal_keputusan'] = null;
                $updateData['status_akhir']             = 'Diajukan';
                $newStatusAkhir                         = 'Diajukan';
            }

            $this->pengajuanModel->update((int) $id, $updateData);

            $this->pengajuanModel->upsertCatatan((int) $id, [
                'tahun_n'                       => (int) ($pengajuan['tahun_n'] ?? date('Y')),
                'snapshot_sisa_n_2'             => (int) $pemohon['sisa_cuti_n_2'],
                'snapshot_sisa_n_1'             => (int) $pemohon['sisa_cuti_n_1'],
                'snapshot_sisa_n'               => (int) $pemohon['sisa_cuti_n'],
                'snapshot_total_sisa'           => $totalSisaSebelumPotong,
                'kebijakan_cuti_bersama_potong' => ($postData['jenis_cuti'] === 'Cuti Bersama')
                    ? (!empty($settings['cuti_bersama_potong_tahunan']) ? 1 : 0)
                    : null,
                'keterangan_cuti_lainnya'       => $keteranganLainnya !== '' ? $keteranganLainnya : null,
            ]);

            $this->pengajuanModel->upsertMedis((int) $id, $postData['keterangan_medis']);
            if ($lampiranMeta !== null) {
                $this->pengajuanModel->replaceLampiran(
                    (int) $id,
                    $lampiranMeta['original'],
                    $lampiranMeta['saved'],
                    $lampiranMeta['mime'],
                    $lampiranMeta['size'],
                    $activeId
                );
            }
            $this->pengajuanModel->upsertPersetujuanAtasan((int) $id, $persetujuanUpdate);

            // 5. Jika status tetap Disetujui dan jenis cuti baru memotong kuota tahunan, potong ulang saldo pegawai
            if ($newStatusAkhir === 'Disetujui' && $validasiAturan['memotong_tahunan'] && $validasiAturan['hari_potong'] > 0) {
                $potongDetail = $this->pegawaiModel->potongCutiTahunanDetail(
                    (int) $pengajuan['id_pegawai'],
                    (int) $validasiAturan['hari_potong'],
                    (int) $id,
                    $activeId
                );
                if ($potongDetail === false) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Saldo cuti tahunan tidak mencukupi untuk perubahan ini.');
                }
            }

            $db->transCommit();
            $this->auditModel->catat(
                $activeId,
                'UPDATE_PENGAJUAN',
                'pengajuan_cuti',
                (int) $id,
                "Perbarui pengajuan #{$id}: {$postData['jenis_cuti']} ({$postData['lama_cuti']} {$postData['satuan_lama_cuti']})",
                (string) $this->request->getIPAddress()
            );
            return redirect()->to(base_url('pengajuan-cuti/show/' . $id))->with('success', 'Data pengajuan cuti berhasil diperbarui dan sisa jatah cuti telah disesuaikan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal memperbarui pengajuan cuti #{id}: {message}', ['id' => $id, 'message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data pengajuan cuti. Silakan coba lagi.');
        }
    }

    /**
     * Hapus Pengajuan Cuti (dengan pengembalian kuota/sisa cuti otomatis dari ledger mutasi)
     */
    public function delete($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);
        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');

        if (!$this->canDeletePengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Anda tidak memiliki hak untuk menghapus pengajuan cuti ini.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $prevDeduction = $this->pengajuanModel->getDeductionByPengajuan((int) $id, (int) ($pengajuan['tahun_n'] ?? date('Y')));
            $restoredDays  = 0;

            if ($prevDeduction['deducted']) {
                $this->pegawaiModel->kembalikanCutiTahunanByYear(
                    (int) $pengajuan['id_pegawai'],
                    $prevDeduction['by_year'],
                    (int) $id,
                    $activeId,
                    'Pengembalian kuota penghapusan pengajuan'
                );
                $restoredDays = $prevDeduction['total'];
            }

            $this->pengajuanModel->delete((int) $id);
            $db->transCommit();

            $this->auditModel->catat(
                $activeId,
                'DELETE_PENGAJUAN',
                'pengajuan_cuti',
                (int) $id,
                "Hapus pengajuan #{$id} milik {$pengajuan['nama_pegawai']} ({$pengajuan['jenis_cuti']}), kuota kembali={$restoredDays} hari",
                (string) $this->request->getIPAddress()
            );

            if (!empty($pengajuan['lampiran_surat_dokter'])) {
                $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'surat_dokter' . DIRECTORY_SEPARATOR . basename($pengajuan['lampiran_surat_dokter']);
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            $msg = 'Surat permintaan cuti berhasil dihapus.';
            if ($restoredDays > 0) {
                $msg .= " Kuota cuti tahunan sebanyak {$restoredDays} hari telah otomatis dikembalikan ke saldo pegawai.";
            }

            return redirect()->to(base_url('pengajuan-cuti'))->with('success', $msg);
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal menghapus pengajuan cuti #{id}: {message}', ['id' => $id, 'message' => $e->getMessage()]);
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Gagal menghapus pengajuan cuti. Silakan coba lagi.');
        }
    }

    /**
     * Preview Detail Formulir Pengajuan Cuti
     */
    public function show($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);

        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');
        if (!$this->canViewPengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Anda tidak memiliki hak akses untuk melihat pengajuan cuti ini.');
        }

        $data = [
            'title'       => 'Detail Formulir Permintaan Cuti #' . $pengajuan['id'],
            'pengajuan'   => $pengajuan,
            'canEdit'     => $this->canEditPengajuan($pengajuan, $activeId, $activeRole),
            'canDelete'   => $this->canDeletePengajuan($pengajuan, $activeId, $activeRole),
            'canVerify'   => $this->isAuthorizedVerifikator($pengajuan, $activeId) && $pengajuan['status_atasan_langsung'] === 'Menunggu',
            'settings'    => $this->pengaturanModel->getSettings(),
            'riwayatCltn' => $this->pengajuanModel->getRiwayatCltn((int) $pengajuan['id_pegawai']),
            'pejabat'     => $this->getPejabatBerwenangAktif(),
        ];

        return view('pengajuan_cuti/show', $data);
    }

    /**
     * TAHAP 2 (TAHAP AKHIR): Verifikasi Atasan Langsung / Verifikator Aktif
     */
    public function pertimbanganAtasan($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);

        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');
        $atasan     = $this->pegawaiModel->find($activeId);

        if (!$atasan || !$this->isAuthorizedVerifikator($pengajuan, $activeId)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Anda bukan verifikator aktif yang ditunjuk pada pengajuan ini.');
        }

        if ($pengajuan['status_atasan_langsung'] !== 'Menunggu') {
            return redirect()->to(base_url('pengajuan-cuti/show/' . $id))->with('error', 'Pengajuan cuti ini sudah selesai diverifikasi.');
        }

        $data = [
            'title'               => 'Verifikasi Atasan Langsung - Permohonan Cuti #' . $pengajuan['id'],
            'pengajuan'           => $pengajuan,
            'atasan'              => $atasan,
            'activeRole'          => $activeRole,
            'settings'            => $this->pengaturanModel->getSettings(),
            'suggestedNomorSurat' => !empty($pengajuan['nomor_surat']) ? $pengajuan['nomor_surat'] : $this->pengajuanModel->suggestNomorSurat(),
        ];

        return view('pengajuan_cuti/review_atasan', $data);
    }

    /**
     * Memproses Verifikasi Atasan Langsung / Verifikator Aktif
     */
    public function prosesPertimbangan($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);
        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $activeId = (int) $this->session->get('active_pegawai_id');
        $atasan   = $this->pegawaiModel->find($activeId);

        if (!$atasan || !$this->isAuthorizedVerifikator($pengajuan, $activeId)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Anda bukan verifikator aktif yang ditunjuk pada pengajuan ini.');
        }

        if ($pengajuan['status_atasan_langsung'] !== 'Menunggu') {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Pengajuan cuti ini sudah diverifikasi sebelumnya.');
        }

        $rules = [
            'status_atasan_langsung'  => 'required|in_list[Disetujui,Perubahan,Ditangguhkan,Tidak Disetujui]',
            'catatan_atasan_langsung' => 'permit_empty',
            'nomor_surat'             => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $status     = (string) $this->request->getPost('status_atasan_langsung');
        $catatan    = (string) $this->request->getPost('catatan_atasan_langsung');
        $nomorSurat = trim((string) $this->request->getPost('nomor_surat'));

        if ($status !== 'Disetujui' && trim($catatan) === '') {
            return redirect()->back()->withInput()->with('error', 'Catatan alasan wajib diisi jika status verifikasi Perubahan, Ditangguhkan, atau Tidak Disetujui.');
        }

        $settings       = $this->pengaturanModel->getSettings();
        $hariLiburDates = $this->pengaturanModel->getHariLiburDates();
        $db             = \Config\Database::connect();
        $db->transBegin();

        try {
            $isMySql = ($db->DBDriver === 'MySQLi');
            if ($isMySql) {
                $db->query('SELECT id FROM pengajuan_cuti WHERE id = ? FOR UPDATE', [(int) $id]);
            }

            $lockedApproval = $db->table('pengajuan_cuti_persetujuan')
                ->where('id_pengajuan_cuti', (int) $id)
                ->where('urutan_tahap', 1)
                ->where('is_aktif', 1)
                ->get()
                ->getRowArray();

            if (!$lockedApproval || ($lockedApproval['status_keputusan'] ?? '') !== 'Menunggu') {
                $db->transRollback();
                return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Pengajuan cuti ini sudah diverifikasi sebelumnya.');
            }

            $updatePengajuan = ['status_akhir' => $status];
            if ($nomorSurat !== '') {
                $updatePengajuan['nomor_surat'] = $nomorSurat;
            }

            $harusPotongTahunan = false;
            if ($status === 'Disetujui') {
                if ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') {
                    $harusPotongTahunan = true;
                } elseif ($pengajuan['jenis_cuti'] === 'Cuti Bersama') {
                    $kebijakanSnapshot = $pengajuan['kebijakan_cuti_bersama_potong'] ?? null;
                    $harusPotongTahunan = ($kebijakanSnapshot !== null)
                        ? !empty($kebijakanSnapshot)
                        : !empty($settings['cuti_bersama_potong_tahunan']);
                }
            }

            if ($harusPotongTahunan) {
                if ($isMySql) {
                    $db->query('SELECT id FROM kuota_cuti_pegawai WHERE id_pegawai = ? FOR UPDATE', [(int) $pengajuan['id_pegawai']]);
                }

                $hariPotong = $this->aturanService->hitungHariPotong(
                    (int) $pengajuan['lama_cuti'],
                    (string) $pengajuan['satuan_lama_cuti'],
                    (string) $pengajuan['tanggal_mulai'],
                    (string) $pengajuan['tanggal_selesai'],
                    $hariLiburDates
                );
                $totalSisa = $this->pegawaiModel->getTotalSisaCutiTahunan((int) $pengajuan['id_pegawai']);
                if ($hariPotong > $totalSisa) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', "Saldo cuti tahunan pegawai tidak mencukupi ({$totalSisa} hari tersisa, dibutuhkan {$hariPotong} hari kerja).");
                }

                $potongDetail = $this->pegawaiModel->potongCutiTahunanDetail(
                    (int) $pengajuan['id_pegawai'],
                    $hariPotong,
                    (int) $id,
                    $activeId
                );
                if ($potongDetail === false) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Gagal memotong saldo cuti tahunan pegawai.');
                }
            }

            $this->pengajuanModel->upsertPersetujuanAtasan((int) $id, [
                'id_verifikator'    => $activeId,
                'status_keputusan'  => $status,
                'catatan'           => trim($catatan) !== '' ? $catatan : null,
                'tanggal_keputusan' => date('Y-m-d H:i:s'),
            ]);
            $this->pengajuanModel->update((int) $id, $updatePengajuan);
            $db->transCommit();
            $this->auditModel->catat(
                $activeId,
                'VERIFIKASI_PENGAJUAN',
                'pengajuan_cuti',
                (int) $id,
                "Verifikasi pengajuan #{$id} ({$pengajuan['nama_pegawai']}): {$status}",
                (string) $this->request->getIPAddress()
            );

            return redirect()->to(base_url('pengajuan-cuti'))->with('success', 'Verifikasi Atasan Langsung berhasil disimpan. Pengajuan cuti telah selesai.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal memproses verifikasi pengajuan #{id}: {message}', ['id' => $id, 'message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Gagal memproses verifikasi pengajuan cuti. Silakan coba lagi.');
        }
    }

    /**
     * Cetak Lembar Formulir Lampiran II SE Sekma No. 13 Tahun 2019
     */
    public function cetak($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);

        if (!$pengajuan) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Data pengajuan cuti tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');
        if (!$this->canViewPengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak. Anda tidak memiliki hak akses untuk mencetak pengajuan cuti ini.');
        }

        $data = [
            'title'     => 'Cetak Formulir Cuti - ' . $pengajuan['nama_pegawai'],
            'pengajuan' => $pengajuan,
            'settings'  => $this->pengaturanModel->getSettings(),
            'ketua'     => $this->getPejabatBerwenangAktif(),
        ];

        return view('pengajuan_cuti/cetak', $data);
    }

    /**
     * Mengunduh atau melihat lampiran Surat Keterangan Dokter
     */
    public function lampiran($id)
    {
        $pengajuan = $this->pengajuanModel->getDetail((int) $id);
        if (!$pengajuan || empty($pengajuan['lampiran_surat_dokter'])) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Lampiran Surat Keterangan Dokter tidak ditemukan.');
        }

        $activeRole = (string) $this->session->get('active_role');
        $activeId   = (int) $this->session->get('active_pegawai_id');
        if (!$this->canViewPengajuan($pengajuan, $activeId, $activeRole)) {
            return redirect()->to(base_url('pengajuan-cuti'))->with('error', 'Akses ditolak.');
        }

        $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'surat_dokter' . DIRECTORY_SEPARATOR . basename($pengajuan['lampiran_surat_dokter']);
        if (!is_file($filePath)) {
            return redirect()->to(base_url('pengajuan-cuti/show/' . $id))->with('error', 'Berkas lampiran tidak ditemukan di server.');
        }

        $detectedMime = mime_content_type($filePath) ?: 'application/octet-stream';
        $safeInline   = in_array($detectedMime, ['application/pdf', 'image/jpeg', 'image/png'], true);
        $mime         = $safeInline ? $detectedMime : 'application/octet-stream';
        $disposition  = $safeInline ? 'inline' : 'attachment';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . basename($filePath) . '"')
            ->setBody((string) file_get_contents($filePath));
    }
}
