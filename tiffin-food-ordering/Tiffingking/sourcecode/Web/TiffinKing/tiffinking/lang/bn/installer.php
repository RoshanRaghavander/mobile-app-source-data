<?php


return [
    'title' => 'টিফিংকিং ইনস্টলার',
    'next'  => 'পরবর্তী ধাপ',
    'welcome' => [
        'templateTitle' => 'স্বাগতম',
        'title'         => 'টিফিংকিং ইনস্টলার',
        'message'       => 'সহজ ইনস্টলেশন এবং সেটআপ উইজার্ড।',
        'next'          => 'প্রয়োজনীয়তা পরীক্ষা করুন',
    ],
    'requirement' => [
        'templateTitle' => 'ধাপ ১ | সার্ভার প্রয়োজনীয়তা',
        'title'         => 'সার্ভার প্রয়োজনীয়তা',
        'next'          => 'অনুমতি পরীক্ষা করুন',
        'version'       => 'সংস্করণ',
        'required'      => 'প্রয়োজনীয়'
    ],
    'permission' => [
        'templateTitle'       => 'ধাপ ২ | অনুমতিসমূহ',
        'title'               => 'অনুমতিসমূহ',
        'next'                => 'লাইসেন্স সেটআপ',
        'permission_checking' => 'অনুমতি যাচাই করা হচ্ছে'
    ],
    'license' => [
        'templateTitle'       => 'ধাপ ৩ | লাইসেন্স',
        'title'               => 'লাইসেন্স সেটআপ',
        'next'                => 'সাইট সেটআপ',
        'active_process'      => 'সক্রিয় প্রক্রিয়া',
        'label'               => [
            'license_key' => 'লাইসেন্স কী'
        ]
    ],
    'site'     => [
        'templateTitle' => 'ধাপ ৪ | সাইট সেটআপ',
        'title'         => 'সাইট সেটআপ',
        'next'          => 'ডাটাবেজ সেটআপ',
        'label'         => [
            'app_name' => 'অ্যাপ নাম',
            'app_url'  => 'অ্যাপ ইউআরএল',
        ]
    ],
    'database' => [
        'templateTitle' => 'ধাপ ৫ | ডাটাবেজ সেটআপ',
        'title'         => 'ডাটাবেজ সেটআপ',
        'next'          => 'চূড়ান্ত সেটআপ',
        'fail_message'  => 'ডাটাবেজে সংযোগ করা সম্ভব হয়নি।',
        'label'         => [
            'database_connection' => 'ডাটাবেজ সংযোগ',
            'database_host'       => 'ডাটাবেজ হোস্ট',
            'database_port'       => 'ডাটাবেজ পোর্ট',
            'database_name'       => 'ডাটাবেজ নাম',
            'database_username'   => 'ডাটাবেজ ব্যবহারকারী নাম',
            'database_password'   => 'ডাটাবেজ পাসওয়ার্ড',
        ]
    ],
    'final'    => [
        'templateTitle'   => 'ধাপ ৬ | চূড়ান্ত সেটআপ',
        'title'           => 'চূড়ান্ত সেটআপ',
        'success_message' => 'অ্যাপ্লিকেশন সফলভাবে ইনস্টল হয়েছে।',
        'login_info'      => 'লগইন তথ্য',
        'email'           => 'ইমেইল',
        'password'        => 'পাসওয়ার্ড',
        'email_info'      => 'admin@example.com',
        'password_info'   => '১২৩৪৫৬',
        'next'            => 'সমাপ্ত করুন',
    ],
    'installed' => [
        'success_log_message' => 'টিফিংকিং ইনস্টলার সফলভাবে ইনস্টল হয়েছে ',
        'update_log_message'  => 'টিফিংকিং ইনস্টলার সফলভাবে আপডেট হয়েছে ',
    ],
];
