<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-person-lines-fill text-success me-2"></i>
                <?= $isEdit ? 'Edit Data Pegawai' : 'Tambah Pegawai Baru' ?>
            </h3>
            <a href="<?= base_url('admin/pegawai') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card card-ma">
            <div class="card-body p-4">
                <form action="<?= $isEdit ? base_url('admin/pegawai/update/' . $pegawai['id']) : base_url('admin/pegawai/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">NIP / Username <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control" value="<?= esc(old('nip', $pegawai['nip'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Peran (Role) <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <?php $curRole = old('role', $pegawai['role'] ?? 'Pegawai'); ?>
                                <option value="Pegawai" <?= $curRole === 'Pegawai' ? 'selected' : '' ?>>Pegawai</option>
                                <option value="Atasan Langsung" <?= $curRole === 'Atasan Langsung' ? 'selected' : '' ?>>Atasan Langsung (Kasubbag)</option>
                                <option value="Pejabat Berwenang" <?= $curRole === 'Pejabat Berwenang' ? 'selected' : '' ?>>Pejabat Berwenang (Non-Verifikator)</option>
                                <option value="Admin" <?= $curRole === 'Admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-secondary">Nama Lengkap (beserta Gelar) <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= esc(old('nama', $pegawai['nama'] ?? '')) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" name="jabatan" class="form-control" value="<?= esc(old('jabatan', $pegawai['jabatan'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Golongan / Ruang <span class="text-danger">*</span></label>
                            <input type="text" name="golongan_ruang" class="form-control" value="<?= esc(old('golongan_ruang', $pegawai['golongan_ruang'] ?? '')) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" name="unit_kerja" class="form-control" value="<?= esc(old('unit_kerja', $pegawai['unit_kerja'] ?? 'Pengadilan Tinggi Pontianak')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Tanggal Mulai Kerja (TMT)</label>
                            <input type="date" name="tanggal_mulai_kerja" class="form-control" value="<?= esc(old('tanggal_mulai_kerja', $pegawai['tanggal_mulai_kerja'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Masa Kerja <span class="text-danger">*</span></label>
                            <input type="text" name="masa_kerja" class="form-control" value="<?= esc(old('masa_kerja', $pegawai['masa_kerja'] ?? '-')) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Sisa Cuti N-2</label>
                            <input type="number" name="sisa_cuti_n_2" class="form-control" min="0" value="<?= esc((string) old('sisa_cuti_n_2', $pegawai['sisa_cuti_n_2'] ?? 0)) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Sisa Cuti N-1</label>
                            <input type="number" name="sisa_cuti_n_1" class="form-control" min="0" value="<?= esc((string) old('sisa_cuti_n_1', $pegawai['sisa_cuti_n_1'] ?? 0)) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Sisa Cuti N</label>
                            <input type="number" name="sisa_cuti_n" class="form-control" min="0" value="<?= esc((string) old('sisa_cuti_n', $pegawai['sisa_cuti_n'] ?? 12)) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" class="form-control" value="<?= esc(old('nomor_telepon', $pegawai['nomor_telepon'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">
                                Kata Sandi <?= $isEdit ? '(Kosongkan jika tidak ingin mengubah)' : '<span class="text-danger">*</span>' ?>
                            </label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" <?= $isEdit ? '' : 'required' ?>>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"><?= esc(old('alamat', $pegawai['alamat'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= base_url('admin/pegawai') ?>" class="btn btn-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
