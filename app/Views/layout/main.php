<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pelayanan & Administrasi Cuti | Pengadilan Tinggi Pontianak') ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ma-primary: #155724;
            --ma-secondary: #0c3915;
            --ma-accent: #c89e47;
            --ma-light: #f4f7f5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0f3f1;
            color: #2b3530;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-ma {
            background: linear-gradient(135deg, #0e3b18 0%, #175e27 100%);
            border-bottom: 3px solid var(--ma-accent);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand-title {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.15rem;
            color: #ffffff !important;
        }

        .navbar-brand-sub {
            font-size: 0.72rem;
            color: #e2e8e4;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .card-ma {
            border: 1px solid #d8e2dc;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background: #ffffff;
        }

        .card-header-ma {
            background-color: #ffffff;
            border-bottom: 2px solid #e5ebe7;
            padding: 1rem 1.25rem;
        }

        /* Styling Formulir SE Sekma 13/2019 */
        .form-lampiran {
            background: #ffffff;
            border: 2px solid #333333;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
        }

        .form-romawi-title {
            background-color: #e9ecef;
            font-weight: bold;
            font-size: 0.95rem;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 6px 12px;
            text-transform: uppercase;
        }

        .table-form-bordered {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .table-form-bordered th, 
        .table-form-bordered td {
            border: 1px solid #333;
            padding: 7px 10px;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .table-form-bordered th {
            background-color: #f8f9fa;
            text-align: center;
            font-weight: 600;
        }

        .badge-role {
            font-size: 0.75rem;
            padding: 5px 10px;
            font-weight: 600;
            border-radius: 20px;
        }

        footer {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid #dde3df;
            padding: 15px 0;
            font-size: 0.85rem;
            color: #607268;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .navbar,
            footer,
            .alert,
            .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
            main > .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .form-lampiran {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 12mm 15mm !important;
            }
        }
    </style>
</head>
<body>

    <!-- Header & Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ma py-2">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('pengajuan-cuti') ?>">
                <i class="bi bi-shield-shaded fs-2 me-2 text-warning"></i>
                <div>
                    <div class="navbar-brand-title">Pelayanan & Administrasi Cuti</div>
                    <div class="navbar-brand-sub">Pengadilan Tinggi Pontianak</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-prev bi bi-list text-white fs-3"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link <?= (current_url() == base_url('pengajuan-cuti') || current_url() == base_url()) ? 'active fw-bold' : '' ?>" href="<?= base_url('pengajuan-cuti') ?>">
                            <i class="bi bi-card-checklist me-1"></i> Daftar Pengajuan
                        </a>
                    </li>
                    <?php if (in_array(session()->get('active_role'), ['Admin', 'Atasan Langsung', 'Pejabat Berwenang'], true)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (str_contains(current_url(), 'laporan-cuti')) ? 'active fw-bold' : '' ?>" href="<?= base_url('laporan-cuti') ?>">
                            <i class="bi bi-calendar3-range me-1"></i> Laporan &amp; Kalender
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (in_array(session()->get('active_role'), ['Admin', 'Atasan Langsung'], true)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (str_contains(current_url(), 'pengaturan-cuti')) ? 'active fw-bold' : '' ?>" href="<?= base_url('pengaturan-cuti') ?>">
                            <i class="bi bi-sliders me-1"></i> Aturan Cuti
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (session()->get('active_role') === 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (str_contains(current_url(), 'admin/pegawai')) ? 'active fw-bold' : '' ?>" href="<?= base_url('admin/pegawai') ?>">
                            <i class="bi bi-people-fill me-1"></i> Kelola Pegawai
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- Bagian Pengguna & Otentikasi -->
                <?php if (session()->get('logged_in')): ?>
                    <div class="d-flex align-items-center gap-2">
                        <!-- User Profile & Action Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-2 py-1 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-5 text-warning"></i>
                                <div class="text-start d-none d-sm-block" style="line-height: 1.2;">
                                    <div class="small fw-bold"><?= esc(session()->get('active_nama')) ?></div>
                                    <span class="badge bg-warning text-dark" style="font-size: 0.68rem;">
                                        <?= esc(session()->get('active_role')) ?>
                                    </span>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg py-2" style="min-width: 280px;">
                                <li class="px-3 py-2 border-bottom bg-light">
                                    <div class="fw-bold text-dark"><?= esc(session()->get('active_nama')) ?></div>
                                    <div class="small text-muted">NIP. <?= esc(session()->get('active_nip')) ?></div>
                                    <div class="small text-secondary mt-1"><i class="bi bi-briefcase me-1"></i><?= esc(session()->get('active_jabatan') ?? session()->get('active_role')) ?></div>
                                    <span class="badge bg-success mt-1">Role: <?= esc(session()->get('active_role')) ?></span>
                                </li>

                                <li>
                                    <a class="dropdown-item py-2" href="<?= base_url('profil') ?>">
                                        <i class="bi bi-person-gear me-2 text-success"></i> Edit Profil &amp; Ubah Password
                                    </a>
                                </li>

                                <?php if (in_array(session()->get('active_role'), ['Admin', 'Atasan Langsung', 'Pejabat Berwenang'], true)): ?>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= base_url('laporan-cuti') ?>">
                                        <i class="bi bi-calendar3-range me-2 text-info"></i> Laporan &amp; Kalender Cuti
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php if (in_array(session()->get('active_role'), ['Admin', 'Atasan Langsung'], true)): ?>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= base_url('pengaturan-cuti') ?>">
                                        <i class="bi bi-sliders me-2 text-warning"></i> Aturan Cuti
                                    </a>
                                </li>
                                <?php endif; ?>
                    <?php if (session()->get('active_role') === 'Admin'): ?>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= base_url('admin/pegawai') ?>">
                                        <i class="bi bi-people-fill me-2 text-primary"></i> Kelola Pegawai
                                    </a>
                                </li>
                                <?php endif; ?>

                                <li><hr class="dropdown-divider my-1"></li>

                                <!-- Tombol Keluar (Logout via POST + CSRF) -->
                                <li>
                                    <form action="<?= base_url('logout') ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger fw-bold py-2">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar dari Sistem (Logout)
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-outline-light">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="<?= base_url('register') ?>" class="btn btn-sm btn-warning fw-bold text-dark">
                            <i class="bi bi-person-plus-fill me-1"></i> Registrasi
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="py-4 flex-grow-1">
        <div class="container-fluid px-lg-4">
            
            <!-- Alert Notifikasi -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5 align-middle"></i>
                    <strong>Berhasil!</strong> <?= esc((string) session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5 align-middle"></i>
                    <strong>Perhatian!</strong> <?= esc((string) session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2 fs-5 align-middle"></i>
                    <strong>Terjadi Kesalahan Input:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Render Konten Halaman -->
            <?= $this->renderSection('content') ?>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container-fluid px-lg-4 text-center">
            <div class="fw-semibold">Pelayanan & Administrasi Cuti &bull; Pengadilan Tinggi Pontianak</div>
            <div>Berpedoman pada Surat Edaran Sekretaris Mahkamah Agung Nomor 13 Tahun 2019 & Peraturan BKN Nomor 24 Tahun 2017</div>
            <div class="text-muted small mt-1">&copy; <?= date('Y') ?> Pengadilan Tinggi Pontianak. Framework CodeIgniter 4.</div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Render Extra Scripts -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>
