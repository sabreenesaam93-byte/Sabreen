# نظام تسجيل حضور الامتحانات

نظام بسيط لتسجيل حضور الطلاب للامتحانات، مبني بـ HTML + CSS + PHP + MySQL (XAMPP).

## الملفات
- `index.php` — صفحة تسجيل حضور الطالب
- `login.php` — دخول المدير
- `admin.php` — لوحة تحكم المدير (عرض وبحث في السجلات)
- `logout.php` — تسجيل خروج المدير
- `config.php` — إعدادات الاتصال بقاعدة البيانات
- `style.css` — التنسيق
- `database.sql` — بنية قاعدة البيانات

## طريقة التشغيل على XAMPP
1. شغّل **Apache** و **MySQL** من لوحة تحكم XAMPP
2. افتح **phpMyAdmin** (عادة على `http://localhost/phpmyadmin`)
3. من تبويب **Import**، ارفع ملف `database.sql` — هذا هينشئ قاعدة البيانات والجدول تلقائياً
4. انسخ مجلد المشروع بالكامل إلى مجلد `htdocs` بتاع XAMPP (عادة `C:\xampp\htdocs\attendance-system`)
5. افتح المتصفح على: `http://localhost/attendance-system/`
6. صفحة تسجيل الطالب هي الصفحة الرئيسية، وصفحة المدير على `http://localhost/attendance-system/login.php`

## بيانات دخول المدير الافتراضية
- اسم المستخدم: `admin`
- كلمة المرور: `admin123`

**مهم:** غيّر بيانات الدخول دي في ملف `login.php` قبل ما ترفع المشروع لأي مكان عام.

## رفعه على GitHub
```
cd attendance-system
git init
git add .
git commit -m "أول رفعة للمشروع"
git remote add origin https://github.com/username/repo-name.git
git branch -M main
git push -u origin main
```
