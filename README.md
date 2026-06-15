# Sistem Registrasi Seminar Kampus — Laravel 11 (BCE, sesuai UML)

Refactor dari project Next.js, kini lengkap sesuai 4 UML (Use Case, Activity,
Sequence, Class): pendaftaran, pembayaran, tiket QR, absensi, sertifikat, +
panel admin. Arsitektur **Boundary–Control–Entity**.

## ⚠️ Syarat Lingkungan
| Komponen | Minimal | Status mesin ini |
|----------|---------|------------------|
| PHP      | **8.2+** | ❌ masih 8.0.30 (XAMPP) — WAJIB di-upgrade |
| Composer | ada | ✅ (vendor/ terpasang) |
| MySQL    | jalan | ⚠️ start dari XAMPP |

> Laravel 11 menolak PHP < 8.2 (`vendor/composer/platform_check.php`).
> Upgrade ke PHP 8.2+ (mis. XAMPP 8.2) dulu, lalu jalankan langkah di bawah.

## 🚀 Menjalankan (setelah PHP 8.2+)
```powershell
cd "C:\Users\Avatar Putra\Downloads\seminar-laravel"
composer install                 # ulang dengan PHP 8.2+ agar platform_check lolos
php artisan key:generate         # bila APP_KEY kosong
# buat database 'seminar_db' di MySQL, lalu:
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
Buka http://127.0.0.1:8000

## 🔑 Akun Demo
- **Mahasiswa:** NIM `2512501160` / `password123`
- **Admin:** `admin` / `admin123` (di `/admin/login`)

## 🔄 Alur sesuai UML
1. Mahasiswa daftar seminar → status **MENUNGGU**.
2. **Gratis** → otomatis **VALID** + tiket QR terbit.
   **Berbayar** → dibuat tagihan Pembayaran (PENDING), tetap MENUNGGU.
3. Admin **konfirmasi pembayaran** → VALID + tiket terbit (atau **tolak** → BATAL).
4. Admin **Cek Tiket** (input kode QR) saat hari-H.
5. Admin **Catat Absensi** → tiket jadi DIGUNAKAN.
6. Admin **Terbitkan Sertifikat** (syarat: hadir + seminar `bersertifikat`).
7. Mahasiswa lihat **Tiket** & **download Sertifikat**.

## 🗂️ Struktur BCE
```
app/Entity/Model/      Seminar, Mahasiswa, Pendaftaran, Pembayaran, Tiket,
                       Absensi, Sertifikat, Admin
app/Entity/Repository/ SeminarRepository, PendaftaranRepository
app/Control/Controller/ SeminarController, AuthController,
                        AdminAuth/Dashboard/Seminar/Pendaftaran/Tiket/Absensi/Sertifikat
app/Control/Service/    Seminar, Pembayaran, Tiket, Absensi, Sertifikat, Auth, AdminAuth
app/Control/Request/    StorePendaftaran, Login, StoreSeminar, AdminLogin
resources/views/Boundary/View/  seminar/*, auth/*, sertifikat/template, admin/*
```

## 🗄️ Tabel
`tb_admin`, `tb_mahasiswa`, `tb_seminar`, `tb_pendaftaran`
(unique mahasiswa+seminar), `tb_pembayaran`, `tb_tiket`, `tb_absensi`,
`tb_sertifikat`.

## 🔒 Keamanan
CSRF, XSS `{{ }}`+`strip_tags`, Eloquent-only, password `hashed`, `$fillable`
whitelist, upload tervalidasi, rate-limit login, `SecurityHeaders` global,
guard terpisah `web`/`admin`, ownership check 403.

> Sertifikat PDF memakai placeholder HTML (`storage/app/private/sertifikat`),
> tanpa library PDF — sesuai instruksi.
