# UCAS Laravel API Project

## وصف المشروع  
هذا المشروع عبارة عن API باستخدام Laravel، قمت من خلاله بالاتصال بـ API خارجية خاصة بالجامعة لجلب بيانات الطالب والجدول الدراسي وتخزينها في قاعدة البيانات.

---

## الوظائف الرئيسية  

### تسجيل الدخول  
POST /api/ucas/login  
يتم إرسال username و password، ثم يتم تخزين رقم الطالب والاسم و token في جدول students.

---

### جلب الجدول  
POST /api/ucas/get-table  
يتم إرسال student_number، ثم يتم جلب الجدول الدراسي من API الخارجية وتخزينه في جدول schedules.

---

### عرض البيانات  
GET /api/ucas/student-table/{studentNumber}  
عرض بيانات الطالب مع الجدول المخزن في قاعدة البيانات.

---

## التقنيات المستخدمة  
- Laravel  
- MySQL  
- Postman  

---

## تشغيل المشروع  
php artisan serve
