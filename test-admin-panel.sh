#!/bin/bash
# 🧪 Testing Script untuk Admin Panel
# Jalankan: bash test-admin-panel.sh

echo "🧪 Starting Admin Panel Testing..."
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Test 1: Check Database Connection
echo -e "${BLUE}[TEST 1]${NC} Checking database connection..."
php artisan tinker <<EOF
exit
EOF

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Database connection OK${NC}"
else
    echo -e "${RED}❌ Database connection FAILED${NC}"
    exit 1
fi
echo ""

# Test 2: Check Migrations
echo -e "${BLUE}[TEST 2]${NC} Checking migrations..."
php artisan migrate:status | grep -q "create_admins_table"

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Admins table migration OK${NC}"
else
    echo -e "${RED}❌ Admins table migration NOT FOUND${NC}"
    echo -e "${YELLOW}Run: php artisan migrate --force${NC}"
    exit 1
fi
echo ""

# Test 3: Check Admin Exists
echo -e "${BLUE}[TEST 3]${NC} Checking if admin account exists..."
php artisan tinker <<EOF
\$admin = App\Models\Admin::where('email', 'admin@chillspace.com')->first();
if (\$admin) {
    echo "✅ Admin found: " . \$admin->name;
} else {
    echo "❌ Admin not found";
}
exit
EOF
echo ""

# Test 4: Check Routes
echo -e "${BLUE}[TEST 4]${NC} Checking routes..."
php artisan route:list | grep -E "admin\.(login|dashboard|logout)" > /dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Admin routes registered${NC}"
else
    echo -e "${RED}❌ Admin routes NOT found${NC}"
    exit 1
fi
echo ""

# Test 5: Check Controllers
echo -e "${BLUE}[TEST 5]${NC} Checking controllers..."
if [ -f "app/Http/Controllers/Auth/AdminLoginController.php" ] && [ -f "app/Http/Controllers/AdminDashboardController.php" ]; then
    echo -e "${GREEN}✅ Admin controllers exist${NC}"
else
    echo -e "${RED}❌ Admin controllers NOT found${NC}"
    exit 1
fi
echo ""

# Test 6: Check Views
echo -e "${BLUE}[TEST 6]${NC} Checking views..."
if [ -f "resources/views/auth/admin-login.blade.php" ] && [ -f "resources/views/admin/dashboard.blade.php" ]; then
    echo -e "${GREEN}✅ Admin views exist${NC}"
else
    echo -e "${RED}❌ Admin views NOT found${NC}"
    exit 1
fi
echo ""

# Test 7: Check Config
echo -e "${BLUE}[TEST 7]${NC} Checking auth config..."
grep -q "admin" config/auth.php

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Admin guard configured${NC}"
else
    echo -e "${RED}❌ Admin guard NOT configured${NC}"
    exit 1
fi
echo ""

# Test 8: Check Models
echo -e "${BLUE}[TEST 8]${NC} Checking models..."
if [ -f "app/Models/Admin.php" ]; then
    echo -e "${GREEN}✅ Admin model exists${NC}"
else
    echo -e "${RED}❌ Admin model NOT found${NC}"
    exit 1
fi
echo ""

# Test 9: Cache Status
echo -e "${BLUE}[TEST 9]${NC} Checking cache status..."
if [ -f "bootstrap/cache/config.php" ]; then
    echo -e "${YELLOW}⚠️  Config cache is active${NC}"
    echo -e "${YELLOW}   Run: php artisan config:clear if you made changes${NC}"
else
    echo -e "${GREEN}✅ Cache is fresh${NC}"
fi
echo ""

# Test 10: File Permissions
echo -e "${BLUE}[TEST 10]${NC} Checking file permissions..."
if [ -w "storage" ] && [ -w "bootstrap/cache" ]; then
    echo -e "${GREEN}✅ File permissions OK${NC}"
else
    echo -e "${YELLOW}⚠️  Warning: Some directories may not be writable${NC}"
    echo -e "${YELLOW}   Try: chmod -R 775 storage bootstrap/cache${NC}"
fi
echo ""

echo "═══════════════════════════════════════════════════════════"
echo -e "${GREEN}🎉 All tests completed!${NC}"
echo "═══════════════════════════════════════════════════════════"
echo ""
echo "📝 Next Steps:"
echo "1. Test admin login: http://localhost:8000/admin/login"
echo "2. Email: admin@chillspace.com"
echo "3. Password: admin123456"
echo ""
echo "⚠️  Remember to change admin password after first login!"
echo ""
