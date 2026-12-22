<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
    $isVerifikatorUser = !empty($isVerifikatorAktif);
?>

<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">
            <i class="bi bi-folder2-open text-success me-2"></i> Daftar Pengajuan Cuti Pegawai
        </h3>
        <p class="text-muted mb-0">
            Sistem Informasi Pengajuan Cuti Online sesuai Lampiran II SE Sekma No. 13 Tahun 2019
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
        <?php if (!empty($canManagePengaturan)): ?>
            <a href="<?= base_url('pengaturan-cuti') ?>" class="btn btn-outline-secondary px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-sliders me-1"></i> Aturan Cuti
            </a>
        <?php endif; ?>
        <a href="<?= base_url('pengajuan-cuti/create') ?>" class="btn btn-success px-3 py-2 shadow-sm fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Buat Pengajuan Cuti
        </a>
    </div>
</div>

<!-- Banner Akun & Peran Aktif -->
<div class="card card-ma bg-white mb-4 border-start border-4 border-success shadow-sm">
    <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="text-muted small text-uppercase fw-bold">Pengguna &amp; Peran Aktif Saat Ini:</span>
            <div class="d-flex align-items-center gap-2 mt-1">
                <span class="fs-5 fw-bold text-dark"><?= esc(session()->get('active_nama')) ?></span>
                <?php
                    $roleBadgeClass = 'bg-secondary';
                    if ($activeRole === 'Atasan Langsung') $roleBadgeClass = 'bg-primary';
                    elseif ($activeRole === 'Admin') $roleBadgeClass = 'bg-danger';
                    elseif ($activeRole === 'Pejabat Berwenang') $roleBadgeClass = 'bg-success';
                ?>
                <span class="badge <?= $roleBadgeClass ?> px-3 py-1"><?= esc($activeRole) ?></span>
                <span class="text-muted small">(NIP. <?= esc(session()->get('active_nip')) ?>)</span>
            </div>
            <div class="small text-secondary mt-1">
                <?php if ($activeRole === 'Admin'): ?>
                    <i class="bi bi-info-circle me-1"></i> <em>Peran: Administrator (mengelola data pegawai, melihat seluruh pengajuan, serta mengedit pengajuan &amp; nomor surat).</em>
                <?php elseif ($activeRole === 'Atasan Langsung'): ?>
                    <i class="bi bi-info-circle me-1"></i> <em>Peran: Atasan Langsung / Kasubbag (dapat mengajukan cuti serta memverifikasi persetujuan pengajuan cuti staf maupun pengajuan sendiri hingga selesai).</em>
                <?php else: ?>
                    <i class="bi bi-info-circle me-1"></i> <em>Peran: Pemohon cuti (dapat membuat/mengedit permohonan cuti dan mencetak formulir).</em>
                <?php endif; ?>
            </div>
        </div>
        <div>
            <a href="<?= base_url('profil') ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-person-gear me-1"></i> Edit Profil &amp; Password
            </a>
        </div>
    </div>
</div>

<!-- Nav Tab Filter -->
<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    <li class="nav-item">
        <a class="nav-link <?= ($currentFilter === 'semua') ? 'active bg-success' : 'text-dark' ?>" href="<?= base_url('pengajuan-cuti?tab=semua') ?>">
            <i class="bi bi-collection me-1"></i> Semua Pengajuan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($currentFilter === 'pengajuan_saya') ? 'active bg-primary' : 'text-dark' ?>" href="<?= base_url('pengajuan-cuti?tab=pengajuan_saya') ?>">
            <i class="bi bi-person-workspace me-1"></i> Pengajuan Saya
            <span class="badge bg-light text-dark ms-1"><?= $myRequestsCount ?></span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($currentFilter === 'menunggu_atasan') ? 'active bg-warning text-dark fw-bold' : 'text-dark' ?>" href="<?= base_url('pengajuan-cuti?tab=menunggu_atasan') ?>">
            <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi Kasubbag
            <?php if ($pendingAtasanCount > 0): ?>
                <span class="badge bg-danger ms-1"><?= $pendingAtasanCount ?></span>
            <?php endif; ?>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($currentFilter === 'selesai') ? 'active bg-secondary' : 'text-dark' ?>" href="<?= base_url('pengajuan-cuti?tab=selesai') ?>">
            <i class="bi bi-check2-all me-1"></i> Selesai
            <span class="badge bg-light text-dark ms-1"><?= $completedCount ?></span>
        </a>
    </li>
</ul>

<!-- Filter Pencarian, Jenis Cuti & Bulan -->
<div class="card card-ma mb-3">
    <div class="card-body py-2 px-3">
        <form action="<?= base_url('pengajuan-cuti') ?>" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="<?= esc($currentFilter) ?>">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama, NIP, kode registrasi, nomor surat..." value="<?= esc($filters['q'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="jenis_cuti" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis Cuti --</option>
                    <?php foreach (($jenisCutiList ?? []) as $jc): ?>
                        <option value="<?= esc($jc) ?>" <?= ($filters['jenis_cuti'] ?? '') === $jc ? 'selected' : '' ?>><?= esc($jc) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="month" name="bulan" class="form-control form-control-sm" value="<?= esc($filters['bulan'] ?? '') ?>" title="Filter Bulan Cuti">
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <?php if (!empty($filters['q']) || !empty($filters['jenis_cuti']) || !empty($filters['bulan'])): ?>
                    <a href="<?= base_url('pengajuan-cuti?tab=' . urlencode($currentFilter)) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengajuan -->
<div class="card card-ma">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary small text-uppercase">
                    <tr>
                        <th class="ps-3" style="width: 5%;">No</th>
                        <th style="width: 24%;">Pegawai Pemohon</th>
                        <th style="width: 18%;">Jenis Cuti / Nomor Surat</th>
                        <th style="width: 15%;">Durasi / Tanggal</th>
                        <th style="width: 18%;">Verifikasi Atasan Langsung (Kasubbag)</th>
                        <th style="width: 10%;">Status Akhir</th>
                        <th class="text-center pe-3" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengajuan)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                Belum ada berkas permohonan cuti pada kategori ini.<br>
                                <a href="<?= base_url('pengajuan-cuti/create') ?>" class="btn btn-sm btn-success mt-2">
                                    <i class="bi bi-plus-lg me-1"></i> Buat Pengajuan Cuti Sekarang
                                </a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($pengajuan as $row): ?>
                            <?php
                                $isMyRequest  = ((int) $row['id_pegawai'] === (int) $activeId);
                                $canEditRow   = ($activeRole === 'Admin') || ($isMyRequest && in_array($row['status_atasan_langsung'], ['Menunggu', 'Perubahan'], true));
                                $canDeleteRow = ($activeRole === 'Admin') || ($isMyRequest && in_array($row['status_atasan_langsung'], ['Menunggu', 'Perubahan', 'Tidak Disetujui'], true));
                                $potongHari   = (int) ($row['potong_total'] ?? 0);
                            ?>
                            <tr class="<?= $isMyRequest ? 'table-warning-subtle' : '' ?>">
                                <td class="ps-3 fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="fw-bold text-dark"><?= esc($row['nama_pegawai']) ?></span>
                                        <?php if ($isMyRequest): ?>
                                            <span class="badge bg-info text-dark font-monospace" style="font-size: 0.65rem;">Permohonan Saya</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">NIP. <?= esc($row['nip_pegawai']) ?></div>
                                    <div class="small text-secondary"><?= esc($row['jabatan_pegawai']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= esc($row['jenis_cuti']) ?>
                                    </span>
                                    <?php if ($row['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara'): ?>
                                        <span class="badge bg-dark" style="font-size: 0.65rem;">Riwayat Khusus CLTN</span>
                                    <?php endif; ?>
                                    <?php if (!empty($row['lampiran_surat_dokter'])): ?>
                                        <a href="<?= base_url('pengajuan-cuti/lampiran/' . $row['id']) ?>" target="_blank" class="badge bg-danger-subtle text-danger border border-danger text-decoration-none" style="font-size: 0.65rem;" title="Lihat Surat Keterangan Dokter">
                                            <i class="bi bi-paperclip"></i> Surat Dokter
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($row['kode_registrasi'])): ?>
                                        <div class="small text-secondary font-monospace mt-1"><?= esc($row['kode_registrasi']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($row['nomor_surat'])): ?>
                                        <div class="small text-primary fw-semibold mt-1">No: <?= esc($row['nomor_surat']) ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted mt-1 fst-italic text-truncate" style="max-width: 190px;" title="<?= esc($row['alasan_cuti']) ?>">
                                        "<?= esc($row['alasan_cuti']) ?>"
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-success"><?= $row['lama_cuti'] ?> <?= $row['satuan_lama_cuti'] ?></div>
                                    <div class="small text-muted">
                                        <?= date('d/m/Y', strtotime($row['tanggal_mulai'])) ?> s/d <?= date('d/m/Y', strtotime($row['tanggal_selesai'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status_atasan_langsung'] === 'Menunggu'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi</span>
                                    <?php elseif ($row['status_atasan_langsung'] === 'Disetujui'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i> Disetujui</span>
                                    <?php elseif ($row['status_atasan_langsung'] === 'Perubahan'): ?>
                                        <span class="badge bg-info text-dark"><i class="bi bi-pencil me-1"></i> Perubahan</span>
                                    <?php elseif ($row['status_atasan_langsung'] === 'Ditangguhkan'): ?>
                                        <span class="badge bg-secondary"><i class="bi bi-pause me-1"></i> Ditangguhkan</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i> Tidak Disetujui</span>
                                    <?php endif; ?>

                                    <?php if (!empty($row['catatan_atasan_langsung'])): ?>
                                        <div class="small text-muted mt-1 fst-italic">"<?= esc($row['catatan_atasan_langsung']) ?>"</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $badgeClass = 'bg-secondary';
                                        if ($row['status_akhir'] === 'Disetujui') $badgeClass = 'bg-success';
                                        elseif (in_array($row['status_akhir'], ['Tidak Disetujui', 'Ditolak Atasan'])) $badgeClass = 'bg-danger';
                                        elseif ($row['status_akhir'] === 'Perubahan') $badgeClass = 'bg-info text-dark';
                                        elseif ($row['status_akhir'] === 'Diajukan') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?> fw-semibold">
                                        <?= esc($row['status_akhir']) ?>
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <!-- Tombol Detail / Preview Formulir -->
                                        <a href="<?= base_url('pengajuan-cuti/show/' . $row['id']) ?>" class="btn btn-outline-secondary" title="Lihat Formulir Lengkap">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- Tombol Edit Pengajuan Cuti -->
                                        <?php if ($canEditRow): ?>
                                            <a href="<?= base_url('pengajuan-cuti/edit/' . $row['id']) ?>" class="btn btn-outline-primary" title="Edit Pengajuan Cuti">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Tombol Verifikasi Atasan Langsung / Verifikator Aktif -->
                                        <?php if ($isVerifikatorUser && (int) $row['id_atasan_langsung'] === (int) $activeId && $row['status_atasan_langsung'] === 'Menunggu'): ?>
                                            <a href="<?= base_url('pengajuan-cuti/pertimbangan/' . $row['id']) ?>" class="btn btn-primary" title="Verifikasi Pengajuan">
                                                <i class="bi bi-check2-square me-1"></i> Verifikasi
                                            </a>
                                        <?php endif; ?>

                                        <!-- Tombol Cetak Dokumen Lampiran II -->
                                        <a href="<?= base_url('pengajuan-cuti/cetak/' . $row['id']) ?>" target="_blank" class="btn btn-outline-dark" title="Cetak Formulir Lampiran II">
                                            <i class="bi bi-printer"></i>
                                        </a>

                                        <!-- Tombol Hapus Pengajuan Cuti -->
                                        <?php if ($canDeleteRow): ?>
                                            <button type="button"
                                                class="btn btn-outline-danger btn-hapus-cuti"
                                                title="Hapus Pengajuan Cuti"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusCuti"
                                                data-id="<?= (int) $row['id'] ?>"
                                                data-nama="<?= esc($row['nama_pegawai']) ?>"
                                                data-jenis="<?= esc($row['jenis_cuti']) ?>"
                                                data-durasi="<?= esc($row['lama_cuti'] . ' ' . $row['satuan_lama_cuti']) ?>"
                                                data-potong="<?= $potongHari ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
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
                Halaman <?= $pager->getCurrentPage() ?> dari <?= $pager->getPageCount() ?> (Total <?= $pager->getTotal() ?> pengajuan)
            </div>
            <div><?= $pager->links() ?></div>
        </div>
    <?php endif; ?>
</div>

<?= view('pengajuan_cuti/_delete_modal') ?>

<?= $this->endSection() ?>
