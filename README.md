<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel
#  Rahtak | منصة التوصيل الذكية

**Rahtak** هو نظام توصيل متكامل مبني باستخدام **Laravel 10**، يهدف إلى ربط المستخدمين بالمتاجر والمطاعم والمقاهي، مع نظام طلبات متكامل، تتبع مباشر عبر خرائط Google، ولوحتَي تحكم للإدارة والسائقين.

---

##  رابط المشروع
> Local Development  
`http://127.0.0.1:8000`

---

##  مميزات المشروع الرئيسية

###  خدمات المستخدم
-  تسجيل حساب جديد / تسجيل الدخول
-  إدارة الملف الشخصي (الاسم – البريد – الصورة – كلمة المرور)
-  تصفح:
  -  المتاجر
  -  المطاعم
  -  المقاهي
-  عرض المنتجات لكل متجر
-  نظام سلة متكامل:
  - إضافة منتج
  - تعديل الكمية
  - حذف المنتج
-  تنفيذ الطلب (Checkout)
-  تتبع الطلب
-  عرض طلباتي
-  إضافة وإزالة من المفضلة
-  استقبال إشعارات الطلبات
-  عرض موقع الطلب على الخريطة

---

###  خدمات السائق
-  لوحة تحكم خاصة
-  عرض الطلبات المسندة إليه
-  مشاهدة موقع الزبون عبر الخريطة
-  تحديث حالة الطلب:
  - في الطريق
  - تم التوصيل
-  استقبال إشعارات الطلبات الجديدة

---

###  خدمات الإدارة (Admin)
-  لوحة تحكم شاملة
-  إدارة المستخدمين:
  - عرض
  - حذف
-  إدارة المتاجر:
  - إضافة
  - تعديل
  - حذف
-  إدارة المنتجات:
  - إضافة
  - تعديل
  - حذف
-  إدارة الطلبات:
  - قبول الطلب
  - رفض الطلب
  - تعيين سائق
  - تغيير حالة الطلب
-  نظام إشعارات للإدارة

---

###  نظام الخرائط (Google Maps)
-  تحديد موقع المستخدم عند الطلب
-  حفظ الإحداثيات في قاعدة البيانات
-  عرض موقع الطلب داخل بطاقة الطلب
-  تتبع مكان التوصيل

---

##  التقنيات المستخدمة

| التقنية | الوصف |
|----------|--------|
| Laravel 10 | إطار العمل الأساسي |
| PHP 8 | لغة البرمجة |
| MySQL | قاعدة البيانات |
| Bootstrap 5 | الواجهات |
| JavaScript | التفاعل |
| Google Maps API | تحديد المواقع |
| AJAX | التحديثات بدون إعادة تحميل |

---

##  نظام الصلاحيات (Roles)

| الدور | الصلاحيات |
|--------|------------|
| User | الطلب – المفضلة – السلة |
| Driver | توصيل الطلبات |
| Admin | إدارة عامة كاملة |

---

## التثبيت والتشغيل (Installation)

```bash
git clone https://github.com/yaradawa988/Rahtak-Delivery-System.git
cd rahtak
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
