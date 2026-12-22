<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="bi bi-sliders text-success me-2"></i> Pengaturan Aturan Cuti
                </h3>
                <p class="text-muted mb-0">Konfigurasi kebijakan Cuti Bersama, CLTN, Verifikator Aktif, Hari Libur Nasional, dan Rollover Kuota</p>
            </div>
            <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- 1. Kebijakan Cuti Bersama & CLTN -->
        <div class="card card-ma mb-4">
            <div class="card-body p-4">
                <form action="<?= base_url('pengaturan-cuti/update') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                            <i class="bi bi-calendar-event text-warning me-2"></i> 1. Kebijakan Cuti Bersama
                        </h5>
                        <div class="form-check form-switch p-3 bg-light border rounded ps-5">
                            <input class="form-check-input" type="checkbox" role="switch" id="switchCutiBersama" name="cuti_bersama_potong_tahunan" value="1" <?= !empty($settings['cuti_bersama_potong_tahunan']) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold text-dark" for="switchCutiBersama">
                                Cuti Bersama memotong jatah Cuti Tahunan pegawai
                            </label>
                            <div class="small text-muted mt-1">
                                Jika <strong>aktif</strong>, setiap pengajuan Cuti Bersama yang disetujui akan memotong sisa jatah Cuti Tahunan pegawai dan memvalidasi kecukupan saldo.<br>
                                Jika <strong>nonaktif</strong>, Cuti Bersama mengikuti ketentuan tidak memotong hak Cuti Tahunan.
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                            <i class="bi bi-journal-bookmark text-secondary me-2"></i> 2. Ketentuan Cuti Di Luar Tanggungan Negara (CLTN)
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Minimal Masa Kerja (Tahun) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="cltn_min_masa_kerja_tahun" class="form-control" min="0" max="40" value="<?= (int) ($settings['cltn_min_masa_kerja_tahun'] ?? 5) ?>" required>
                                    <span class="input-group-text">Tahun</span>
                                </div>
                                <div class="form-text">Standar PP 11/2017 &amp; BKN 24/2017: minimal 5 tahun bekerja terus-menerus.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Batas Waktu Maksimal CLTN (Bulan) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="cltn_max_durasi_bulan" class="form-control" min="1" max="60" value="<?= (int) ($settings['cltn_max_durasi_bulan'] ?? 36) ?>" required>
                                    <span class="input-group-text">Bulan</span>
                                </div>
                                <div class="form-text">Standar maksimal 36 bulan (3 tahun).</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Kebijakan Cuti
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. Penetapan Verifikator Aktif (Khusus Admin, menggantikan hardcode NIP) -->
        <?php if (($activeRole ?? '') === 'Admin'): ?>
        <div class="card card-ma mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-person-badge text-primary me-2"></i> 3. Penetapan Verifikator &amp; Pejabat Penandatangan Aktif
                </h5>
                <form action="<?= base_url('pengaturan-cuti/verifikator') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Atasan Langsung Aktif (Verifikator Utama)</label>
                            <select name="id_atasan_langsung" class="form-select" required>
                                <?php foreach (($pegawaiOptions ?? []) as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= ((int) ($atasanAktif['id'] ?? 0) === (int) $p['id']) ? 'selected' : '' ?>>
                                        <?= esc($p['nama']) ?> (<?= esc($p['nip']) ?>) - <?= esc($p['jabatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Memverifikasi permohonan cuti pegawai.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Pejabat Berwenang Aktif (Ketua / Penandatangan Bagian VIII)</label>
                            <select name="id_pejabat_berwenang" class="form-select" required>
                                <?php foreach (($pegawaiOptions ?? []) as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>" <?= ((int) ($pejabatAktif['id'] ?? 0) === (int) $p['id']) ? 'selected' : '' ?>>
                                        <?= esc($p['nama']) ?> (<?= esc($p['nip']) ?>) - <?= esc($p['jabatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Tercetak di Bagian VIII &amp; menjadi verifikator jika Atasan Langsung mengajukan cuti sendiri.</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end pt-2 border-top">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Verifikator Aktif
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- 3. Master Hari Libur Nasional -->
        <div class="card card-ma mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-calendar2-x text-danger me-2"></i> 4. Master Hari Libur Nasional (Pengecualian Hari Kerja)
                </h5>
                <form action="<?= base_url('pengaturan-cuti/hari-libur/store') ?>" method="POST" class="row g-2 align-items-end mb-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-secondary">Keterangan Hari Libur</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Hari Raya Natal" required>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_cuti_bersama" id="chkLiburCutiBersama" value="1">
                            <label class="form-check-label small" for="chkLiburCutiBersama">Cuti Bersama</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th style="width: 22%;">Tanggal</th>
                                <th>Keterangan</th>
                                <th style="width: 18%;">Kategori</th>
                                <th style="width: 12%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($hariLiburList)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3 small">Belum ada hari libur nasional yang ditambahkan. Akhir pekan (Sabtu &amp; Minggu) otomatis dikecualikan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($hariLiburList as $hl): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc(tanggal_indonesia($hl['tanggal'])) ?></td>
                                        <td><?= esc($hl['keterangan']) ?></td>
                                        <td>
                                            <?php if (!empty($hl['is_cuti_bersama'])): ?>
                                                <span class="badge bg-warning text-dark">Cuti Bersama</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger">Libur Nasional</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <form action="<?= base_url('pengaturan-cuti/hari-libur/delete/' . $hl['id']) ?>" method="POST" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 4. Rollover Kuota Cuti Tahunan (Khusus Admin) -->
        <?php if (($activeRole ?? '') === 'Admin'): ?>
        <div class="card card-ma border-warning mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-arrow-repeat text-warning me-2"></i> 5. Rollover &amp; Pembukaan Kuota Cuti Tahunan
                </h5>
                <p class="small text-muted mb-3">
                    Sesuai PP 11/2017 &amp; Peraturan BKN 24/2017: sisa cuti yang lebih tua dari 2 tahun akan dihanguskan, sisa tahun N-1 &amp; N-2 dibatasi maksimal 6 hari per tahun, dan kuota tahun baru dibuka 12 hari untuk seluruh pegawai. Proses ini aman (idempotent) bila dijalankan ulang.
                </p>
                <form action="<?= base_url('pengaturan-cuti/rollover') ?>" method="POST" class="row g-2 align-items-end" onsubmit="return confirm('Jalankan rollover kuota cuti tahunan untuk tahun yang dipilih?');">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Tahun Baru (N)</label>
                        <input type="number" name="tahun_rollover" class="form-control" min="2020" max="<?= (int) date('Y') + 2 ?>" value="<?= (int) date('Y') ?>" required>
                    </div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-arrow-repeat me-1"></i> Jalankan Rollover Kuota Tahunan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
