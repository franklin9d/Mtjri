#!/usr/bin/env bash

# ===================================================
# متجري | Matjari - سكربت التثبيت التلقائي الكامل
# ===================================================
# هذا السكربت يقوم بـ:
# 1. سحب Bagisto الرسمي من GitHub
# 2. نسخ ملفات Matjari (الترجمة، الثيم، الباكدجات)
# 3. تشغيل Docker Containers
# 4. تثبيت Composer dependencies
# 5. تثبيت Bagisto
# 6. تطبيق Migrations الخاصة بمتجري
# 7. تشغيل Seeders العربية
# ===================================================

set -e

# ألوان للطباعة
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m'

# المسار الأساسي للمشروع
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" &> /dev/null && pwd)"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"
BAGISTO_DIR="$PROJECT_DIR/bagisto"

# ===== دوال الطباعة =====
print_header() {
    echo -e "\n${BLUE}=========================================${NC}"
    echo -e "${BLUE}  $1${NC}"
    echo -e "${BLUE}=========================================${NC}\n"
}

print_success() { echo -e "${GREEN}✓ $1${NC}"; }
print_warn() { echo -e "${YELLOW}⚠ $1${NC}"; }
print_error() { echo -e "${RED}✗ $1${NC}"; }
print_step() { echo -e "${BLUE}▶ $1${NC}"; }

# ===== الترحيب =====
clear
cat << "EOF"
  __  __       _    _                  _ 
 |  \/  | __ _| |_ (_) __ _ _ __ (_)
 | |\/| |/ _` | __|| |/ _` | '__||  |
 | |  | | (_| | |_ | | (_| | |   |  |
 |_|  |_|\__,_|\__||_|\__,_|_|   |_|

  متجري | بناء المتاجر الإلكترونية العراقية
EOF

print_header "بدء تثبيت منصة متجري"

# ===== التحقق من المتطلبات =====
print_step "التحقق من المتطلبات..."

if ! command -v docker &> /dev/null; then
    print_error "Docker غير مثبت. يرجى تثبيت Docker أولاً: https://docs.docker.com/get-docker/"
    exit 1
fi
print_success "Docker مثبت"

if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
    print_error "Docker Compose غير مثبت."
    exit 1
fi
print_success "Docker Compose مثبت"

if ! command -v git &> /dev/null; then
    print_error "Git غير مثبت."
    exit 1
fi
print_success "Git مثبت"

# تحديد أمر docker-compose
if docker compose version &> /dev/null; then
    DC="docker compose"
else
    DC="docker-compose"
fi
print_success "سيتم استخدام: $DC"

# ===== الخطوة 1: سحب Bagisto =====
print_header "الخطوة 1: سحب Bagisto من GitHub"

if [ -d "$BAGISTO_DIR" ]; then
    print_warn "مجلد bagisto/ موجود مسبقاً."
    read -p "هل تريد حذفه وإعادة السحب؟ (y/N): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        rm -rf "$BAGISTO_DIR"
        print_success "تم حذف المجلد القديم"
    else
        print_step "تخطي سحب Bagisto"
    fi
fi

if [ ! -d "$BAGISTO_DIR" ]; then
    print_step "سحب أحدث إصدار من Bagisto..."
    git clone --depth=1 https://github.com/bagisto/bagisto.git "$BAGISTO_DIR"
    print_success "تم سحب Bagisto بنجاح"
fi

cd "$BAGISTO_DIR"

# ===== الخطوة 2: نسخ ملف .env =====
print_header "الخطوة 2: إعداد ملف .env"

if [ ! -f "$BAGISTO_DIR/.env" ]; then
    cp "$PROJECT_DIR/.env.example" "$BAGISTO_DIR/.env"
    print_success "تم نسخ .env.example إلى bagisto/.env"
else
    print_warn ".env موجود مسبقاً - لن يتم استبداله"
fi

# ===== الخطوة 3: نسخ Matjari Packages =====
print_header "الخطوة 3: نسخ حزم Matjari"

print_step "نسخ packages/Matjari ..."
mkdir -p "$BAGISTO_DIR/packages/Matjari"
cp -r "$PROJECT_DIR/packages/Matjari/"* "$BAGISTO_DIR/packages/Matjari/"
print_success "تم نسخ حزم Matjari"

print_step "نسخ ملفات الترجمة العربية..."
mkdir -p "$BAGISTO_DIR/lang/ar"
cp -r "$PROJECT_DIR/resources/lang/ar/"* "$BAGISTO_DIR/lang/ar/" 2>/dev/null || true
print_success "تم نسخ ملفات الترجمة"

# ===== الخطوة 4: تشغيل Docker =====
print_header "الخطوة 4: تشغيل Docker Containers"

cd "$PROJECT_DIR"

print_step "بناء الصور..."
$DC build

print_step "تشغيل الـ Containers..."
$DC up -d

print_step "انتظار جاهزية MySQL (30 ثانية)..."
sleep 30

print_success "Docker يعمل الآن"

# ===== الخطوة 5: تثبيت Composer =====
print_header "الخطوة 5: تثبيت Composer Packages"

print_step "تشغيل composer install..."
$DC exec -T app composer install --no-interaction --optimize-autoloader
print_success "تم تثبيت حزم Composer"

# ===== الخطوة 6: تثبيت Bagisto =====
print_header "الخطوة 6: تثبيت Bagisto"

print_step "توليد APP_KEY..."
$DC exec -T app php artisan key:generate --force

print_step "تشغيل bagisto:install ..."
$DC exec -T app php artisan bagisto:install --skip-env-check || {
    print_warn "bagisto:install رجع خطأ - نحاول migrate يدوياً"
    $DC exec -T app php artisan migrate --force
}

# ===== الخطوة 7: تطبيق Migrations لـ Matjari =====
print_header "الخطوة 7: تطبيق Matjari Migrations"

print_step "تشغيل migrations الخاصة بمتجري..."
$DC exec -T app php artisan migrate --path=packages/Matjari/Core/src/Database/Migrations --force
print_success "تم تطبيق Matjari migrations"

# ===== الخطوة 8: Seeders =====
print_header "الخطوة 8: إدخال البيانات التجريبية"

print_step "تشغيل MatjariDatabaseSeeder..."
$DC exec -T app php artisan db:seed --class="Matjari\\Core\\Database\\Seeders\\MatjariDatabaseSeeder" --force
print_success "تم إدخال البيانات التجريبية"

# ===== الخطوة 9: npm =====
print_header "الخطوة 9: تثبيت وبناء Frontend Assets"

print_step "تشغيل npm install..."
$DC exec -T app npm install
print_step "تشغيل npm run build..."
$DC exec -T app npm run build
print_success "تم بناء الواجهات"

# ===== الخطوة 10: الصلاحيات والـ Cache =====
print_header "الخطوة 10: التحسينات النهائية"

$DC exec -T app php artisan storage:link
$DC exec -T app chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
$DC exec -T app chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

$DC exec -T app php artisan config:cache
$DC exec -T app php artisan route:cache
$DC exec -T app php artisan view:cache

print_success "تم التحسين"

# ===== انتهاء =====
print_header "🎉 تم تثبيت متجري بنجاح!"

cat << EOF

${GREEN}روابط الوصول:${NC}

  🌐 المتجر الرئيسي:    ${BLUE}http://localhost:8000${NC}
  🔐 لوحة الأدمن:        ${BLUE}http://localhost:8000/admin/login${NC}
  👤 لوحة التاجر:        ${BLUE}http://localhost:8000/merchant/login${NC}
  📧 Mailhog:           ${BLUE}http://localhost:8025${NC}
  🗄️  phpMyAdmin:        ${BLUE}http://localhost:8080${NC}

${GREEN}بيانات الدخول الافتراضية:${NC}

  Admin:
    البريد:    admin@matjari.com
    الباسوورد: matjari123

  Merchant (تاجر تجريبي):
    البريد:    merchant@matjari.com
    الباسوورد: merchant123

${YELLOW}لإيقاف المنصة:${NC}     $DC down
${YELLOW}لإعادة التشغيل:${NC}    $DC restart
${YELLOW}عرض الـ logs:${NC}      $DC logs -f app

EOF
