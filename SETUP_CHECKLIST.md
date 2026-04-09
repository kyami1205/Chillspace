# ✅ Setup Checklist - Admin Panel ChillSpace

## 🚀 Pre-Launch Checklist

Pastikan semua item di bawah sudah dicek sebelum go-live:

### Database & Migration

-   [x] Tabel `admins` sudah dibuat
-   [x] Tabel `users` sudah terupdate dengan default role='penyewa'
-   [x] Admin default sudah di-seed: admin@chillspace.com
-   [ ] Backup database sudah dibuat
-   [ ] Test refresh database: `php artisan migrate:fresh --seed`

### Authentication & Guards

-   [x] Guard 'admin' sudah dikonfigurasi di config/auth.php
-   [x] Guard 'web' masih berfungsi untuk user
-   [x] Provider 'admins' menunjuk ke App\Models\Admin
-   [ ] Test login admin berhasil
-   [ ] Test login user berhasil
-   [ ] Test logout admin berhasil
-   [ ] Test logout user berhasil

### Routes & Controllers

-   [x] Route `/admin/login` ada
-   [x] Route `/admin/dashboard` ada (dengan middleware auth:admin)
-   [x] Route `/admin/logout` ada
-   [x] AdminLoginController terbuat
-   [x] AdminDashboardController terbuat
-   [ ] Test semua routes berfungsi

### Views

-   [x] View `auth/admin-login.blade.php` terbuat
-   [x] View `admin/dashboard.blade.php` terbuat
-   [x] View `auth/login.blade.php` ada link ke admin
-   [x] View `auth/register.blade.php` tidak ada pilihan role
-   [x] Views lain sudah dihapus referensi ke route mitra.dashboard
-   [ ] Test semua views render dengan benar

### Registration Flow

-   [x] Form register tidak menampilkan pilihan role
-   [x] RegisteredUserController set role='penyewa' untuk user baru
-   [x] User baru bisa login dengan akun yang dibuat
-   [ ] Test registrasi user baru
-   [ ] Verifikasi role user baru adalah 'penyewa'

### Admin Login Flow

-   [x] Form admin login di `/admin/login`
-   [x] Validasi email & password ke tabel admins
-   [x] Login menggunakan guard 'admin'
-   [x] Redirect ke `/admin/dashboard` setelah login
-   [ ] Test login admin berhasil dengan kredensial default
-   [ ] Test logout admin berhasil

### Security

-   [ ] Password admin sudah diubah dari default
-   [ ] CSRF protection aktif di semua forms
-   [ ] Session management sudah baik
-   [ ] Rate limiting sudah disetup (optional)
-   [ ] Password reset flow sudah disiapkan (future)

### Performance

-   [ ] Config cache sudah di-generate: `php artisan config:cache`
-   [ ] Route cache sudah di-generate: `php artisan route:cache`
-   [ ] Blade cache sudah di-clear: `php artisan view:clear`
-   [ ] Application cache sudah di-clear: `php artisan cache:clear`

### Documentation

-   [x] File ADMIN_SETUP.md sudah dibuat
-   [x] File IMPLEMENTATION_SUMMARY.md sudah dibuat
-   [x] File ADMIN_REFERENCE.html sudah dibuat
-   [x] File ini (setup-checklist.md) sudah dibuat

---

## 🧪 Testing Scenarios

### Scenario 1: New User Registration

```
1. Buka /register
2. Isi form dengan data user baru
3. Submit
4. Cek database: user sudah ada dengan role='penyewa'
5. Login dengan akun baru
6. Verifikasi redirect ke homepage
```

### Scenario 2: Admin Login

```
1. Buka /admin/login
2. Masuk email: admin@chillspace.com
3. Masuk password: admin123456
4. Klik Submit
5. Verifikasi redirect ke /admin/dashboard
6. Dashboard menampilkan statistik
```

### Scenario 3: Admin Logout

```
1. Dari dashboard admin, klik Logout
2. Verifikasi redirect ke homepage
3. Coba akses /admin/dashboard tanpa login
4. Verifikasi redirect ke /admin/login
```

### Scenario 4: User Access Control

```
1. Login sebagai user (penyewa)
2. Coba akses /admin/dashboard
3. Verifikasi di-redirect ke /admin/login
4. Logout user
5. Verifikasi semua protected routes terlindungi
```

### Scenario 5: Invalid Credentials

```
1. Buka /admin/login
2. Masuk email salah atau password salah
3. Verifikasi error message ditampilkan
4. Form tetap terbuka untuk retry
```

---

## 🔧 Setup Commands (Jika Perlu Fresh Install)

```bash
# 1. Clear semua cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# 2. Regenerate cache
php artisan config:cache

# 3. Run migrations fresh
php artisan migrate:fresh --seed

# 4. Seed admin jika perlu
php artisan db:seed --class=AdminSeeder

# 5. Generate app key (jika belum)
php artisan key:generate

# 6. Optimize (optional)
php artisan optimize
```

---

## 📋 Post-Launch Checklist

Setelah go-live:

-   [ ] Monitor login errors di logs
-   [ ] Check database untuk invalid attempts
-   [ ] Collect feedback dari user/admin
-   [ ] Plan improvements untuk v1.1
-   [ ] Setup 2FA untuk admin (future)
-   [ ] Implementasi admin activity logging
-   [ ] Add email verification untuk admin

---

## 🎯 Success Criteria

Sistem dianggap BERHASIL jika:

✅ User bisa register tanpa memilih role  
✅ User baru otomatis mendapat role 'penyewa'  
✅ User bisa login dengan akun mereka  
✅ Admin bisa login ke `/admin/login` dengan email/password khusus  
✅ Admin bisa akses `/admin/dashboard` setelah login  
✅ Admin bisa logout  
✅ User tidak bisa akses admin dashboard  
✅ Semua routes protected dengan guard yang tepat  
✅ Tidak ada error di application logs  
✅ Database struktur sesuai requirements

---

## 📞 Emergency Contacts

Jika ada masalah urgent:

1. **Database Connection Error**

    - Check `.env` file configuration
    - Verifikasi MySQL server running
    - Test connection: `php artisan migrate --list`

2. **Migration Failed**

    - Check error message
    - Try: `php artisan migrate:reset` then `migrate --force`
    - Check if table already exists

3. **Login Not Working**

    - Clear cache: `php artisan cache:clear`
    - Check config/auth.php
    - Verify guard name di controller

4. **Dashboard Not Loading**
    - Check if authenticated
    - Verify middleware auth:admin
    - Check if view file exists

---

## 📝 Notes for Development Team

-   Jangan hardcode credentials di kode
-   Selalu gunakan environment variables untuk config
-   Test dengan berbagai browser (Chrome, Firefox, Safari)
-   Test juga di mobile device
-   Check console untuk JavaScript errors
-   Monitor performance di admin dashboard

---

**Last Updated**: 4 Desember 2025  
**Version**: 1.0.0  
**Status**: Ready for Testing ✅
