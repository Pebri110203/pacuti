<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
    $totalSisa      = (int) $pegawai['sisa_cuti_n_2'] + (int) $pegawai['sisa_cuti_n_1'] + (int) $pegawai['sisa_cuti_n'];
    $selectedJenis  = old('jenis_cuti', 'Cuti Tahunan');
?>

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">

        <!-- Navigasi Back & Info -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
            </a>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="badge bg-info text-dark px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i> Masa Kerja: <?= esc($masaKerjaTeks) ?>
                </span>
                <span class="badge bg-primary px-3 py-2">
                    <i class="bi bi-info-circle me-1"></i> Tahap 1: Pengisian Formulir (<?= esc($pegawai['nama']) ?>)
                </span>
            </div>
        </div>

        <!-- Alert Validasi Client-Side -->
        <div id="clientValidationAlert" class="alert alert-danger d-none shadow-sm" role="alert">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Pengajuan Belum Memenuhi Ketentuan:</div>
            <ul id="clientValidationList" class="mb-0 small"></ul>
        </div>

        <!-- Kartu Formulir Berstandar Lampiran II SE Sekma 13/2019 -->
        <div class="card card-ma p-4 p-md-5 form-lampiran mb-5">

            <!-- Header Formulir Resmi -->
            <div class="text-start mb-3" style="font-size: 0.72rem; line-height: 1.25;">
                <div>LAMPIRAN II</div>
                <div>SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG</div>
                <div>NOMOR 13 TAHUN 2019</div>
            </div>

            <div class="text-end mb-4">
                <div class="fst-italic">Pontianak, <?= tanggal_indonesia(date('Y-m-d')) ?></div>
                <div class="mt-2">
                    Kepada Yth.<br>
                    <strong>Ketua Pengadilan Tinggi Pontianak</strong><br>
                    melalui <strong>Atasan Langsung</strong><br>
                    di Pontianak
                </div>
            </div>

            <div class="text-center mb-4">
                <h5 class="fw-bold mb-1 text-uppercase text-decoration-underline" style="letter-spacing: 0.5px;">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h5>
                <div class="small text-muted">Nomor Registrasi: CUTI-<?= date('Ymd') ?>-XXXX (Dibuat Otomatis)</div>
            </div>

            <form action="<?= base_url('pengajuan-cuti/store') ?>" method="POST" enctype="multipart/form-data" id="formPengajuanCuti">
                <?= csrf_field() ?>

                <!-- I. DATA PEGAWAI -->
                <div class="form-romawi-title mb-2">
                    I. DATA PEGAWAI
                </div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 18%;" class="fw-bold bg-light">Nama</td>
                                <td style="width: 32%;"><?= esc($pegawai['nama']) ?></td>
                                <td style="width: 18%;" class="fw-bold bg-light">NIP</td>
                                <td style="width: 32%;"><?= esc($pegawai['nip']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Jabatan</td>
                                <td><?= esc($pegawai['jabatan']) ?></td>
                                <td class="fw-bold bg-light">Masa Kerja</td>
                                <td>
                                    <?= esc($pegawai['masa_kerja']) ?>
                                    <?php if (!empty($pegawai['tanggal_mulai_kerja'])): ?>
                                        <span class="text-muted small">(Mulai Kerja: <?= date('d/m/Y', strtotime($pegawai['tanggal_mulai_kerja'])) ?>)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Golongan / Ruang</td>
                                <td><?= esc($pegawai['golongan_ruang']) ?></td>
                                <td class="fw-bold bg-light">Unit Kerja</td>
                                <td><?= esc($pegawai['unit_kerja']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- II. JENIS CUTI YANG DIAMBIL (7 Jenis Cuti) -->
                <div class="form-romawi-title mb-2">
                    II. JENIS CUTI YANG DIAMBIL
                </div>
                <div class="table-responsive mb-2">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 50%;">
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti1" value="Cuti Tahunan" <?= ($selectedJenis === 'Cuti Tahunan') ? 'checked' : '' ?> required>
                                        <label class="form-check-label fw-bold" for="cuti1">1. Cuti Tahunan</label>
                                    </div>
                                </td>
                                <td style="width: 50%;">
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti2" value="Cuti Besar" <?= ($selectedJenis === 'Cuti Besar') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti2">2. Cuti Besar</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti3" value="Cuti Sakit" <?= ($selectedJenis === 'Cuti Sakit') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti3">3. Cuti Sakit</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti4" value="Cuti Melahirkan" <?= ($selectedJenis === 'Cuti Melahirkan') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti4">4. Cuti Melahirkan</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti5" value="Cuti Karena Alasan Penting" <?= ($selectedJenis === 'Cuti Karena Alasan Penting') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti5">5. Cuti Karena Alasan Penting</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti6" value="Cuti Bersama" <?= ($selectedJenis === 'Cuti Bersama') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti6">6. Cuti Bersama</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check py-1">
                                        <input class="form-check-input" type="radio" name="jenis_cuti" id="cuti7" value="Cuti Di Luar Tanggungan Negara" <?= ($selectedJenis === 'Cuti Di Luar Tanggungan Negara') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold" for="cuti7">7. Cuti Di Luar Tanggungan Negara (CLTN)</label>
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    Riwayat CLTN tercatat: <strong><?= count($riwayatCltn) ?> kali</strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Panduan Aturan Jenis Cuti Terpilih -->
                <div id="infoAturanJenisCuti" class="alert alert-light border small text-dark mb-4" style="font-family: 'Plus Jakarta Sans', sans-serif;"></div>

                <!-- Panel Khusus Cuti Sakit -->
                <div id="panelCutiSakit" class="card border-danger bg-danger-subtle mb-4 d-none" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <div class="card-body p-3">
                        <div class="fw-bold text-danger mb-2">
                            <i class="bi bi-file-medical-fill me-1"></i> Kelengkapan Medis (Wajib untuk Cuti Sakit)
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Keterangan Medis / Diagnosa Singkat</label>
                                <textarea name="keterangan_medis" id="keteranganMedis" class="form-control form-control-sm" rows="2" placeholder="Contoh: Demam tinggi, disarankan istirahat 3 hari oleh dr. Budi (RSUD)..."><?= esc(old('keterangan_medis')) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Unggah Surat Keterangan Dokter (PDF/JPG/PNG, Maks. 2MB)</label>
                                <input type="file" name="lampiran_surat_dokter" id="lampiranSuratDokter" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text text-dark">Wajib diisi/diunggah (khususnya cuti sakit &gt; 1 hari wajib lampiran surat dokter).</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel Khusus Cuti Bersama -->
                <div id="panelCutiBersama" class="alert alert-warning border-warning mb-4 d-none" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <div class="fw-bold"><i class="bi bi-calendar-event-fill me-1"></i> Pengaturan Cuti Bersama (Kebijakan Pemerintah / Keppres)</div>
                    <div class="small mt-1">
                        Status konfigurasi saat ini:
                        <?php if (!empty($settings['cuti_bersama_potong_tahunan'])): ?>
                            <span class="badge bg-danger">MEMOTONG JATAH CUTI TAHUNAN</span> (Saldo Anda: <?= $totalSisa ?> hari).
                        <?php else: ?>
                            <span class="badge bg-success">TIDAK MEMOTONG JATAH CUTI TAHUNAN</span> (Saldo tahunan Anda tetap utuh).
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Panel Khusus CLTN -->
                <div id="panelCltn" class="alert alert-secondary border-secondary mb-4 d-none" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <div class="fw-bold"><i class="bi bi-journal-bookmark-fill me-1"></i> Ketentuan Cuti Di Luar Tanggungan Negara (CLTN)</div>
                    <div class="small mt-1">
                        Syarat masa kerja minimal: <strong><?= (int) ($settings['cltn_min_masa_kerja_tahun'] ?? 5) ?> tahun</strong> &bull;
                        Batas maksimal durasi: <strong><?= (int) ($settings['cltn_max_durasi_bulan'] ?? 36) ?> bulan</strong> &bull;
                        Tidak memotong jatah cuti tahunan, namun tercatat khusus pada riwayat cuti pegawai.
                    </div>
                </div>

                <!-- III. ALASAN CUTI -->
                <div class="form-romawi-title mb-2">
                    III. ALASAN CUTI
                </div>
                <div class="mb-4">
                    <textarea name="alasan_cuti" class="form-control" rows="3" placeholder="Tuliskan alasan permohonan cuti secara jelas dan terperinci..." required><?= esc(old('alasan_cuti')) ?></textarea>
                    <div class="form-text text-muted">Contoh: Kepentingan keluarga / Menghadiri pernikahan kerabat / Istirahat pemulihan kesehatan / Mengurus orang tua sakit, dll.</div>
                </div>

                <!-- IV. LAMANYA CUTI -->
                <div class="form-romawi-title mb-2">
                    IV. LAMANYA CUTI
                </div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 20%;" class="fw-bold bg-light">Selama</td>
                                <td style="width: 30%;">
                                    <div class="input-group">
                                        <input type="number" name="lama_cuti" id="lamaCuti" class="form-control" value="<?= esc((string) old('lama_cuti', 1)) ?>" min="1" required>
                                        <select name="satuan_lama_cuti" id="satuanLamaCuti" class="form-select" style="max-width: 110px;">
                                            <option value="Hari" <?= old('satuan_lama_cuti') === 'Hari' ? 'selected' : '' ?>>Hari</option>
                                            <option value="Bulan" <?= old('satuan_lama_cuti') === 'Bulan' ? 'selected' : '' ?>>Bulan</option>
                                            <option value="Tahun" <?= old('satuan_lama_cuti') === 'Tahun' ? 'selected' : '' ?>>Tahun</option>
                                        </select>
                                    </div>
                                </td>
                                <td style="width: 20%;" class="fw-bold bg-light">Mulai Tanggal s/d Selesai</td>
                                <td style="width: 30%;">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small mb-1 text-muted">Mulai:</label>
                                            <input type="date" name="tanggal_mulai" id="tanggalMulai" class="form-control" value="<?= esc((string) old('tanggal_mulai', date('Y-m-d'))) ?>" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small mb-1 text-muted">Selesai:</label>
                                            <input type="date" name="tanggal_selesai" id="tanggalSelesai" class="form-control" value="<?= esc((string) old('tanggal_selesai', date('Y-m-d'))) ?>" required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- V. CATATAN CUTI (Dengan Kolom Paraf Petugas Cuti) -->
                <?= view('pengajuan_cuti/_catatan_cuti_form', [
                    'pegawai'                => $pegawai,
                    'saldoTampil'            => [
                        'n_2' => (int) $pegawai['sisa_cuti_n_2'],
                        'n_1' => (int) $pegawai['sisa_cuti_n_1'],
                        'n'   => (int) $pegawai['sisa_cuti_n'],
                    ],
                    'keteranganLainnyaValue' => '',
                ]) ?>

                <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI -->
                <div class="form-romawi-title mb-2">
                    VI. ALAMAT SELAMA MENJALANKAN CUTI
                </div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 60%;" class="align-top">
                                    <label class="form-label fw-bold mb-1">Alamat Lengkap:</label>
                                    <textarea name="alamat_selama_cuti" class="form-control" rows="3" placeholder="Masukkan alamat lengkap lokasi selama Anda menjalankan cuti..." required><?= esc(old('alamat_selama_cuti', $pegawai['alamat'] ?? '')) ?></textarea>
                                </td>
                                <td style="width: 40%;" class="align-top">
                                    <label class="form-label fw-bold mb-1">TELP / No. HP:</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                        <input type="text" name="nomor_telepon" class="form-control" placeholder="Contoh: 08123456789" value="<?= esc(old('nomor_telepon', $pegawai['nomor_telepon'] ?? '')) ?>" required>
                                    </div>
                                    <div class="text-center mt-3 pt-2 border-top">
                                        <div class="small text-muted mb-4">Hormat saya (Pemohon),</div>
                                        <div class="fw-bold text-decoration-underline"><?= esc($pegawai['nama']) ?></div>
                                        <div class="small">NIP. <?= esc($pegawai['nip']) ?></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pilihan Tujuan Atasan Langsung (Kasubbag) -->
                <div class="card bg-light border-secondary mb-4 p-3 no-print">
                    <div class="fw-bold mb-2 text-secondary"><i class="bi bi-diagram-3-fill me-1"></i> Penentuan Verifikator (Atasan Langsung / Kasubbag):</div>
                    <div class="row g-3">
                        <div class="<?= session()->get('active_role') === 'Admin' ? 'col-md-7' : 'col-12' ?>">
                            <label class="form-label small fw-bold">Atasan Langsung (Kasubbag):</label>
                            <select name="id_atasan_langsung" class="form-select" required>
                                <?php foreach ($atasanList as $atasan): ?>
                                    <option value="<?= $atasan['id'] ?>" <?= (string) old('id_atasan_langsung') === (string) $atasan['id'] ? 'selected' : '' ?>>
                                        <?= esc($atasan['nama']) ?> - <?= esc($atasan['jabatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text text-muted">Verifikasi dan persetujuan akhir sistem dilakukan oleh Kasubbag sebagai Atasan Langsung.</div>
                        </div>
                        <?php if (session()->get('active_role') === 'Admin'): ?>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Nomor Surat (Opsional):</label>
                            <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 123/KPT.W17-U/KP5.3/XII/2026" value="<?= esc(old('nomor_surat')) ?>">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- VII. PERTIMBANGAN ATASAN LANGSUNG (Disabled / Tahap Verifikasi Kasubbag) -->
                <div class="form-romawi-title mb-2 d-flex justify-content-between align-items-center">
                    <span>VII. PERTIMBANGAN ATASAN LANGSUNG (KASUBBAG)</span>
                    <span class="badge bg-secondary font-monospace" style="font-size: 0.7rem;">DIVERIFIKASI OLEH KASUBBAG</span>
                </div>
                <div class="table-responsive mb-4 opacity-75">
                    <table class="table-form-bordered bg-light">
                        <thead>
                            <tr>
                                <th style="width: 25%;">DISETUJUI</th>
                                <th style="width: 25%;">PERUBAHAN</th>
                                <th style="width: 25%;">DITANGGUHKAN</th>
                                <th style="width: 25%;">TIDAK DISETUJUI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center">
                                <td><input type="radio" class="form-check-input" disabled></td>
                                <td><input type="radio" class="form-check-input" disabled></td>
                                <td><input type="radio" class="form-check-input" disabled></td>
                                <td><input type="radio" class="form-check-input" disabled></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="p-3">
                                    <div class="small fw-bold text-muted mb-1">Catatan / Alasan Atasan Langsung:</div>
                                    <div class="text-muted fst-italic small">[Kolom ini akan diisi oleh Kasubbag (Atasan Langsung) saat verifikasi]</div>
                                </td>
                                <td class="text-center p-3">
                                    <div class="small text-muted mb-4">Atasan Langsung,</div>
                                    <div class="fw-bold text-muted text-decoration-underline"><?= esc($atasanList[0]['nama'] ?? '-') ?></div>
                                    <div class="small text-muted">NIP. <?= esc($atasanList[0]['nip'] ?? '-') ?></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Aksi Submit -->
                <div class="d-flex justify-content-end gap-2 pt-3 border-top no-print">
                    <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-secondary px-4">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 fw-bold">
                        <i class="bi bi-send-check me-1"></i> Kirim Pengajuan Cuti
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= view('pengajuan_cuti/_form_scripts', [
    'formId'              => 'formPengajuanCuti',
    'masaKerjaBulan'      => $masaKerjaBulan,
    'saldoTersedia'       => $totalSisa,
    'pendingTahunan'      => $pendingTahunan ?? 0,
    'hariLiburDates'      => $hariLiburDates ?? [],
    'settings'            => $settings,
    'hasExistingLampiran' => false,
]) ?>
<?= $this->endSection() ?>
