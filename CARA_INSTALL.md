# Panduan Instalasi PACUTI (Tanpa Perlu Migration)

Sistem Pengajuan Cuti Pegawai — Pengadilan Tinggi Pontianak (CodeIgniter 4 + MySQL).

---

## Prasyarat
- **XAMPP** (PHP 8.2+ & MySQL/MariaDB). Pastikan ekstensi PHP `intl`, `mbstring`, dan `mysqli` aktif (bawaan XAMPP biasanya sudah aktif; jika error `intl`, buka `php.ini` di XAMPP lalu hapus tanda `;` di depan `;extension=intl` dan restart Apache).

---

## Cara Install (Cepat via phpMyAdmin)

### 1. Ekstrak Project
Ekstrak file `.zip` ini ke folder mana saja, misalnya `C:\xampp\htdocs\pacuti` atau `D:\pacuti`.

### 2. Nyalakan MySQL di XAMPP
Buka **XAMPP Control Panel** lalu klik **Start** pada **Apache** dan **MySQL**.

### 3. Buat Database & Import SQL
1. Buka browser ke `http://localhost/phpmyadmin`.
2. Klik **New / Baru** di sebelah kiri.
3. Buat database baru bernama: **`pacuti_db`** lalu klik **Create / Buat**.
4. Klik database **`pacuti_db`** yang baru dibuat, lalu buka tab **Import**.
5. Klik **Choose File**, pilih file:
   ```
   database/pacuti_db.sql
   ```
6. Klik **Import / Go** di bagian bawah.
7. Pastikan muncul 13 tabel (`pegawai`, `master_jenis_cuti`, `kuota_cuti_pegawai`, `pengajuan_cuti`, dll.).

> **Catatan:** Karena file `database/pacuti_db.sql` sudah lengkap berisi struktur tabel terbaru dan data awal 74 pegawai, **Anda tidak perlu menjalankan migration**.

### 4. Cek Konfigurasi `.env`
Buka file `.env` di folder root project, pastikan pengaturan database sesuai MySQL lokal Anda (default XAMPP sudah cocok):
```ini
app.baseURL = 'http://127.0.0.1:8081/'
database.default.hostname = localhost
database.default.database = pacuti_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```
*(Jika MySQL Anda memakai password, isi di `database.default.password`.)*

### 5. Jalankan Aplikasi
Buka **Terminal / Command Prompt** di dalam folder project `pacuti`, lalu ketik:
```bash
php spark serve --port=8081
```
Lalu buka di browser: **`http://127.0.0.1:8081`**

---

## Akun Login Default
| Peran | NIP / Username | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` |
| **Atasan Langsung (Verifikator)** | `198611192009122005` *(St Nina Maulia, S.T.)* | `password123` |
| **Pejabat Berwenang** | `196003101985121001` *(Dr. Pontas Efendi, S.H., M.H.)* | `password123` |
| **Contoh Pegawai** | `196305231992121001` *(Boko, S.H., M.H.)* | `password123` |

---

## Cara Alternatif (Jika Ingin Pakai Migration)
Jika suatu saat ingin membangun database dari kosong lewat terminal:
```bash
php spark migrate
php spark db:seed PegawaiSeeder
```
