# متجري | Matjari

> **متجرك الإلكتروني خلال دقائق** — منصة عراقية متكاملة لإنشاء متاجر إلكترونية مبنية على Bagisto

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Laravel](https://img.shields.io/badge/Laravel-11-red)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2-blue)](https://php.net)
[![Bagisto](https://img.shields.io/badge/Bagisto-2.x-orange)](https://bagisto.com)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED)](https://docker.com)

---

## 📋 جدول المحتويات
- [ما هي متجري؟](#-ما-هي-متجري)
- [الميزات الرئيسية](#-الميزات-الرئيسية)
- [البنية التقنية](#-البنية-التقنية)
- [متطلبات النظام](#-متطلبات-النظام)
- [التثبيت السريع (Docker)](#-التثبيت-السريع-docker)
- [التثبيت اليدوي](#-التثبيت-اليدوي)
- [بيانات الدخول الافتراضية](#-بيانات-الدخول-الافتراضية)
- [هيكل المشروع](#-هيكل-المشروع)
- [طرق الدفع المدعومة](#-طرق-الدفع-المدعومة)
- [المحافظات العراقية المدعومة](#-المحافظات-العراقية-المدعومة)
- [نظام Multi-Tenant](#-نظام-multi-tenant)
- [النشر على VPS](#-النشر-على-vps)
- [ما تم إنجازه](#-ما-تم-إنجازه)
- [ما يحتاج إكمال](#-ما-يحتاج-إكمال)
- [الترخيص](#-الترخيص)

---

## 🌟 ما هي متجري؟

**متجري (Matjari)** هي منصة SaaS عراقية متكاملة مبنية على **Bagisto** (إطار العمل المفتوح المصدر للتجارة الإلكترونية)، مصممة خصيصاً للسوق العراقي مع:

- 🇮🇶 دعم كامل للغة العربية + RTL
- 💰 الدفع بالدينار العراقي (د.ع)
- 📞 الطلب عبر WhatsApp
- 💵 الدفع عند الاستلام + زين كاش + كي كارد + التحويل البنكي
- 🗺️ تغطية 18 محافظة عراقية
- ⏰ توقيت بغداد (Asia/Baghdad)
- 🎨 سبع قوالب جاهزة + ألوان قابلة للتخصيص

---

## ✨ الميزات الرئيسية

### للتاجر (Merchant)
- ✅ إنشاء متجر خلال دقائق
- ✅ لوحة تحكم بالعربية
- ✅ إدارة المنتجات والفئات
- ✅ إدارة الطلبات مع تتبع الحالة
- ✅ إدارة العملاء
- ✅ تخصيص الشحن لكل محافظة على حدة
- ✅ تخصيص طرق الدفع
- ✅ إدارة الموظفين (Staff) مع صلاحيات
- ✅ تقارير المبيعات
- ✅ اختيار قالب وتخصيص الألوان
- ✅ ربط نطاق مخصص (في الباقات المدفوعة)

### للأدمن العام (Platform Admin)
- ✅ موافقة/رفض/تعليق المتاجر
- ✅ توثيق المتاجر
- ✅ مراجعة إثباتات الدفع اليدوية
- ✅ إدارة البلاغات
- ✅ سجلات التدقيق الكاملة (Audit Logs)
- ✅ إدارة الباقات والاشتراكات
- ✅ تسجيل الدخول كصاحب متجر (للدعم الفني)
- ✅ إحصائيات شاملة للمنصة

### للعميل (Customer)
- ✅ تصفح المنتجات
- ✅ سلة تسوق ذكية (Session)
- ✅ Checkout عادي أو عبر واتساب
- ✅ رفع إثبات الدفع
- ✅ تتبع الطلب برقم الطلب + رقم الهاتف
- ✅ لا حاجة لتسجيل حساب (Guest Checkout)

---

## 🏗️ البنية التقنية

```
┌──────────────────────────────────────────────────────┐
│                    Browser                            │
│           (Customer / Merchant / Admin)               │
└────────────────────┬─────────────────────────────────┘
                     │
              ┌──────▼──────┐
              │   Nginx     │  ← Reverse Proxy + Static
              │  (Port 80)  │
              └──────┬──────┘
                     │
              ┌──────▼──────────┐
              │  PHP-FPM 8.2    │  ← Laravel 11 + Bagisto
              │   Matjari       │
              │  Packages:      │
              │  - Core         │
              │  - Theme        │
              │  - Payment      │
              │  - Shipping     │
              └──┬──────────┬───┘
                 │          │
        ┌────────▼──┐   ┌──▼──────┐
        │  MySQL 8  │   │ Redis 7 │
        │   Data    │   │  Cache  │
        └───────────┘   └─────────┘
```

### المكوّنات
| الطبقة | التقنية |
|--------|---------|
| **Backend** | PHP 8.2-fpm + Laravel 11 + Bagisto 2.x |
| **Frontend** | Blade + TailwindCSS (CDN) + Cairo Font + Font Awesome |
| **Database** | MySQL 8.0 |
| **Cache/Queue** | Redis 7 |
| **Web Server** | Nginx |
| **Container** | Docker Compose |
| **Mail (Dev)** | Mailhog |
| **DB GUI (Dev)** | phpMyAdmin |

---

## 📦 متطلبات النظام

### للنشر على خادم (VPS / Dedicated)
- ✅ Ubuntu 22.04 LTS / Debian 12 (مُوصى به)
- ✅ Docker 24.x + Docker Compose 2.x
- ✅ 4 GB RAM (الحد الأدنى) / 8 GB (موصى به)
- ✅ 30 GB مساحة قرص (SSD)
- ✅ نطاق مع DNS يشير لـ IP الخادم
- ✅ شهادة SSL (Let's Encrypt تلقائي)

### للتطوير المحلي
- ✅ Docker Desktop (Mac / Windows / Linux)
- ✅ Git
- ✅ Composer 2.x
- ✅ Node.js 20+ (للأصول الأمامية)

---

## 🚀 التثبيت السريع (Docker)

### الخطوة 1: استنساخ Bagisto الرسمي
```bash
git clone https://github.com/bagisto/bagisto.git matjari
cd matjari
```

### الخطوة 2: نسخ ملفات Matjari
```bash
# انسخ كل ملفات هذه الحزمة فوق Bagisto:
cp -r /path/to/matjari-bagisto/docker .
cp -r /path/to/matjari-bagisto/packages/Matjari packages/
cp -r /path/to/matjari-bagisto/resources/lang/ar resources/lang/
cp -r /path/to/matjari-bagisto/scripts .
cp /path/to/matjari-bagisto/docker-compose.yml .
cp /path/to/matjari-bagisto/.env.example .env
```

### الخطوة 3: تشغيل سكريبت التثبيت
```bash
chmod +x scripts/install.sh
./scripts/install.sh
```

سيقوم السكريبت تلقائياً بـ:
1. فحص متطلبات Docker و Composer
2. تشغيل حاويات Docker (PHP, Nginx, MySQL, Redis)
3. تثبيت تبعيات Composer
4. تشغيل Bagisto installer
5. تطبيق Migrations الخاصة بـ Matjari
6. تعبئة Seeders (محافظات، باقات، متاجر تجريبية)
7. بناء أصول الواجهة الأمامية

### الخطوة 4: الوصول للموقع
| الواجهة | الرابط |
|---------|--------|
| الصفحة الرئيسية | http://localhost |
| لوحة الأدمن (Bagisto) | http://localhost/admin |
| لوحة أدمن Matjari | http://localhost/admin/matjari |
| لوحة التاجر | http://localhost/merchant |
| متجر تجريبي | http://localhost/s/perfumes-alnada |
| phpMyAdmin | http://localhost:8080 |
| Mailhog | http://localhost:8025 |

---

## 🔧 التثبيت اليدوي

إذا أردت التحكم خطوة بخطوة:

```bash
# 1) تشغيل الحاويات
docker compose up -d --build

# 2) دخول حاوية PHP
docker compose exec php bash

# 3) داخل الحاوية:
composer install --no-interaction
php artisan key:generate
php artisan bagisto:install

# 4) تشغيل migrations الخاصة بـ Matjari
php artisan migrate --path=packages/Matjari/Core/src/Database/Migrations

# 5) تشغيل seeders
php artisan db:seed --class="Matjari\Core\Database\Seeders\MatjariDatabaseSeeder"

# 6) مسح الكاش
php artisan optimize:clear
php artisan storage:link

# 7) بناء الأصول الأمامية
npm install && npm run build
```

---

## 🔑 بيانات الدخول الافتراضية

### أدمن المنصة
| البريد | كلمة السر |
|--------|----------|
| `admin@matjari.iq` | `password` |

### تجار تجريبيون (DemoStoresSeeder)
| المتجر | البريد | كلمة السر | الرابط |
|--------|--------|----------|--------|
| عطور الندى | `nada@matjari.iq` | `password` | `/s/perfumes-alnada` |
| حلويات السلطان | `sultan@matjari.iq` | `password` | `/s/sultan-sweets` |
| كافيه روز | `rose@matjari.iq` | `password` | `/s/rose-cafe` |
| براند لمسة | `lamsa@matjari.iq` | `password` | `/s/lamsa-fashion` |
| هدايا بغداد | `gifts@matjari.iq` | `password` | `/s/baghdad-gifts` |

⚠️ **مهم**: غيّر كلمات السر فور النشر على الإنتاج!

---

## 📁 هيكل المشروع

```
matjari/
├── docker/                            ← إعدادات Docker
│   ├── nginx/default.conf
│   ├── php/Dockerfile, php.ini, php-fpm.conf
│   └── mysql/init.sql
├── docker-compose.yml
├── .env.example
├── scripts/
│   └── install.sh                     ← سكريبت التثبيت التلقائي
├── resources/lang/ar/                 ← ملفات الترجمة العربية
│   ├── app.php
│   ├── admin.php
│   ├── merchant.php
│   ├── shop.php
│   ├── validation.php
│   ├── auth.php
│   ├── payment.php
│   ├── shipping.php
│   ├── whatsapp.php
│   └── landing.php
└── packages/Matjari/
    ├── Core/                          ← الحزمة الأساسية
    │   ├── composer.json
    │   └── src/
    │       ├── Config/matjari.php
    │       ├── Database/
    │       │   ├── Migrations/        ← 12 migration
    │       │   └── Seeders/           ← 5 seeders
    │       ├── Http/
    │       │   ├── Controllers/
    │       │   │   ├── LandingController.php
    │       │   │   ├── Admin/         ← 8 controllers
    │       │   │   ├── Merchant/      ← 12 controllers
    │       │   │   ├── Shop/          ← 7 controllers
    │       │   │   └── Api/           ← 4 controllers
    │       │   └── Middleware/
    │       │       ├── ResolveStoreMiddleware.php
    │       │       └── EnsureMerchantOwnsStore.php
    │       ├── Models/                ← 9 models
    │       ├── Providers/
    │       │   └── MatjariCoreServiceProvider.php
    │       ├── Resources/
    │       │   ├── lang/ar/
    │       │   └── views/
    │       │       ├── layouts/
    │       │       ├── landing/
    │       │       ├── admin/
    │       │       ├── merchant/
    │       │       └── shop/
    │       ├── Routes/
    │       │   ├── web.php
    │       │   ├── admin.php
    │       │   ├── merchant.php
    │       │   ├── shop.php
    │       │   └── api.php
    │       └── Services/
    │           ├── AuditService.php
    │           └── WhatsAppService.php
    ├── Theme/                         ← قالب Matjari الافتراضي
    │   └── src/Resources/
    │       ├── assets/css/matjari-rtl.css
    │       └── views/
    ├── Payment/                       ← طرق الدفع العراقية
    └── Shipping/                      ← نظام الشحن العراقي
```

---

## 💳 طرق الدفع المدعومة

| الطريقة | النوع | الوصف |
|---------|------|------|
| **الدفع عند الاستلام (COD)** | تلقائي | الكاش عند الاستلام، لا يحتاج إثبات |
| **زين كاش (ZainCash)** | يدوي | العميل يحوّل ثم يرفع لقطة شاشة كإثبات |
| **كي كارد (Qi Card)** | يدوي | تحويل عبر Qi مع إثبات |
| **تحويل بنكي (Bank Transfer)** | يدوي | يحدد البنك ورقم الحساب من إعدادات المتجر |

كل التجار يستطيعون **تفعيل/تعطيل** أي طريقة من لوحة تحكمهم، ووضع تعليمات خاصة (مثل: "أرسل المبلغ على رقم 07700000000").

**ملاحظة**: الطرق اليدوية تحتاج لإثبات يتم رفعه من العميل ثم اعتماده من الأدمن.

---

## 🗺️ المحافظات العراقية المدعومة

| الكود | المحافظة | المنطقة |
|------|---------|---------|
| `BG` | بغداد | الوسط |
| `AN` | الأنبار | الوسط |
| `BB` | بابل | الوسط |
| `KB` | كربلاء | الوسط |
| `NJ` | النجف | الوسط |
| `WT` | واسط | الوسط |
| `DY` | ديالى | الوسط |
| `SD` | صلاح الدين | الوسط |
| `QA` | القادسية | الجنوب |
| `BS` | البصرة | الجنوب |
| `MY` | ميسان | الجنوب |
| `DQ` | ذي قار | الجنوب |
| `MU` | المثنى | الجنوب |
| `NI` | نينوى | الشمال |
| `KR` | كركوك | الشمال |
| `ER` | أربيل | كردستان |
| `SU` | السليمانية | كردستان |
| `DH` | دهوك | كردستان |

كل متجر يحدد لكل محافظة:
- ✅ هل يخدمها أم لا
- ✅ سعر التوصيل
- ✅ مدة التوصيل المتوقعة (من-إلى يوم)

---

## 🏢 نظام Multi-Tenant

كل متجر في المنصة معزول كلياً عن غيره. آلية فصل البيانات:

### 1) تحديد المتجر (Store Resolution)
يتم تحديد المتجر الحالي عبر **3 طرق** (بالترتيب):

```
1. Subdomain:    perfumes-alnada.matjari.iq
2. Custom domain: alnada-shop.com   ← في الباقات المدفوعة
3. Path:         matjari.iq/s/perfumes-alnada
```

### 2) عمود `matjari_store_id`
تم إضافته إلى جداول Bagisto الأساسية:
- `products` → لكل منتج معرف المتجر
- `orders` → لكل طلب معرف المتجر  
- `categories` → لكل فئة معرف المتجر
- `customers` → كل عميل ينتمي لمتجر
- `cart_rule_coupons` → كل كوبون لمتجر

### 3) Middleware
- `matjari.resolve-store` → يضع المتجر الحالي في `request->_matjari_store`
- `matjari.merchant-owns-store` → يتأكد من أن التاجر المسجل دخوله هو مالك المتجر

### 4) العزل في الكويريز
كل controller يستخدم:
```php
DB::table('products')->where('matjari_store_id', $store->id)->...
```

---

## 🌐 النشر على VPS

### 1) إعداد الخادم
```bash
# SSH للخادم
ssh root@your-server-ip

# تحديث النظام
apt update && apt upgrade -y

# تثبيت Docker
curl -fsSL https://get.docker.com | sh
apt install -y docker-compose-plugin git
```

### 2) رفع المشروع
```bash
cd /var/www
git clone https://github.com/your/matjari-deploy.git matjari
cd matjari

# تطبيق نسخة Matjari
./scripts/install.sh
```

### 3) ضبط النطاق
```bash
# في .env
APP_URL=https://matjari.iq
MATJARI_MAIN_DOMAIN=matjari.iq

# في docker-compose.yml — افتح المنفذ 443
```

### 4) شهادة SSL
نوصي باستخدام **Nginx Proxy Manager** أو **Caddy** لإدارة SSL تلقائياً:

```yaml
# أضف لـ docker-compose.yml
caddy:
  image: caddy:2-alpine
  ports:
    - "80:80"
    - "443:443"
  volumes:
    - ./Caddyfile:/etc/caddy/Caddyfile
```

```caddyfile
# Caddyfile
matjari.iq {
    reverse_proxy nginx:80
}

*.matjari.iq {
    reverse_proxy nginx:80
}
```

### 5) تفعيل Wildcard DNS
في إعدادات DNS الخاصة بنطاقك:
```
A    @           your-server-ip
A    *           your-server-ip       ← للنطاقات الفرعية للمتاجر
```

---

## ✅ ما تم إنجازه

### البنية التحتية (100%)
- [x] Docker Compose كامل (PHP, Nginx, MySQL, Redis, Mailhog, phpMyAdmin)
- [x] Dockerfile مع PHP 8.2 + Locale عربي + Baghdad TZ
- [x] سكريبت التثبيت التلقائي `install.sh`
- [x] ملف `.env.example` كامل

### قاعدة البيانات (100%)
- [x] 12 ملف Migration:
  - matjari_stores, subscription_plans, governorates
  - shipping_zones, payment_methods, payment_proofs
  - merchant_staff, audit_logs, reports, settings
  - إضافة `matjari_store_id` لجداول Bagisto
  - إضافة حقول عراقية للطلبات (محافظة، مدينة، نقطة دالة، واتساب)
- [x] 5 Seeders:
  - 18 محافظة عراقية كاملة
  - 3 باقات (Free / Pro / Business)
  - 5 متاجر تجريبية + مستخدمين
  - منتجات تجريبية

### الكود (90%)
- [x] 9 Models (Eloquent) مع علاقات وscopes
- [x] خدمتان: `AuditService`, `WhatsAppService`
- [x] Middleware: `ResolveStoreMiddleware`, `EnsureMerchantOwnsStore`
- [x] 5 ملفات routes (web, admin, merchant, shop, api)
- [x] 30+ Controller (Admin, Merchant, Shop, Api)
- [x] Service Provider مكتمل

### الواجهة الأمامية (60%)
- [x] CSS كامل بـ RTL + ألوان Matjari + خط Cairo
- [x] Layout الأساسي master.blade.php
- [x] Header + Footer للمتجر
- [x] صفحة Landing رئيسية كاملة
- [x] صفحة Login للتاجر
- [x] لوحة تحكم التاجر (Dashboard)
- [x] صفحة home للمتجر مع زر WhatsApp عائم

### الترجمة (100%)
- [x] 10 ملفات ترجمة عربية:
  - app, admin, merchant, shop
  - validation, auth, payment, shipping
  - whatsapp, landing

---

## ⚠️ ما يحتاج إكمال

### يحتاج إكمال يدوي قبل النشر الإنتاجي:

#### Views (Blade Templates)
- [ ] صفحات Admin الكاملة: stores listing, payment proofs, plans, audit logs
- [ ] صفحات Merchant الكاملة: products forms, orders detail, shipping form, payment methods form, theme selector
- [ ] صفحات Shop الكاملة: product detail, cart, checkout form, success page, WhatsApp checkout, payment proof upload
- [ ] صفحات Landing: pricing, about, features, contact, register-merchant

> 💡 **ملاحظة**: تم إنشاء stub views لكل الصفحات، تحتاج فقط لتطوير الـ HTML/Blade داخلها.

#### حزم Matjari/Payment و Matjari/Shipping
- [ ] إنشاء Service Providers لهما
- [ ] إنشاء payment gateway integrations فعلية لـ ZainCash / Qi (إن أرادت الشركات APIs رسمية)

#### اختبار النظام
- [ ] اختبار workflow كامل: تسجيل تاجر → موافقة → إضافة منتج → طلب من العميل → دفع → إثبات → اعتماد
- [ ] اختبار subdomain routing على VPS حقيقي

#### الإنتاج
- [ ] إعداد Backup تلقائي لـ MySQL
- [ ] إعداد Queue Worker (Supervisord)
- [ ] إعداد Cron Job لـ Laravel Scheduler
- [ ] ربط CDN للأصول الثابتة
- [ ] مراقبة (Sentry / Telescope)

---

## 🎨 تخصيص الثيم

كل متجر يستطيع تخصيص:

```php
// في matjari_stores
'primary_color'   => '#047857',  // اللون الرئيسي (افتراضي: أخضر زمردي)
'secondary_color' => '#d4a574',  // اللون الثانوي (افتراضي: ذهبي)
'template_key'    => 'classic',  // الكلاسيكي / العصري / الفاخر ...
'logo'            => '...',      // مسار الشعار
'cover_image'     => '...',      // صورة الغلاف
```

ألوان CSS تُمرر مباشرة عبر `<style>` في layout:
```html
<style>
    :root {
        --primary: {{ $store->primary_color }};
        --secondary: {{ $store->secondary_color }};
    }
</style>
```

---

## 📞 الدعم

- البريد الإلكتروني: `support@matjari.iq`
- WhatsApp: `+964 770 000 0000`
- الموقع: `https://matjari.iq`

---

## 📄 الترخيص

هذا المشروع مرخّص تحت رخصة **MIT** — راجع ملف [LICENSE](LICENSE).

**Bagisto** مرخّص تحت [MIT License](https://github.com/bagisto/bagisto/blob/master/LICENSE.txt).

---

## 🙏 شكر خاص

- [Bagisto](https://bagisto.com) — منصة التجارة الإلكترونية المفتوحة المصدر
- [Laravel](https://laravel.com) — إطار العمل
- [TailwindCSS](https://tailwindcss.com) — CSS framework
- [Cairo Font](https://fonts.google.com/specimen/Cairo) — الخط العربي
- [Font Awesome](https://fontawesome.com) — الأيقونات

---

<div align="center">

**صُنع بـ ❤️ للعراق 🇮🇶**

[الموقع](https://matjari.iq) · [الدعم](mailto:support@matjari.iq) · [المساهمة](CONTRIBUTING.md)

</div>
