# Keamanan Website Lounusa Beach Resort

Ringkasan fitur keamanan yang terpasang dan cara memakainya.

## 1. RBAC (Role-Based Access Control)

| Role  | Bisa akses |
|-------|------------|
| **admin** (pemilik) | Semua menu + Users & Role, Audit Log, Backup & Restore |
| **staff** | Dashboard, Website Content, About Us, Room Listings, Contact Info |

- Dicek oleh middleware `role:admin` di `routes/web.php`.
- `role` dan `is_active` tidak bisa diubah lewat mass-assignment (tidak ada di `$fillable`).
- Minimal harus selalu ada 1 admin aktif; admin tidak bisa menurunkan role / menonaktifkan dirinya sendiri.
- Akun yang dinonaktifkan langsung terputus sesinya pada request berikutnya.

## 2. Audit Trail

- Tabel `audit_logs`: siapa, kapan, event apa, objek apa, nilai lama → baru, IP, user agent.
- Tercatat otomatis: login, login gagal, lockout, logout, ganti/reset password,
  create/update/delete kamar, konten Home, About Us, Contact Info, user, serta backup/restore.
- Password dan `remember_token` tidak pernah ikut tercatat.
- Lihat di menu **Audit Log** (filter + export CSV aman dari formula injection).
- Log lebih tua dari `AUDIT_RETENTION_DAYS` (default 365 hari) dihapus mingguan.

## 3. Login Hardening

- Lockout 15 menit setelah 5x gagal per email + IP, dan 20x gagal per IP.
- Pesan error umum (tidak membocorkan apakah email terdaftar).
- Session ID diganti saat login (anti session fixation), logout wajib POST + CSRF.
- Kebijakan password: min. 10 karakter, huruf besar + kecil + angka; di production juga ditolak
  kalau pernah bocor (Have I Been Pwned).
- Akun baru / password yang di-reset admin wajib diganti saat login pertama.
- Ganti password memutus sesi di perangkat lain.
- Tidak ada password tertulis di kode: admin pertama dibuat lewat `php artisan db:seed`
  (password acak) atau `php artisan admin:create email@domain.com`.
- Header keamanan: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`,
  `Permissions-Policy`, `Cross-Origin-Opener-Policy`, HSTS (saat HTTPS), dan
  `Cache-Control: no-store` untuk halaman admin & login.
- Pengaturan session aman untuk production ada di `.env.production.example`.

## 4. Backup & Restore

- Isi backup: semua tabel aplikasi (JSON) + foto upload (`public/uploads`, `storage/app/public`),
  dengan checksum SHA-256. Disimpan di `storage/app/backups` (tidak bisa diakses dari web).
- Otomatis setiap hari jam 02:00 WIB, menyimpan `BACKUP_KEEP` file terbaru (default 7).
- Menu **Backup & Restore**: buat, unduh, hapus, dan restore (wajib ketik `RESTORE` + password).
- Sebelum restore, otomatis dibuat backup pengaman `pre-restore`.
- Perintah SSH:
  ```bash
  php artisan backup:run            # buat backup
  php artisan backup:restore        # pilih & pulihkan backup
  ```
- **Tetap unduh backup secara berkala** dan simpan di luar server (mis. Google Drive).

## 5. Pengujian

```bash
php artisan test
```
26 test otomatis di `tests/Feature/Security` dan `tests/Feature/ExampleTest.php`
mencakup RBAC, login hardening, audit trail, dan backup/restore.

Untuk bukti tambahan, jalankan OWASP ZAP (Baseline / Automated Scan) ke URL website
setelah deploy dan simpan laporannya.

## Setelah deploy ke hosting

1. `php artisan migrate --force`
2. Buat cron job di cPanel (setiap menit):
   `* * * * * cd /home/USER/lbresort && php artisan schedule:run >> /dev/null 2>&1`
3. Pastikan ekstensi PHP `zip` aktif (cPanel → Select PHP Version → Extensions).
4. Pastikan `.env` memakai `APP_DEBUG=false` dan `SESSION_SECURE_COOKIE=true`.
