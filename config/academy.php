<?php

/*
| Everything about the academy that changes between environments or that the
| owner will want to edit without touching a template.
*/

return [
    'name' => 'Air Intern Academy',

    // Only set by scripts/static/export.mjs: the address of the static demo.
    'static_url' => env('STATIC_URL'),

    // English has no URL prefix. The others use /bn, /ar and /zh.
    'locales' => [
        'en' => ['label' => 'English', 'html' => 'en', 'dir' => 'ltr'],
        'bn' => ['label' => 'বাংলা', 'html' => 'bn', 'dir' => 'ltr'],
        'ar' => ['label' => 'العربية', 'html' => 'ar', 'dir' => 'rtl'],
        'zh' => ['label' => '中文', 'html' => 'zh-Hans', 'dir' => 'ltr'],
    ],

    // PLACEHOLDERS: replace every value in this block before launch.
    'contact' => [
        'phone' => '[Phone number]',
        'email' => '[Email address]',
        'address' => '[Office address]',
        'whatsapp' => env('ACADEMY_WHATSAPP_URL', 'https://wa.me/'),
        'messenger' => env('ACADEMY_MESSENGER_URL', 'https://m.me/'),
        'facebook' => 'https://www.facebook.com/',
        'youtube' => 'https://www.youtube.com/',
        'instagram' => 'https://www.instagram.com/',
    ],

    // Each simulator runs on its own subdomain. Set 'live' to true to replace
    // the "launching soon" state with a real link.
    'simulators' => [
        'sabre' => ['url' => env('SIM_SABRE_URL', 'https://sabre.example.com'), 'live' => false],
        'amadeus' => ['url' => env('SIM_AMADEUS_URL', 'https://amadeus.example.com'), 'live' => false],
        'galileo' => ['url' => env('SIM_GALILEO_URL', 'https://galileo.example.com'), 'live' => false],
    ],
];
