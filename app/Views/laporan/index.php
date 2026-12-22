<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $exportQuery = http_build_query([
        'tahun'      => $tahun,
        'bulan'      => $bulan ?? '',
        'jenis_cuti' => $jenis,
        'status'     => $status,
    ]);
    $today = date('Y-m-d');
?>

<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">
            <i class="bi bi-calendar3-range text-success me-2"></i> Laporan, Kalender Cuti &amp; Audit
        </h3>
        <p class="text-muted mb-0">Rekapitulasi pengajuan cuti pegawai, pantauan jadwal cuti aktif, dan export Excel (CSV)</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
        <a href="<?= base_url('laporan-cuti/export?' . $exportQuery) ?>" class="btn btn-success fw-semibold shadow-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
        </a>
        <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Daftar Pengajuan
        </a>
    </div>
</div>

<!-- Filter Periode -->
<div class="card card-ma mb-4">
    <div class="card-body py-3">
        <form action="<?= base_url('laporan-cuti') ?>" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary mb-1">Tahun</label>
                <input type="number" name="tahun" class="form-control form-control-sm" min="2020" max="<?= (int) date('Y') + 2 ?>" value="<?= (int) $tahun ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">-- Seluruh Tahun --</option>
                    <?php foreach ($namaBulan as $num => $label): ?>
                        <option value="<?= $num ?>" <?= ((int) $bulan === $num) ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1">Jenis Cuti</label>
                <select name="jenis_cuti" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis --</option>
                    <?php foreach ($jenisCutiList as $jc): ?>
                        <option value="<?= esc($jc) ?>" <?= $jenis === $jc ? 'selected' : '' ?>><?= esc($jc) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-secondary mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <?php foreach (['Diajukan', 'Disetujui', 'Perubahan', 'Ditangguhkan', 'Tidak Disetujui'] as $st): ?>
                        <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold">
                    <i class="bi bi-funnel me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Kartu Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-ma border-start border-4 border-primary">
            <div class="card-body py-3">
                <div class="small text-muted text-uppercase fw-bold">Total Pengajuan</div>
                <div class="fs-3 fw-bold text-dark"><?= (int) $summary['total'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-ma border-start border-4 border-success">
            <div class="card-body py-3">
                <div class="small text-muted text-uppercase fw-bold">Disetujui</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $summary['disetujui'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-ma border-start border-4 border-info">
            <div class="card-body py-3">
                <div class="small text-muted text-uppercase fw-bold">Sedang Cuti Hari Ini</div>
                <div class="fs-3 fw-bold text-info"><?= (int) $summary['sedang_cuti'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-ma border-start border-4 border-warning">
            <div class="card-body py-3">
                <div class="small text-muted text-uppercase fw-bold">Menunggu Verifikasi</div>
                <div class="fs-3 fw-bold text-warning"><?= (int) $summary['menunggu'] ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Jadwal / Kalender Cuti Periode Terpilih -->
<div class="card card-ma mb-4">
    <div class="card-header-ma d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-calendar-week text-success me-2"></i>
            Jadwal &amp; Rekap Cuti <?= $bulan ? esc($namaBulan[$bulan] . ' ' . $tahun) : esc('Tahun ' . $tahun) ?>
        </h5>
        <span class="badge bg-light text-dark border"><?= count($rows) ?> berkas</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-secondary text-uppercase">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Jadwal Cuti</th>
                        <th>Pegawai &amp; Jabatan</th>
                        <th>Jenis Cuti &amp; Nomor Surat</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="text-center pe-3">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada jadwal pengajuan cuti pada periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($rows as $r): ?>
                            <?php $isToday = ($r['status_akhir'] === 'Disetujui' && $r['tanggal_mulai'] <= $today && $r['tanggal_selesai'] >= $today); ?>
                            <tr class="<?= $isToday ? 'table-info' : '' ?>">
                                <td class="ps-3 fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-semibold"><?= date('d/m/Y', strtotime($r['tanggal_mulai'])) ?> s/d <?= date('d/m/Y', strtotime($r['tanggal_selesai'])) ?></div>
                                    <?php if ($isToday): ?>
                                        <span class="badge bg-info text-dark">Sedang Cuti Hari Ini</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($r['nama_pegawai']) ?></div>
                                    <div class="text-muted">NIP. <?= esc($r['nip_pegawai']) ?> &bull; <?= esc($r['jabatan_pegawai']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= esc($r['jenis_cuti']) ?></span>
                                    <?php if (!empty($r['nomor_surat'])): ?>
                                        <div class="text-primary mt-1">No: <?= esc($r['nomor_surat']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold text-success"><?= esc($r['lama_cuti'] . ' ' . $r['satuan_lama_cuti']) ?></td>
                                <td>
                                    <?php
                                        $bc = 'bg-secondary';
                                        if ($r['status_akhir'] === 'Disetujui') $bc = 'bg-success';
                                        elseif ($r['status_akhir'] === 'Diajukan') $bc = 'bg-warning text-dark';
                                        elseif ($r['status_akhir'] === 'Tidak Disetujui') $bc = 'bg-danger';
                                        elseif ($r['status_akhir'] === 'Perubahan') $bc = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?= $bc ?>"><?= esc($r['status_akhir']) ?></span>
                                </td>
                                <td class="text-center pe-3">
                                    <a href="<?= base_url('pengajuan-cuti/show/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Audit Log Aktivitas (Khusus Admin) -->
<?php if ($activeRole === 'Admin'): ?>
<div class="card card-ma mb-4">
    <div class="card-header-ma d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-shield-check text-primary me-2"></i> Jejak Audit Aktivitas Sistem (100 Terbaru)
        </h5>
        <span class="badge bg-primary-subtle text-primary border border-primary">Khusus Admin</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 420px;">
            <table class="table table-sm table-hover align-middle mb-0 small">
                <thead class="table-light text-secondary text-uppercase sticky-top">
                    <tr>
                        <th class="ps-3">Waktu</th>
                        <th>Aktor</th>
                        <th>Aksi</th>
                        <th>Ringkasan</th>
                        <th class="pe-3">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($auditLogs)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan aktivitas sistem.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($auditLogs as $log): ?>
                            <tr>
                                <td class="ps-3 text-nowrap text-muted"><?= esc($log['created_at']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($log['nama_aktor'] ?? 'Sistem') ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= esc($log['nip_aktor'] ?? '-') ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border font-monospace"><?= esc($log['aksi']) ?></span></td>
                                <td><?= esc($log['ringkasan']) ?></td>
                                <td class="pe-3 text-muted font-monospace"><?= esc($log['ip_address'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
