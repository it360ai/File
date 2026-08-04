<?php

return array (
  'title' => 'المستخدمون',
  'singular' => 'مستخدم',
  'plural' => 'المستخدمون',
  'create' => 'إنشاء مستخدم',
  'edit' => 'تعديل المستخدم',
  'fields' => 
  array (
    'id' => 'المعرف',
    'name' => 'الاسم الكامل',
    'display_name' => 'الاسم المعروض',
    'username' => 'اسم المستخدم',
    'email' => 'البريد الإلكتروني',
    'email_verified_at' => 'تاريخ توثيق البريد',
    'password' => 'كلمة المرور',
    'password_hint' => 'اترك الحقل فارغاً للإبقاء على كلمة المرور الحالية.',
    'status' => 'حالة الحساب',
    'locale' => 'اللغة',
    'timezone' => 'المنطقة الزمنية',
    'appearance_mode' => 'المظهر',
    'primary_group' => 'المجموعة الأساسية',
    'secondary_groups' => 'المجموعات الإضافية',
    'is_admin' => 'صلاحية الإدارة الطارئة',
    'last_login_at' => 'آخر تسجيل دخول',
    'created_at' => 'تاريخ التسجيل',
    'avatar' => 'الصورة الشخصية',
  ),
  'status' => 
  array (
    'active' => 'نشط',
    'disabled' => 'معطل',
    'pending' => 'بانتظار التوثيق',
  ),
  'actions' => 
  array (
    'verify_email' => 'اعتبار البريد موثقاً',
    'disable' => 'تعطيل الحساب',
    'activate' => 'تفعيل الحساب',
  ),
  'messages' => 
  array (
    'cannot_delete_self' => 'لا يمكنك حذف حسابك الإداري الحالي.',
  ),
  'errors' => [
    'invalid_status' => 'حالة الحساب المحددة غير صحيحة.',
    'invalid_timezone' => 'المنطقة الزمنية المحددة غير صحيحة.',
    'guest_primary_group' => 'لا يمكن تعيين مجموعة الزوار كمجموعة أساسية لمستخدم مسجل.',
  ],
);
