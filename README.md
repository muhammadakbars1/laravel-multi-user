# Laravel Multi User Level

Sistem autentikasi multi-user level berbasis Laravel 12 dengan pembagian akses `super_admin`, `admin`, dan `user`. Proyek ini memakai Laravel Breeze untuk autentikasi dasar, Spatie Laravel Permission untuk role authorization, MySQL sebagai database utama, dan Blade + Tailwind CSS untuk frontend.

## Project Credit

| Item | Nilai |
| --- | --- |
| Credit | `Made with care by AMAS` |
| Nama Sistem | `Laravel Multi User Level` |
| Tipe | Starter kit autentikasi multi-user umum |

## Fitur Utama

- Autentikasi login, register, logout, reset password, dan profile management.
- Role-based access control menggunakan Spatie Permission.
- Permission granular untuk user, role, konten, publikasi, dan profil.
- Redirect dashboard otomatis berdasarkan role pengguna.
- Super Admin dapat mengelola user dan role.
- Super Admin dapat suspend dan aktifkan kembali akun user.
- Semua role memiliki saldo akun.
- Admin dapat mengelola konten miliknya sendiri.
- User dapat mengakses dashboard user dan konten publik.
- Authorization resource menggunakan Laravel Policy.
- Validasi request dipisahkan ke Form Request.
- Soft delete untuk user dan konten.
- Audit log untuk perubahan user dan konten.
- Proteksi agar Super Admin terakhir tidak bisa dihapus atau diturunkan rolenya.
- Proteksi agar semua akun Super Admin tidak bisa disuspend.
- Konten draft tidak tampil di halaman publik.
- Frontend landing page dan login page profesional.
- Feature test untuk autentikasi, middleware role, konten publik, dan ownership konten.
- Suspended account tidak bisa login sampai diaktifkan kembali.
- Saldo akun disimpan sebagai decimal dan bisa dikelola oleh Super Admin.

## Tech Stack

| Layer | Teknologi |
| --- | --- |
| Backend | Laravel 12, PHP 8.2+ |
| Auth | Laravel Breeze |
| Authorization | Spatie Laravel Permission |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Build Tool | Vite |
| Testing | PHPUnit |
| Formatter | Laravel Pint |

## Role dan Hak Akses

| Role | Prefix Route | Hak Akses |
| --- | --- | --- |
| `super_admin` | `/super-admin` | Dashboard super admin, manajemen user, manajemen role user, memiliki saldo |
| `admin` | `/admin` | Dashboard admin, CRUD konten milik sendiri, memiliki saldo |
| `user` | `/user` | Dashboard user, melihat konten publik, memiliki saldo |

## Permission

Permission resmi sistem:

| Permission | Kegunaan |
| --- | --- |
| `view dashboard` | Akses dashboard sesuai role |
| `manage users` | Membuat, mengubah, dan menghapus user |
| `manage roles` | Mengelola role user |
| `manage contents` | Membuat, mengubah, dan menghapus konten |
| `publish contents` | Mempublikasi konten |
| `view public contents` | Melihat konten publik |
| `update profile` | Mengubah profil sendiri |

## Akun Default

Seeder menyediakan akun demo berikut:

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `superadmin@example.test` | `SuperAdmin#12345` |
| Admin | `admin@example.test` | `Admin#12345` |
| User | `user@example.test` | `User#12345` |

## Struktur Folder Penting

```text
app/
  Enums/
    UserPermission.php               # Daftar permission granular
    UserRole.php                     # Daftar role resmi sistem
  Http/
    Controllers/
      Admin/
        ContentController.php        # CRUD konten untuk role admin
        UserController.php           # Manajemen user untuk super admin
      Auth/                          # Controller auth dari Breeze
      DashboardController.php        # Dashboard per role
      PublicContentController.php    # Konten publik
    Requests/
      Admin/
        StoreContentRequest.php
        UpdateContentRequest.php
        StoreUserRequest.php
        UpdateUserRequest.php
  Models/
    ActivityLog.php                  # Model audit log
    Content.php                      # Model konten
    User.php                         # Model user + HasRoles + status suspend + saldo
  Policies/
    ContentPolicy.php                # Authorization ownership konten
  Support/
    ActivityLogger.php               # Helper pencatatan audit log

bootstrap/
  app.php                            # Alias middleware Spatie role/permission

database/
  migrations/
    0001_01_01_000000_create_users_table.php
    2026_06_01_063916_create_permission_tables.php
    2026_06_01_064008_create_materials_table.php
    2026_06_01_090000_rename_materials_table_to_contents.php
    2026_06_01_090100_add_soft_deletes_to_users_and_contents.php
    2026_06_01_090200_create_activity_logs_table.php
    2026_06_01_090300_add_suspended_at_to_users_table.php
    2026_06_01_090400_add_balance_to_users_table.php
  seeders/
    DatabaseSeeder.php
    RolesAndUsersSeeder.php

resources/
  views/
    admin/
      contents/                      # CRUD konten admin
      users/                         # CRUD user super admin
    auth/
      login.blade.php                # Login page custom
    dashboards/                      # Dashboard super admin, admin, user
    layouts/
      app.blade.php
      guest.blade.php
    public/
      contents/                      # Konten publik
    welcome.blade.php                # Landing page

routes/
  web.php                            # Route web utama

tests/
  Feature/
    MultiUserLevelTest.php           # Test role, konten, authorization
```

Catatan: versi awal proyek memakai tabel `materials`. Migration terbaru akan mengganti tabel lama tersebut menjadi `contents` secara aman jika database sudah pernah dimigrasi.

## Persyaratan Sistem

- PHP `^8.2`
- Composer
- Node.js dan npm
- MySQL Server
- Ekstensi PHP:
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml`
  - `ctype`
  - `json`

## Instalasi

1. Clone atau buka folder proyek.

```bash
cd "E:\Dev Coding\Laravel-Multi User"
```

2. Install dependency PHP.

```bash
composer install
```

3. Install dependency frontend.

```bash
npm install
```

4. Salin environment file jika belum ada.

```bash
cp .env.example .env
```

Di Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generate application key.

```bash
php artisan key:generate
```

6. Konfigurasi database MySQL di `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_multi_user
DB_USERNAME=root
DB_PASSWORD=
```

7. Buat database MySQL.

```sql
CREATE DATABASE laravel_multi_user CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

8. Jalankan migrasi dan seeder.

```bash
php artisan migrate --seed
```

9. Build asset frontend.

```bash
npm run build
```

Jika PowerShell memblokir `npm.ps1`, gunakan:

```powershell
npm.cmd run build
```

10. Jalankan server lokal.

```bash
php artisan serve
```

Aplikasi akan tersedia di:

```text
http://127.0.0.1:8000
```

## Route Utama

| URL | Deskripsi | Akses |
| --- | --- | --- |
| `/` | Landing page | Publik |
| `/login` | Login | Guest |
| `/register` | Registrasi user baru | Guest |
| `/dashboard` | Redirect dashboard sesuai role | Auth |
| `/super-admin/dashboard` | Dashboard super admin | Super Admin |
| `/super-admin/users` | Manajemen user | Super Admin |
| `/admin/dashboard` | Dashboard admin | Admin |
| `/admin/contents` | Manajemen konten | Admin |
| `/user/dashboard` | Dashboard user | User |
| `/konten` | Daftar konten publik | Publik |
| `/konten/{slug}` | Detail konten publik | Publik |
| `/profile` | Edit profil | Auth |

## Alur Role

Setelah login, aplikasi memanggil `dashboardRoute()` pada model `User`.

```php
super_admin -> super-admin.dashboard
admin       -> admin.dashboard
user        -> user.dashboard
```

Jika user melakukan registrasi publik, role default yang diberikan adalah:

```text
user
```

## Testing

Jalankan seluruh test:

```bash
php artisan test
```

Test penting yang sudah tersedia:

- User dapat login dan logout.
- Registrasi user otomatis mendapat role `user`.
- Login redirect sesuai role.
- User biasa tidak bisa mengakses dashboard super admin atau admin.
- Konten publik hanya menampilkan konten yang sudah dipublikasi.
- Admin hanya dapat mengelola konten miliknya sendiri.
- Perubahan konten tercatat ke audit log.
- Penghapusan akun memakai soft delete.
- Super admin dapat suspend/aktifkan akun dan user suspend tidak bisa login.
- Super admin dapat membuat/import admin dan user beserta saldo awal.

## Formatting

Jalankan Laravel Pint:

```bash
vendor/bin/pint
```

Di Windows:

```powershell
vendor\bin\pint
```

Untuk format file yang berubah saja:

```powershell
vendor\bin\pint --dirty
```

## Build Frontend

Mode development:

```bash
npm run dev
```

Mode production:

```bash
npm run build
```

## Seeder dan Migrasi Role Lama

`RolesAndUsersSeeder` membuat role resmi:

- `super_admin`
- `admin`
- `user`

Seeder juga memigrasikan role lama jika masih ada:

| Role Lama | Role Baru |
| --- | --- |
| `dosen` | `admin` |
| `mahasiswa` | `user` |

## Konvensi Pengembangan

- Gunakan `UserRole` dan `UserPermission`, bukan string role/permission mentah.
- Gunakan role dan permission Spatie untuk authorization route.
- Gunakan Policy untuk authorization resource.
- Jaga controller tetap fokus pada satu resource.
- Gunakan Form Request untuk validasi input.
- Tambahkan feature test untuk setiap perubahan akses, redirect, atau ownership data.
- Jalankan `php artisan test` dan `vendor\bin\pint --dirty` sebelum deploy.

## Troubleshooting

### could not find driver

Pastikan ekstensi MySQL aktif:

```bash
php -m | grep pdo_mysql
```

Di PowerShell:

```powershell
php -m | Select-String pdo_mysql
```

### Unknown database

Buat database sesuai `.env`:

```sql
CREATE DATABASE laravel_multi_user CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Route atau config tidak berubah

Bersihkan cache Laravel:

```bash
php artisan optimize:clear
```

### Asset tidak berubah

Build ulang asset:

```bash
npm run build
```

## Lisensi

Proyek ini dibangun di atas Laravel Framework yang menggunakan lisensi MIT.
