<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Masuk Sistem | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak') ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ma-primary: #155724;
            --ma-secondary: #0c3915;
            --ma-accent: #c89e47;
            --ma-accent-hover: #b38a39;
            --ma-dark: #07230d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #07230d 0%, #0e3b18 50%, #175e27 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2b3530;
            padding: 2rem 1rem;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 520px;
        }

        .login-header {
            background: linear-gradient(135deg, #0c3915 0%, #155724 100%);
            color: #ffffff;
            padding: 2.2rem 2rem 1.8rem;
            text-align: center;
            border-bottom: 4px solid var(--ma-accent);
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background-color: #ffd700;
        }

        .brand-icon-wrapper {
            width: 70px;
            height: 70px;
            margin: 0 auto 12px;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid var(--ma-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .login-title {
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 1.35rem;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 0.8rem;
            color: #d1e7dd;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .login-body {
            padding: 2.2rem 2rem;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: var(--ma-primary);
        }

        .form-control:focus {
            border-color: var(--ma-primary);
            box-shadow: 0 0 0 0.25rem rgba(21, 87, 36, 0.2);
        }

        .btn-login {
            background: linear-gradient(135deg, #155724 0%, #0e3b18 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 0.85rem;
            border-radius: 10px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(21, 87, 36, 0.35);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0e3b18 0%, #07230d 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(14, 59, 24, 0.45);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <div class="brand-icon-wrapper">
                <i class="bi bi-shield-shaded text-warning fs-1"></i>
            </div>
            <div class="login-title">Pelayanan & Administrasi Cuti</div>
            <div class="login-subtitle">Pengadilan Tinggi Pontianak</div>
        </div>

        <!-- Body -->
        <div class="login-body">
            
            <!-- Alert Notifikasi -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2 align-middle"></i>
                    <?= esc((string) session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 align-middle"></i>
                    <?= esc((string) session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2 align-middle"></i>
                    <strong>Periksa data Anda:</strong>
                    <ul class="mb-0 mt-1 small">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <p class="text-muted small text-center mb-4">
                Silakan masuk dengan <strong>NIP</strong> dan <strong>Kata Sandi</strong> Anda untuk mengakses formulir dan riwayat cuti.
            </p>

            <form action="<?= base_url('login') ?>" method="POST" id="formLogin">
                <?= csrf_field() ?>

                <!-- NIP Input -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">
                        <i class="bi bi-person-badge me-1 text-success"></i> NIP (Nomor Induk Pegawai)
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" name="nip" id="inputNip" class="form-control border-start-0 ps-0" placeholder="Contoh: 199208152018011002" value="<?= esc((string) old('nip')) ?>" required autocomplete="username" autofocus>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-bold text-secondary mb-0">
                            <i class="bi bi-lock me-1 text-success"></i> Kata Sandi
                        </label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" id="inputPassword" class="form-control border-start-0 border-end-0 ps-0" placeholder="Masukkan kata sandi..." required autocomplete="current-password">
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePasswordBtn" title="Lihat Kata Sandi">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-login w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Sistem
                </button>

                <!-- Link to Register -->
                <div class="text-center pt-2 border-top">
                    <span class="text-muted small">Belum terdaftar sebagai pegawai?</span>
                    <a href="<?= base_url('register') ?>" class="small fw-bold text-success text-decoration-none ms-1">
                        Daftar Akun Baru <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </form>

        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passInput = document.getElementById('inputPassword');
            const passIcon  = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passInput.type === 'password';
                    passInput.type = isPassword ? 'text' : 'password';
                    passIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }
        });
    </script>
</body>
</html>
