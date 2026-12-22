<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
    $selectedJenis  = old('jenis_cuti', $pengajuan['jenis_cuti']);
    $selectedSatuan = old('satuan_lama_cuti', $pengajuan['satuan_lama_cuti']);
    $totalSisa      = (int) $saldoEfektif['total'];
?>

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">

        <!-- Navigasi Back & Info -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <a href="<?= base_url('pengajuan-cuti/show/' . $pengajuan['id']) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
            </a>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="badge bg-info text-dark px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i> Masa Kerja: <?= esc($masaKerjaTeks) ?>
                </span>
                <span class="badge bg-primary px-3 py-2">
                    <i class="bi bi-pencil-square me-1"></i> Edit Pengajuan Cuti #<?= esc($pengajuan['id']) ?> (<?= esc($pegawai['nama']) ?>)
                </span>
            </div>
        </div>

        <!-- Alert Validasi Client-Side -->
        <div id="clientValidationAlert" class="alert alert-danger d-none shadow-sm" role="alert">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i> Perubahan Belum Memenuhi Ketentuan:</div>
            <ul id="clientValidationList" class="mb-0 small"></ul>
        </div>

        <div class="card card-ma p-4 p-md-5 form-lampiran mb-5">

            <!-- Header Formulir Resmi -->
            <div class="text-start mb-3" style="font-size: 0.72rem; line-height: 1.25;">
                <div>LAMPIRAN II</div>
                <div>SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG</div>
                <div>NOMOR 13 TAHUN 2019</div>
            </div>

            <div class="text-center mb-4">
                <h5 class="fw-bold mb-1 text-uppercase text-decoration-underline" style="letter-spacing: 0.5px;">EDIT FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h5>
                <div class="small text-muted">
                    ID Pengajuan: #<?= esc($pengajuan['id']) ?> | Status Saat Ini: <strong><?= esc($pengajuan['status_akhir']) ?></strong>
                    <?php if ($pengajuan['status_akhir'] === 'Disetujui'): ?>
                        <span class="text-success fw-semibold">(Sisa jatah cuti akan dihitung ulang otomatis saat disimpan)</span>
                    <?php endif; ?>
                </div>
            </div>

            <form action="<?= base_url('pengajuan-cuti/update/' . $pengajuan['id']) ?>" method="POST" enctype="multipart/form-data" id="formEditPengajuanCuti">
                <?= csrf_field() ?>

                <!-- I. DATA PEGAWAI -->
                <div class="form-romawi-title mb-2">I. DATA PEGAWAI</div>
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
                <div class="form-romawi-title mb-2">II. JENIS CUTI YANG DIAMBIL</div>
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
                                    Riwayat CLTN lainnya: <strong><?= count($riwayatCltn) ?> kali</strong>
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
                            <i class="bi bi-file-medical-fill me-1"></i> Kelengkapan Medis (Cuti Sakit)
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Keterangan Medis / Diagnosa Singkat</label>
                                <textarea name="keterangan_medis" id="keteranganMedis" class="form-control form-control-sm" rows="2" placeholder="Tuliskan keterangan medis..."><?= esc(old('keterangan_medis', $pengajuan['keterangan_medis'] ?? '')) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Unggah / Ganti Surat Keterangan Dokter (PDF/JPG/PNG, Maks. 2MB)</label>
                                <input type="file" name="lampiran_surat_dokter" id="lampiranSuratDokter" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                <?php if (!empty($pengajuan['lampiran_surat_dokter'])): ?>
                                    <div class="small mt-1">
                                        Lampiran saat ini:
                                        <a href="<?= base_url('pengajuan-cuti/lampiran/' . $pengajuan['id']) ?>" target="_blank" class="fw-bold text-decoration-underline">
                                            <i class="bi bi-paperclip"></i> Lihat Surat Dokter
                                        </a>
                                    </div>
                                <?php endif; ?>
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
                            <span class="badge bg-danger">MEMOTONG JATAH CUTI TAHUNAN</span> (Saldo tersedia: <?= $totalSisa ?> hari).
                        <?php else: ?>
                            <span class="badge bg-success">TIDAK MEMOTONG JATAH CUTI TAHUNAN</span>.
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Panel Khusus CLTN -->
                <div id="panelCltn" class="alert alert-secondary border-secondary mb-4 d-none" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <div class="fw-bold"><i class="bi bi-journal-bookmark-fill me-1"></i> Ketentuan Cuti Di Luar Tanggungan Negara (CLTN)</div>
                    <div class="small mt-1">
                        Syarat masa kerja minimal: <strong><?= (int) ($settings['cltn_min_masa_kerja_tahun'] ?? 5) ?> tahun</strong> &bull;
                        Batas maksimal durasi: <strong><?= (int) ($settings['cltn_max_durasi_bulan'] ?? 36) ?> bulan</strong> &bull;
                        Tidak memotong jatah cuti tahunan, tercatat khusus pada riwayat cuti pegawai.
                    </div>
                </div>

                <!-- III. ALASAN CUTI -->
                <div class="form-romawi-title mb-2">III. ALASAN CUTI</div>
                <div class="mb-4">
                    <textarea name="alasan_cuti" class="form-control" rows="3" required><?= esc(old('alasan_cuti', $pengajuan['alasan_cuti'])) ?></textarea>
                </div>

                <!-- IV. LAMANYA CUTI -->
                <div class="form-romawi-title mb-2">IV. LAMANYA CUTI</div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 20%;" class="fw-bold bg-light">Selama</td>
                                <td style="width: 30%;">
                                    <div class="input-group">
                                        <input type="number" name="lama_cuti" id="lamaCuti" class="form-control" value="<?= esc(old('lama_cuti', $pengajuan['lama_cuti'])) ?>" min="1" required>
                                        <select name="satuan_lama_cuti" id="satuanLamaCuti" class="form-select" style="max-width: 110px;">
                                            <option value="Hari" <?= $selectedSatuan === 'Hari' ? 'selected' : '' ?>>Hari</option>
                                            <option value="Bulan" <?= $selectedSatuan === 'Bulan' ? 'selected' : '' ?>>Bulan</option>
                                            <option value="Tahun" <?= $selectedSatuan === 'Tahun' ? 'selected' : '' ?>>Tahun</option>
                                        </select>
                                    </div>
                                </td>
                                <td style="width: 20%;" class="fw-bold bg-light">Mulai Tanggal s/d Selesai</td>
                                <td style="width: 30%;">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small mb-1 text-muted">Mulai:</label>
                                            <input type="date" name="tanggal_mulai" id="tanggalMulai" class="form-control" value="<?= esc(old('tanggal_mulai', $pengajuan['tanggal_mulai'])) ?>" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small mb-1 text-muted">Selesai:</label>
                                            <input type="date" name="tanggal_selesai" id="tanggalSelesai" class="form-control" value="<?= esc(old('tanggal_selesai', $pengajuan['tanggal_selesai'])) ?>" required>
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
                    'saldoTampil'            => $saldoEfektif,
                    'keteranganLainnyaValue' => $pengajuan['keterangan_cuti_lainnya'] ?? '',
                ]) ?>

                <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI -->
                <div class="form-romawi-title mb-2">VI. ALAMAT SELAMA MENJALANKAN CUTI</div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 60%;" class="align-top">
                                    <label class="form-label fw-bold mb-1">Alamat Lengkap:</label>
                                    <textarea name="alamat_selama_cuti" class="form-control" rows="3" required><?= esc(old('alamat_selama_cuti', $pengajuan['alamat_selama_cuti'])) ?></textarea>
                                </td>
                                <td style="width: 40%;" class="align-top">
                                    <label class="form-label fw-bold mb-1">TELP / No. HP:</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                        <input type="text" name="nomor_telepon" class="form-control" value="<?= esc(old('nomor_telepon', $pengajuan['nomor_telepon'])) ?>" required>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pilihan Tujuan Atasan Langsung (Kasubbag) & Nomor Surat (Admin) -->
                <?php $selectedAtasan = (string) old('id_atasan_langsung', $pengajuan['id_atasan_langsung']); ?>
                <div class="card bg-light border-secondary mb-4 p-3 no-print">
                    <div class="fw-bold mb-2 text-secondary"><i class="bi bi-diagram-3-fill me-1"></i> Verifikator &amp; Administrasi Surat:</div>
                    <div class="row g-3">
                        <div class="<?= ($activeRole === 'Admin') ? 'col-md-7' : 'col-12' ?>">
                            <label class="form-label small fw-bold">Atasan Langsung (Kasubbag):</label>
                            <select name="id_atasan_langsung" class="form-select" required>
                                <?php foreach ($atasanList as $atasan): ?>
                                    <option value="<?= $atasan['id'] ?>" <?= $selectedAtasan === (string) $atasan['id'] ? 'selected' : '' ?>>
                                        <?= esc($atasan['nama']) ?> - <?= esc($atasan['jabatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($activeRole === 'Admin'): ?>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Nomor Surat:</label>
                            <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 123/KPT.W17-U/KP5.3/XII/2026" value="<?= esc(old('nomor_surat', $pengajuan['nomor_surat'] ?? '')) ?>">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tombol Aksi Submit -->
                <div class="d-flex justify-content-end gap-2 pt-3 border-top no-print">
                    <a href="<?= base_url('pengajuan-cuti/show/' . $pengajuan['id']) ?>" class="btn btn-secondary px-4">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Pengajuan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= view('pengajuan_cuti/_form_scripts', [
    'formId'              => 'formEditPengajuanCuti',
    'masaKerjaBulan'      => $masaKerjaBulan,
    'saldoTersedia'       => $totalSisa,
    'pendingTahunan'      => $pendingTahunan ?? 0,
    'hariLiburDates'      => $hariLiburDates ?? [],
    'settings'            => $settings,
    'hasExistingLampiran' => !empty($pengajuan['lampiran_surat_dokter']),
]) ?>
<?= $this->endSection() ?>
