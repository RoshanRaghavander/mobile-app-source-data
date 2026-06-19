<?php


return [
    'title' => 'مثبّت Tiffinking',
    'next'  => 'الخطوة التالية',
    'welcome' => [
        'templateTitle' => 'مرحباً',
        'title'         => 'مثبّت Tiffinking',
        'message'       => 'معالج التثبيت والإعداد السهل.',
        'next'          => 'تحقق من المتطلبات',
    ],
    'requirement' => [
        'templateTitle' => 'الخطوة 1 | متطلبات الخادم',
        'title'         => 'متطلبات الخادم',
        'next'          => 'تحقق من الأذونات',
        'version'       => 'الإصدار',
        'required'      => 'مطلوب'
    ],
    'permission' => [
        'templateTitle'       => 'الخطوة 2 | الأذونات',
        'title'               => 'الأذونات',
        'next'                => 'إعداد الترخيص',
        'permission_checking' => 'التحقق من الأذونات'
    ],
    'license' => [
        'templateTitle'       => 'الخطوة 3 | الترخيص',
        'title'               => 'إعداد الترخيص',
        'next'                => 'إعداد الموقع',
        'active_process'      => 'عملية التفعيل',
        'label'               => [
            'license_key' => 'مفتاح الترخيص'
        ]
    ],
    'site'     => [
        'templateTitle' => 'الخطوة 4 | إعداد الموقع',
        'title'         => 'إعداد الموقع',
        'next'          => 'إعداد قاعدة البيانات',
        'label'         => [
            'app_name' => 'اسم التطبيق',
            'app_url'  => 'رابط التطبيق',
        ]
    ],
    'database' => [
        'templateTitle' => 'الخطوة 5 | إعداد قاعدة البيانات',
        'title'         => 'إعداد قاعدة البيانات',
        'next'          => 'الإعداد النهائي',
        'fail_message'  => 'تعذر الاتصال بقاعدة البيانات.',
        'label'         => [
            'database_connection' => 'اتصال قاعدة البيانات',
            'database_host'       => 'مضيف قاعدة البيانات',
            'database_port'       => 'منفذ قاعدة البيانات',
            'database_name'       => 'اسم قاعدة البيانات',
            'database_username'   => 'اسم مستخدم قاعدة البيانات',
            'database_password'   => 'كلمة مرور قاعدة البيانات',
        ]
    ],
    'final'    => [
        'templateTitle'   => 'الخطوة 6 | الإعداد النهائي',
        'title'           => 'الإعداد النهائي',
        'success_message' => 'تم تثبيت التطبيق بنجاح.',
        'login_info'      => 'معلومات تسجيل الدخول',
        'email'           => 'البريد الإلكتروني',
        'password'        => 'كلمة المرور',
        'email_info'      => 'admin@example.com',
        'password_info'   => '123456',
        'next'            => 'إنهاء',
    ],
    'installed' => [
        'success_log_message' => 'تم تثبيت Tiffinking بنجاح في ',
        'update_log_message'  => 'تم تحديث Tiffinking بنجاح في ',
    ],
];

