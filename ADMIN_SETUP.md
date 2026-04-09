# 🔐 Panduan Sistem Login Admin & User (Penyewa)

## 📌 Ringkasan Perubahan

Aplikasi ChillSpace telah diupdate dengan sistem login yang terpisah:

-   **User/Penyewa**: Login di `/login` dengan akun biasa (registrasi di `/register`)
-   **Admin/Mitra**: Login di `/admin/login` dengan email & password khusus

---

## ✅ Kredensial Admin Default

```
Email:    admin@chillspace.com
Password: admin123456
URL:      http://localhost:8000/admin/login
```

⚠️ **PENTING**: Ubah password admin setelah login pertama kali!

---

## 🔗 URL Penting

### Untuk User/Penyewa:

-   **Login User**: `http://localhost:8000/login`
-   **Daftar User**: `http://localhost:8000/register`
-   **Homepage**: `http://localhost:8000/`

### Untuk Admin:

-   **Login Admin**: `http://localhost:8000/admin/login`
-   **Dashboard Admin**: `http://localhost:8000/admin/dashboard` (hanya setelah login)

---

## 📝 Alur Logika

### 1. **Registrasi User**

```
User mengisi form daftar di /register
  ↓
Email, Password, Nama, No HP
  ↓
Role otomatis: "penyewa"
  ↓
Redirect ke /login
  ↓
User bisa login dengan kredensial mereka
```

### 2. **Login Admin**

```
Admin akses /admin/login
  ↓
Masuk Email & Password Admin
  ↓
Validasi di tabel `admins`
  ↓
Guard: admin (bukan web)
  ↓
Akses /admin/dashboard
```

### 3. **Login User**

```
User akses /login
  ↓
Masuk Email & Password User
  ↓
Validasi di tabel `users` (role = penyewa)
  ↓
Guard: web (default)
  ↓
Redirect ke homepage
```

---

## 🗄️ Struktur Database

### Tabel `users` (User/Penyewa)

```sql
- id (PK)
- name
- email (UNIQUE)
- password
- phone_number
- role (ENUM: 'penyewa', 'mitra') → default: 'penyewa'
- email_verified_at
- remember_token
- timestamps
```

### Tabel `admins` (Admin/Mitra)

```sql
- id (PK)
- name
- email (UNIQUE)
- password
- phone_number
- email_verified_at
- remember_token
- timestamps
```

---

## 📂 File-File yang Diubah/Dibuat

### ✨ File Baru:

```
resources/views/auth/admin-login.blade.php        (Form login admin)
resources/views/admin/dashboard.blade.php         (Dashboard admin)
app/Http/Controllers/Auth/AdminLoginController.php
app/Http/Controllers/AdminDashboardController.php
app/Models/Admin.php
database/migrations/2025_12_04_000000_create_admins_table.php
database/seeders/AdminSeeder.php
```

### 📝 File yang Dimodifikasi:

```
config/auth.php                                    (Tambah guard 'admin')
routes/web.php                                     (Tambah routes admin)
app/Http/Controllers/Auth/RegisteredUserController.php (Set role='penyewa')
app/Http/Controllers/Auth/AuthenticatedSessionController.php
database/migrations/0001_01_01_000000_create_users_table.php (default='penyewa')
database/seeders/DatabaseSeeder.php                (Call AdminSeeder)
resources/views/auth/login.blade.php               (Tambah link admin)
resources/views/auth/register.blade.php            (Hapus pilihan role)
resources/views/homepage.blade.php                 (Hapus bagian role mitra)
resources/views/facilities.blade.php               (Hapus bagian role mitra)
resources/views/reservasi.blade.php                (Hapus bagian role mitra)
resources/views/tagihan/index.blade.php            (Hapus bagian role mitra)
```

---

## 🛠️ Langkah Setup (Jika Fresh Install)

1. **Clear Cache**

    ```bash
    php artisan config:cache
    php artisan cache:clear
    ```

2. **Run Migration**

    ```bash
    php artisan migrate --force
    ```

3. **Seed Database**

    ```bash
    php artisan db:seed --class=AdminSeeder
    ```

4. **Cek Database**
    - Tabel `admins` dibuat dengan satu record admin default
    - Tabel `users` siap untuk user baru

---

## 🔐 Mengubah Password Admin

### Via Database:

```sql
UPDATE admins SET password = '$2y$12$...' WHERE email = 'admin@chillspace.com';
```

### Via Tinker:

```bash
php artisan tinker
>>> $admin = App\Models\Admin::find(1);
>>> $admin->password = bcrypt('password_baru');
>>> $admin->save();
>>> exit
```

### Via Controller (Rekomendasi):

Buat controller untuk edit password admin dan gunakan `Hash::make()`.

---

## 📋 Middleware & Guards

### Guard Web (User)

-   Authentication guard default
-   Provider: `users` (User model)
-   Untuk login penyewa di `/login`

### Guard Admin

-   Middleware: `auth:admin`
-   Provider: `admins` (Admin model)
-   Untuk login mitra di `/admin/login`

### Middleware yang Digunakan:

-   `guest:admin` - Hanya admin yang belum login
-   `auth:admin` - Hanya admin yang sudah login
-   `guest` - Hanya pengguna yang belum login (biasa)
-   `auth` - Hanya pengguna yang sudah login (biasa)

---

## ✨ Fitur Admin Dashboard

Saat ini dashboard admin menampilkan:

-   ✅ Total Properti
-   ✅ Total Reservasi
-   ✅ Total Pembayaran
-   ✅ Pembayaran Menunggu
-   🔄 Sidebar menu untuk ekspansi fitur

---

## 🐛 Troubleshooting

### ❌ Error: "Route [admin.login] not defined"

**Solusi**: Jalankan `php artisan route:list` dan pastikan routes admin sudah ada di web.php

### ❌ Error: "Table 'admins' doesn't exist"

**Solusi**: Jalankan `php artisan migrate --force`

### ❌ Admin tidak bisa login

**Solusi**:

-   Pastikan email & password benar (case-sensitive pada password)
-   Cek tabel `admins` di database
-   Regenerate seeder: `php artisan migrate:fresh --seed`

### ❌ User registrasi tapi tidak bisa login

**Solusi**:

-   Pastikan role user adalah `'penyewa'` (bukan 'mitra')
-   Gunakan `/login` bukan `/admin/login`

---

## 📞 Kontak Support

Jika ada masalah, hubungi development team dengan informasi:

-   Error message lengkap
-   Screenshot
-   Browser & versi Laravel yang digunakan
-   Hasil `php artisan --version`

---

**Last Updated**: 4 Desember 2025  
**Version**: 1.0.0
