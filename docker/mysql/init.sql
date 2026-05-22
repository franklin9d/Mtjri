-- ============================================
-- متجري | Matjari - MySQL Initial Setup
-- إعدادات قاعدة البيانات الأولية
-- ============================================

-- التأكد من ترميز UTF-8 للغة العربية
ALTER DATABASE matjari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- إعطاء صلاحيات كاملة للمستخدم
GRANT ALL PRIVILEGES ON matjari.* TO 'matjari'@'%';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION;

-- إعدادات المنطقة الزمنية
SET GLOBAL time_zone = '+03:00';

FLUSH PRIVILEGES;
