<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">
            <i class="bi bi-people-fill text-success me-2"></i> Manajemen Data Pegawai &amp; Akun
        </h3>
        <p class="text-muted mb-0">Kelola data kepegawaian, hak akses peran, dan saldo cuti tahunan</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= base_url('admin/pegawai/create') ?>" class="btn btn-success px-3 py-2 shadow-sm fw-semibold">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pegawai Baru
        </a>
    </div>
</div>

<div class="card card-ma mb-4">
    <div class="card-body py-3">
        <form action="<?= base_url('admin/pegawai') ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" placeholder="Cari berdasarkan NIP, Nama, Jabatan, atau Role..." value="<?= esc($keyword) ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="semua" <?= ($status ?? 'semua') === 'semua' ? 'selected' : '' ?>>Semua Status Akun</option>
                    <option value="aktif" <?= ($status ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($status ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif (Pensiun/Mutasi)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <?php if ($keyword !== '' || ($status ?? 'semua') !== 'semua'): ?>
                    <a href="<?= base_url('admin/pegawai') ?>" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-ma">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary small text-uppercase">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama &amp; NIP</th>
                        <th>Jabatan / Unit Kerja</th>
                        <th>Role &amp; Status</th>
                        <th class="text-center">Sisa Cuti (N-2 / N-1 / N)</th>
                        <th class="text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pegawaiList)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pegawai yang ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($pegawaiList as $p): ?>
                            <?php $isAktif = !array_key_exists('is_active', $p) || (int) $p['is_active'] === 1; ?>
                            <tr class="<?= $isAktif ? '' : 'table-secondary opacity-75' ?>">
                                <td class="ps-3 fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($p['nama']) ?></div>
                                    <div class="small text-muted">NIP. <?= esc($p['nip']) ?></div>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= esc($p['jabatan']) ?></div>
                                    <div class="small text-muted"><?= esc($p['unit_kerja']) ?></div>
                                </td>
                                <td>
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($p['role'] === 'Atasan Langsung') $badge = 'bg-primary';
                                        elseif ($p['role'] === 'Admin') $badge = 'bg-danger';
                                        elseif ($p['role'] === 'Pejabat Berwenang') $badge = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= esc($p['role']) ?></span>
                                    <?php if (!$isAktif): ?>
                                        <span class="badge bg-dark">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <?= (int)$p['sisa_cuti_n_2'] ?> / <?= (int)$p['sisa_cuti_n_1'] ?> / <?= (int)$p['sisa_cuti_n'] ?> Hari
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= base_url('admin/pegawai/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>
                                        <?php if ((int) $p['id'] !== (int) ($activeId ?? 0)): ?>
                                            <form action="<?= base_url('admin/pegawai/toggle-status/' . $p['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('<?= $isAktif ? 'Nonaktifkan' : 'Aktifkan kembali' ?> akun <?= esc($p['nama'], 'js') ?>?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm <?= $isAktif ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="<?= $isAktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>">
                                                    <i class="bi <?= $isAktif ? 'bi-person-slash' : 'bi-person-check' ?>"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 px-3">
            <div class="small text-muted">
                Halaman <?= $pager->getCurrentPage() ?> dari <?= $pager->getPageCount() ?> (Total <?= $pager->getTotal() ?> pegawai)
            </div>
            <div><?= $pager->links() ?></div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
