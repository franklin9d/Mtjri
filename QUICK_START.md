# 🚀 البدء السريع | متجري

## خطوات النشر في 5 دقائق

### 1) متطلبات الخادم
- خادم Ubuntu 22.04 LTS مع 4GB RAM
- نطاق (مثلاً `matjari.iq`) مع DNS Wildcard: `*` و `@` يشيران لـ IP الخادم

### 2) تثبيت Docker (مرة واحدة)
```bash
ssh root@your-server-ip
curl -fsSL https://get.docker.com | sh
apt install -y docker-compose-plugin git
```

### 3) تنزيل وتشغيل Matjari
```bash
# استنساخ Bagisto الرسمي
cd /var/www
git clone https://github.com/bagisto/bagisto.git matjari
cd matjari

# فك ضغط ملفات Matjari فوقه
tar -xzf /path/to/matjari-package.tar.gz --strip-components=1

# تشغيل التثبيت
chmod +x scripts/install.sh
./scripts/install.sh
```

### 4) تعديل الإعدادات
```bash
nano .env
```
عدّل:
```env
APP_URL=https://matjari.iq
MATJARI_MAIN_DOMAIN=matjari.iq
DB_PASSWORD=قويه_جدا_غيرها
```

### 5) اضبط HTTPS عبر Caddy
```bash
cat > Caddyfile << EOF
matjari.iq, *.matjari.iq {
    reverse_proxy nginx:80
}
EOF
```

أضف لـ `docker-compose.yml`:
```yaml
caddy:
  image: caddy:2-alpine
  restart: unless-stopped
  ports:
    - "80:80"
    - "443:443"
  volumes:
    - ./Caddyfile:/etc/caddy/Caddyfile
    - caddy_data:/data
volumes:
  caddy_data:
```

```bash
docker compose up -d
```

### 6) الدخول
- الموقع: `https://matjari.iq`
- لوحة أدمن Matjari: `https://matjari.iq/admin/matjari`
  - البريد: `admin@matjari.iq`
  - السر: `password` (غيّرها فوراً!)

---

## 🆘 استكشاف الأخطاء

| المشكلة | الحل |
|---------|------|
| Container PHP لا يقلع | `docker compose logs php` |
| migrations فشلت | تأكد أن `DB_HOST=mysql` في .env |
| Subdomain لا يعمل | تأكد أن DNS Wildcard `*.domain.com` مضبوط |
| Permissions error | `docker compose exec php chown -R www-data:www-data storage bootstrap/cache` |

---

## 📞 الدعم
- البريد: `support@matjari.iq`
- WhatsApp: `07700000000`
