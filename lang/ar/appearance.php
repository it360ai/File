<?php

return array (
  'title' => 'المظهر',
  'defaults' => 
  array (
    'site_description' => 'منصة متعددة اللغات للأدوات الرقمية العملية والخدمات التقنية.',
    'footer_description' => 'أدوات تقنية ذكية ضمن منصة واحدة منظمة وآمنة.',
    'copyright' => '© :year IT360AI. جميع الحقوق محفوظة.',
  ),
  'branding' => 
  array (
    'title' => 'الهوية البصرية',
    'description' => 'التحكم باسم الموقع والشعارات والألوان والأبعاد العامة للواجهة.',
    'site_name' => 'اسم الموقع',
    'site_description_ar' => 'وصف الموقع بالعربية',
    'site_description_en' => 'وصف الموقع بالإنجليزية',
    'logo_light' => 'شعار الوضع الفاتح',
    'logo_dark' => 'شعار الوضع الداكن',
    'favicon' => 'أيقونة المتصفح',
    'primary_color' => 'اللون الأساسي',
    'accent_color' => 'اللون المساند',
    'default_appearance' => 'المظهر الافتراضي',
    'container_width' => 'أقصى عرض للمحتوى',
    'border_radius' => 'استدارة زوايا الواجهة',
  ),
  'header' => 
  array (
    'title' => 'الهيدر',
    'description' => 'التحكم بالهيدر العام والعناصر التي تظهر داخله.',
    'enabled' => 'تفعيل الهيدر',
    'sticky' => 'إبقاء الهيدر ظاهراً أثناء التمرير',
    'show_logo' => 'إظهار الشعار',
    'show_nav' => 'إظهار قائمة التنقل الرئيسية',
    'show_account' => 'إظهار إجراءات الحساب',
    'show_language_switcher' => 'إظهار مبدل اللغة',
    'show_appearance_switcher' => 'إظهار مبدل المظهر',
  ),
  'footer' => 
  array (
    'title' => 'الفوتر',
    'description' => 'إدارة محتوى الفوتر وأدوات التحكم التي تظهر داخله.',
    'enabled' => 'تفعيل الفوتر',
    'description_ar' => 'وصف الفوتر بالعربية',
    'description_en' => 'وصف الفوتر بالإنجليزية',
    'copyright_ar' => 'نص الحقوق بالعربية',
    'copyright_en' => 'نص الحقوق بالإنجليزية',
    'show_language' => 'إظهار مبدل اللغة',
    'show_appearance' => 'إظهار مبدل المظهر',
  ),
  'social' => 
  array (
    'title' => 'روابط التواصل',
    'x' => 'رابط X / تويتر',
    'github' => 'رابط GitHub',
    'linkedin' => 'رابط LinkedIn',
  ),
  'modes' => 
  array (
    'light' => 'فاتح',
    'dark' => 'داكن',
    'system' => 'حسب النظام',
  ),
  'switcher' => 
  array (
    'label' => 'المظهر',
    'light' => 'استخدام المظهر الفاتح',
    'dark' => 'استخدام المظهر الداكن',
    'system' => 'استخدام مظهر النظام',
  ),
  'navigation' => 
  array (
    'singular' => 'عنصر تنقل',
    'plural' => 'قائمة التنقل العامة',
    'title_ar' => 'العنوان بالعربية',
    'title_en' => 'العنوان بالإنجليزية',
    'location' => 'مكان الظهور',
    'locations' => 
    array (
      'header' => 'الهيدر',
      'footer' => 'الفوتر',
      'both' => 'الهيدر والفوتر',
    ),
    'url_type' => 'نوع الوجهة',
    'url_types' => 
    array (
      'route' => 'مسار مسمى داخل النظام',
      'internal_path' => 'مسار داخلي',
      'external_url' => 'رابط خارجي',
      'page' => 'صفحة مدارة',
    ),
    'route_name' => 'اسم المسار',
    'url_value' => 'قيمة الوجهة',
    'page_key' => 'الصفحة المدارة',
    'icon' => 'اسم الأيقونة',
    'parent' => 'العنصر الأب',
    'sort_order' => 'ترتيب العرض',
    'is_enabled' => 'مفعل',
    'show_for_guests' => 'ظاهر للزوار',
    'show_for_users' => 'ظاهر للمستخدمين المسجلين',
    'open_in_new_tab' => 'فتح في تبويب جديد',
    'required_permission' => 'التصريح المطلوب',
    'errors' => 
    array (
      'unsafe_destination' => 'الوجهة المحددة غير آمنة أو غير صحيحة.',
      'invalid_permission' => 'التصريح المطلوب المحدد غير موجود.',
      'parent_cycle' => 'لا يمكن وضع عنصر التنقل داخل نفسه أو داخل أحد العناصر التابعة له.',
    ),
    'url_hints' => 
    array (
      'route' => 'أدخل اسم مسار Laravel موجوداً.',
      'internal_path' => 'أدخل مساراً يبدأ بعلامة /.',
      'external_url' => 'أدخل رابط HTTPS كاملاً.',
      'page' => 'أدخل المفتاح الداخلي لصفحة منشورة.',
    ),
  ),
  'homepage' => 
  array (
    'singular' => 'قسم في الصفحة الرئيسية',
    'plural' => 'أقسام الصفحة الرئيسية',
    'title' => 'قسم الصفحة الرئيسية',
    'key' => 'المفتاح الداخلي',
    'type' => 'نوع القسم',
    'types' => 
    array (
      'hero' => 'القسم الرئيسي',
      'content' => 'محتوى',
      'tools' => 'منطقة الأدوات',
      'cta' => 'دعوة لاتخاذ إجراء',
    ),
    'title_ar' => 'العنوان بالعربية',
    'title_en' => 'العنوان بالإنجليزية',
    'description_ar' => 'الوصف بالعربية',
    'description_en' => 'الوصف بالإنجليزية',
    'action_label_ar' => 'نص الإجراء بالعربية',
    'action_label_en' => 'نص الإجراء بالإنجليزية',
    'action_url' => 'وجهة داخلية آمنة للإجراء',
    'sort_order' => 'ترتيب العرض',
    'is_enabled' => 'مفعل',
    'action_url_hint' => 'استخدم مساراً داخلياً آمناً يبدأ بـ / أو رابط قسم يبدأ بـ #.',
    'errors' => 
    array (
      'invalid_type' => 'نوع قسم الصفحة الرئيسية المحدد غير صالح.',
      'invalid_action_url' => 'يجب أن تكون وجهة الزر مساراً داخلياً آمناً أو رابط قسم داخل الصفحة.',
    ),
  ),
  'saved' => 'تم حفظ إعدادات المظهر.',
  'errors' => 
  array (
    'invalid_social_network' => 'شبكة التواصل المحددة غير مدعومة.',
    'invalid_color' => 'أدخل لوناً سداسياً صالحاً من ست خانات.',
    'invalid_mode' => 'وضع المظهر المحدد غير صالح.',
    'invalid_container_width' => 'يجب أن يكون عرض الحاوية بين 960 و1920 بكسل.',
    'invalid_radius' => 'يجب أن يكون تدوير الزوايا بين 0 و32 بكسل.',
    'invalid_social_url' => 'يجب أن تستخدم روابط التواصل عنوان HTTP أو HTTPS صالحاً.',
  ),
);
