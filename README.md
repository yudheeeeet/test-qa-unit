# Admin Dashboard QA Demo

Aplikasi demo Laravel 11 untuk pelatihan Modul 4: Pengujian, Debugging, dan Quality Assurance. Aplikasi ini sengaja berisi beberapa bug ringan yang ditandai komentar `// BUG TRAINING:` agar peserta bisa berlatih debugging, UAT, automated test, dan analisis dampak perubahan fitur.

## Teknologi

- Laravel 11
- Blade
- Bootstrap 5
- MySQL
- PHPUnit
- Laravel Breeze untuk login/logout
- Role sederhana: `admin` dan `staff`

## Cara Install

1. Clone atau buka folder aplikasi.
2. Install dependency PHP:

```bash
composer install
```

3. Salin file environment:

```bash
cp .env.example .env
```

4. Buat application key:

```bash
php artisan key:generate
```

5. Atur koneksi database MySQL di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_dashboard_qa_demo
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan server:

```bash
php artisan serve
```

## Migration dan Seeder

Jalankan migration dan seed data dummy:

```bash
php artisan migrate:fresh --seed
```

Seeder membuat:

- 1 user admin
- 1 user staff
- 20 data laporan dummy
- 10 checklist UAT dummy

## Akun Login

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Staff | `staff@example.com` | `password` |

## Fitur

- Login dan logout dari Laravel Breeze.
- Dashboard statistik total user, total laporan, dan total laporan hari ini.
- User Management: list, tambah, edit, hapus user, role admin/staff.
- Laporan: list, filter tanggal/status, tambah laporan, export CSV.
- Middleware role: admin semua menu, staff dashboard dan laporan.
- UAT Checklist: daftar skenario, status PASS/FAIL, catatan.

## Daftar Bug Training

Semua bug sengaja diberi komentar `// BUG TRAINING:` di kode.

1. Filter tanggal laporan tidak berjalan dengan benar.
2. Total laporan di dashboard salah nama variabel.
3. Staff masih bisa membuka menu user management.
4. Export CSV hanya menampilkan header tanpa data.
5. Salah validasi pada form tambah laporan.

## Cara Menjalankan PHPUnit

```bash
php artisan test
```

Atau jalankan file test demo:

```bash
php artisan test tests/Feature/AdminDashboardQaDemoTest.php
```

Beberapa test dirancang untuk gagal sampai bug training diperbaiki. Gunakan hasil test sebagai bahan diskusi debugging dan analisis dampak perubahan.
