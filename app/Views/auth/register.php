<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pendaftaran Akun Pegawai | Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak') ?></title>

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
            --ma-dark: #07230d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #07230d 0%, #0e3b18 50%, #175e27 100%);
            min-height: 100vh;
            color: #2b3530;
            padding: 2.5rem 1rem;
        }

        .register-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 820px;
            margin: 0 auto;
        }

        .register-header {
            background: linear-gradient(135deg, #0c3915 0%, #155724 100%);
            color: #ffffff;
            padding: 2rem 2rem 1.6rem;
            text-align: center;
            border-bottom: 4px solid var(--ma-accent);
        }

        .brand-icon-wrapper {
            width: 65px;
            height: 65px;
            margin: 0 auto 10px;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid var(--ma-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-title {
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 1.35rem;
            margin-bottom: 3px;
        }

        .register-subtitle {
            font-size: 0.8rem;
            color: #d1e7dd;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .register-body {
            padding: 2.2rem 2.5rem;
        }

        .section-header {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--ma-primary);
            border-bottom: 2px solid #e2ebe5;
            padding-bottom: 6px;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--ma-primary);
            box-shadow: 0 0 0 0.25rem rgba(21, 87, 36, 0.2);
        }

        .btn-register {
            background: linear-gradient(135deg, #155724 0%, #0e3b18 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 0.85rem 2rem;
            border-radius: 10px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(21, 87, 36, 0.35);
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #0e3b18 0%, #07230d 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(14, 59, 24, 0.45);
            color: #ffffff;
        }

        .role-option-card {
            border: 2px solid #dde5e1;
            border-radius: 10px;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            height: 100%;
        }

        .role-option-card:hover {
            border-color: var(--ma-primary);
            background-color: #f7faf8;
        }

        .form-check-input:checked ~ .role-option-content {
            color: var(--ma-primary);
        }

        .has-role-checked {
            border-color: var(--ma-primary) !important;
            background-color: #f0f7f3 !important;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <!-- Header -->
        <div class="register-header">
            <div class="brand-icon-wrapper">
                <i class="bi bi-person-plus-fill text-warning fs-2"></i>
            </div>
            <div class="register-title">PENDAFTARAN AKUN PEGAWAI</div>
            <div class="register-subtitle">Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak</div>
        </div>

        <!-- Body -->
        <div class="register-body">

            <!-- Alerts -->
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
                    <strong>Mohon perbaiki data input berikut:</strong>
                    <ul class="mb-0 mt-1 small">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="POST" id="formRegister">
                <?= csrf_field() ?>

                <!-- 1. PILIH PERAN / ROLE SISTEM -->
                <div class="section-header">
                    <i class="bi bi-diagram-3-fill"></i> 1. Peran (Role) Pengguna
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="role-option-card d-block" for="rolePegawai" id="cardRolePegawai">
                            <div class="d-flex align-items-center mb-1">
                                <input class="form-check-input me-2" type="radio" name="role" id="rolePegawai" value="Pegawai" checked required>
                                <strong class="text-dark">Pegawai (Staf)</strong>
                            </div>
                            <div class="small text-muted" style="font-size: 0.78rem; line-height: 1.35;">
                                Pemohon cuti. Mengisi &amp; mengedit formulir cuti, memantau verifikasi Atasan Langsung, dan mencetak dokumen cuti.
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 2. DATA IDENTITAS KEPEGAWAIAN -->
                <div class="section-header">
                    <i class="bi bi-person-lines-fill"></i> 2. Identitas Kepegawaian (Format SE Sekma 13/2019)
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            NIP (Nomor Induk Pegawai) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-credit-card-2-front"></i></span>
                            <input type="text" name="nip" class="form-control" placeholder="Contoh: 199505122020121005" value="<?= esc((string) old('nip')) ?>" required autocomplete="username">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Nama Lengkap (beserta Gelar) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Ahmad Fauzi, S.H., M.H." value="<?= esc((string) old('nama')) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Jabatan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Pranata Komputer Ahli Pertama / Kasubbag Kepegawaian" value="<?= esc((string) old('jabatan')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Golongan / Ruang <span class="text-danger">*</span>
                        </label>
                        <select name="golongan_ruang" class="form-select" required>
                            <option value="">-- Pilih Golongan / Ruang --</option>
                            <optgroup label="Golongan IV (Pembina)">
                                <option value="Pembina Utama (IV/e)" <?= old('golongan_ruang') === 'Pembina Utama (IV/e)' ? 'selected' : '' ?>>Pembina Utama (IV/e)</option>
                                <option value="Pembina Utama Madya (IV/d)" <?= old('golongan_ruang') === 'Pembina Utama Madya (IV/d)' ? 'selected' : '' ?>>Pembina Utama Madya (IV/d)</option>
                                <option value="Pembina Utama Muda (IV/c)" <?= old('golongan_ruang') === 'Pembina Utama Muda (IV/c)' ? 'selected' : '' ?>>Pembina Utama Muda (IV/c)</option>
                                <option value="Pembina Tk. I (IV/b)" <?= old('golongan_ruang') === 'Pembina Tk. I (IV/b)' ? 'selected' : '' ?>>Pembina Tk. I (IV/b)</option>
                                <option value="Pembina (IV/a)" <?= old('golongan_ruang') === 'Pembina (IV/a)' ? 'selected' : '' ?>>Pembina (IV/a)</option>
                            </optgroup>
                            <optgroup label="Golongan III (Penata)">
                                <option value="Penata Tk. I (III/d)" <?= old('golongan_ruang') === 'Penata Tk. I (III/d)' ? 'selected' : '' ?>>Penata Tk. I (III/d)</option>
                                <option value="Penata (III/c)" <?= old('golongan_ruang') === 'Penata (III/c)' ? 'selected' : '' ?>>Penata (III/c)</option>
                                <option value="Penata Muda Tk. I (III/b)" <?= old('golongan_ruang', 'Penata Muda Tk. I (III/b)') === 'Penata Muda Tk. I (III/b)' ? 'selected' : '' ?>>Penata Muda Tk. I (III/b)</option>
                                <option value="Penata Muda (III/a)" <?= old('golongan_ruang') === 'Penata Muda (III/a)' ? 'selected' : '' ?>>Penata Muda (III/a)</option>
                            </optgroup>
                            <optgroup label="Golongan II (Pengatur)">
                                <option value="Pengatur Tk. I (II/d)" <?= old('golongan_ruang') === 'Pengatur Tk. I (II/d)' ? 'selected' : '' ?>>Pengatur Tk. I (II/d)</option>
                                <option value="Pengatur (II/c)" <?= old('golongan_ruang') === 'Pengatur (II/c)' ? 'selected' : '' ?>>Pengatur (II/c)</option>
                                <option value="Pengatur Muda Tk. I (II/b)" <?= old('golongan_ruang') === 'Pengatur Muda Tk. I (II/b)' ? 'selected' : '' ?>>Pengatur Muda Tk. I (II/b)</option>
                                <option value="Pengatur Muda (II/a)" <?= old('golongan_ruang') === 'Pengatur Muda (II/a)' ? 'selected' : '' ?>>Pengatur Muda (II/a)</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">
                            Unit Kerja <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sub Bagian Kepegawaian, Organisasi, dan Tata Laksana" value="<?= esc((string) old('unit_kerja', 'Sub Bagian Kepegawaian, Organisasi, dan Tata Laksana')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">
                            Tanggal Mulai Kerja (TMT)
                        </label>
                        <input type="date" name="tanggal_mulai_kerja" class="form-control" value="<?= esc((string) old('tanggal_mulai_kerja')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">
                            Masa Kerja <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="masa_kerja" class="form-control" placeholder="Contoh: 5 Tahun 6 Bulan" value="<?= esc((string) old('masa_kerja')) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Nomor Telepon / WhatsApp <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="nomor_telepon" class="form-control" placeholder="Contoh: 081234567890" value="<?= esc((string) old('nomor_telepon')) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Alamat Domisili <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Ahmad Yani No. 10, Pontianak" value="<?= esc((string) old('alamat')) ?>" required>
                    </div>
                </div>

                <!-- 3. SALDO AWAL HAK CUTI TAHUNAN (Ditetapkan Sistem / Admin) -->
                <div class="section-header">
                    <i class="bi bi-calendar-check-fill"></i> 3. Saldo Awal Hak Cuti Tahunan (SE Sekma No. 13 Tahun 2019)
                </div>
                <div class="card bg-light border-0 p-3 mb-4">
                    <div class="row g-3 text-center">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Sisa Cuti N-2 (2 Thn Lalu)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control text-center bg-white" value="0" readonly disabled>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Sisa Cuti N-1 (1 Thn Lalu)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control text-center bg-white" value="0" readonly disabled>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Hak Cuti N (Tahun Berjalan)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control text-center fw-bold text-success bg-white" value="12" readonly disabled>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted text-center mt-2">
                        <i class="bi bi-shield-check me-1"></i> Saldo awal ditetapkan standar sistem (0 / 0 / 12 hari). Penyesuaian saldo carry-over dilakukan oleh Admin Kepegawaian.
                    </div>
                </div>

                <!-- 4. KEAMANAN AKUN (PASSWORD) -->
                <div class="section-header">
                    <i class="bi bi-shield-lock-fill"></i> 4. Keamanan Akun
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Kata Sandi (Password) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="regPassword" class="form-control border-start-0 border-end-0 ps-0" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="toggleRegPass" title="Lihat Kata Sandi">
                                <i class="bi bi-eye" id="iconRegPass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">
                            Konfirmasi Kata Sandi <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-circle"></i></span>
                            <input type="password" name="password_confirm" id="regPassConfirm" class="form-control border-start-0 border-end-0 ps-0" placeholder="Ketik ulang kata sandi" required autocomplete="new-password">
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="toggleRegConfirm" title="Lihat Kata Sandi">
                                <i class="bi bi-eye" id="iconRegConfirm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit & Kembali -->
                <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top gap-3">
                    <a href="<?= base_url('login') ?>" class="text-decoration-none text-secondary small fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Sudah punya akun? Masuk
                    </a>

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-check2-circle me-1"></i> Selesaikan Pendaftaran & Masuk
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Highlight selected role card
            const roleRadios = document.querySelectorAll('input[name="role"]');
            function updateRoleCards() {
                roleRadios.forEach(radio => {
                    const card = radio.closest('.role-option-card');
                    if (card) {
                        if (radio.checked) {
                            card.classList.add('has-role-checked');
                        } else {
                            card.classList.remove('has-role-checked');
                        }
                    }
                });
            }
            roleRadios.forEach(radio => radio.addEventListener('change', updateRoleCards));
            updateRoleCards();

            // Toggle Password Visibility
            function setupToggle(btnId, inputId, iconId) {
                const btn = document.getElementById(btnId);
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (btn && input && icon) {
                    btn.addEventListener('click', function () {
                        const isPass = input.type === 'password';
                        input.type = isPass ? 'text' : 'password';
                        icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
                    });
                }
            }
            setupToggle('toggleRegPass', 'regPassword', 'iconRegPass');
            setupToggle('toggleRegConfirm', 'regPassConfirm', 'iconRegConfirm');
        });
    </script>
</body>
</html>
