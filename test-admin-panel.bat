@echo off
REM 🧪 Testing Script untuk Admin Panel (Windows Version)
REM Jalankan: test-admin-panel.bat

setlocal enabledelayedexpansion

echo.
echo 🧪 Starting Admin Panel Testing...
echo.

REM Color codes
set GREEN=[32m
set RED=[31m
set YELLOW=[33m
set BLUE=[34m
set NC=[0m

REM Test 1: Check Migrations
echo [TEST 1] Checking migrations...
php artisan migrate:status | findstr "create_admins_table" > nul

if !errorlevel! equ 0 (
    echo ✅ Admins table migration OK
) else (
    echo ❌ Admins table migration NOT FOUND
    echo Run: php artisan migrate --force
    exit /b 1
)
echo.

REM Test 2: Check Admin Exists
echo [TEST 2] Checking if admin account exists...
php artisan tinker <<EOF
$admin = App\Models\Admin::where('email', 'admin@chillspace.com')->first();
if ($admin) {
    echo "✅ Admin found: " . $admin->name;
} else {
    echo "❌ Admin not found";
}
exit
EOF
echo.

REM Test 3: Check Routes
echo [TEST 3] Checking routes...
php artisan route:list | findstr "admin" > nul

if !errorlevel! equ 0 (
    echo ✅ Admin routes registered
) else (
    echo ❌ Admin routes NOT found
    exit /b 1
)
echo.

REM Test 4: Check Controllers
echo [TEST 4] Checking controllers...
if exist "app\Http\Controllers\Auth\AdminLoginController.php" (
    echo ✅ Admin controllers exist
) else (
    echo ❌ Admin controllers NOT found
    exit /b 1
)
echo.

REM Test 5: Check Views
echo [TEST 5] Checking views...
if exist "resources\views\auth\admin-login.blade.php" (
    echo ✅ Admin views exist
) else (
    echo ❌ Admin views NOT found
    exit /b 1
)
echo.

REM Test 6: Check Config
echo [TEST 6] Checking auth config...
findstr /m "admin" config\auth.php > nul

if !errorlevel! equ 0 (
    echo ✅ Admin guard configured
) else (
    echo ❌ Admin guard NOT configured
    exit /b 1
)
echo.

REM Test 7: Check Models
echo [TEST 7] Checking models...
if exist "app\Models\Admin.php" (
    echo ✅ Admin model exists
) else (
    echo ❌ Admin model NOT found
    exit /b 1
)
echo.

echo ═══════════════════════════════════════════════════════════
echo 🎉 All tests completed!
echo ═══════════════════════════════════════════════════════════
echo.
echo 📝 Next Steps:
echo 1. Test admin login: http://localhost:8000/admin/login
echo 2. Email: admin@chillspace.com
echo 3. Password: admin123456
echo.
echo ⚠️  Remember to change admin password after first login!
echo.

pause
