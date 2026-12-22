<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="bi bi-person-gear text-success me-2"></i> Edit Profil &amp; Ubah Kata Sandi
                </h3>
                <p class="text-muted mb-0">Kelola informasi kepegawaian dan keamanan akun Anda</p>
            </div>
            <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="row g-4">
            <!-- Form Edit Profil -->
            <div class="col-lg-7">
                <div class="card card-ma h-100">
                    <div class="card-header-ma d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-person-vcard text-success me-2"></i> Data Profil Pengguna
                        </h5>
                        <span class="badge bg-success"><?= esc($pegawai['role']) ?></span>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('profil/update') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">NIP / Username Login</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['nip']) ?>" readonly disabled>
                                    <div class="form-text">NIP tidak dapat diubah secara mandiri.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Peran (Role)</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['role']) ?>" readonly disabled>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Nama Lengkap (beserta Gelar)</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['nama']) ?>" readonly disabled>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Jabatan</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['jabatan']) ?>" readonly disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Golongan / Ruang</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['golongan_ruang']) ?>" readonly disabled>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">Unit Kerja</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['unit_kerja']) ?>" readonly disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">Tanggal Mulai Kerja</label>
                                    <input type="date" class="form-control bg-light" value="<?= esc($pegawai['tanggal_mulai_kerja'] ?? '') ?>" readonly disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">Masa Kerja</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc($pegawai['masa_kerja']) ?>" readonly disabled>
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-light border small text-muted py-2 mb-0">
                                        <i class="bi bi-lock-fill me-1 text-secondary"></i>
                                        Data kepegawaian resmi (Nama, Jabatan, Golongan, Unit Kerja, TMT/Masa Kerja, dan Saldo Cuti) hanya dapat diubah oleh Administrator Kepegawaian. Anda dapat memperbarui Nomor Telepon dan Alamat di bawah ini.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Nomor Telepon / HP</label>
                                    <input type="text" name="nomor_telepon" class="form-control" value="<?= esc(old('nomor_telepon', $pegawai['nomor_telepon'] ?? '')) ?>" placeholder="Contoh: 081234567890">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Sisa Cuti Tahunan (N-2 / N-1 / N)</label>
                                    <input type="text" class="form-control bg-light" value="<?= (int)$pegawai['sisa_cuti_n_2'] ?> / <?= (int)$pegawai['sisa_cuti_n_1'] ?> / <?= (int)$pegawai['sisa_cuti_n'] ?> Hari" readonly disabled>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-secondary">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat domisili..."><?= esc(old('alamat', $pegawai['alamat'] ?? '')) ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-success px-4 fw-semibold">
                                    <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form Ubah Kata Sandi -->
            <div class="col-lg-5">
                <div class="card card-ma h-100">
                    <div class="card-header-ma">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-shield-lock text-warning me-2"></i> Ubah Kata Sandi
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('profil/password') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="currentPassword" class="form-control" placeholder="Masukkan kata sandi lama..." required autocomplete="current-password">
                                    <button class="btn btn-outline-secondary toggle-pass-btn" type="button" data-target="currentPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Kata Sandi Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="newPassword" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required autocomplete="new-password">
                                    <button class="btn btn-outline-secondary toggle-pass-btn" type="button" data-target="newPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirmPassword" class="form-control" placeholder="Ketik ulang kata sandi baru" minlength="6" required autocomplete="new-password">
                                    <button class="btn btn-outline-secondary toggle-pass-btn" type="button" data-target="confirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-light border small text-muted mb-4">
                                <i class="bi bi-info-circle me-1"></i> Gunakan kata sandi yang kuat minimal 6 karakter dan jangan bagikan kata sandi kepada pihak lain.
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning text-dark fw-bold">
                                    <i class="bi bi-key-fill me-1"></i> Perbarui Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-pass-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            if (!input || !icon) return;

            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
});
</script>
<?= $this->endSection() ?>
