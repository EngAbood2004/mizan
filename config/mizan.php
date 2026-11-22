<?php

return [
    // Symbol shown in front of every amount.
    'currency' => env('MIZAN_CURRENCY', '$'),

    // Supported interface languages. Each one has a lang/<code>.json file
    // (English uses the keys themselves). Add a language by adding a row here
    // and a JSON file with the same keys.
    'locales' => [
        'en' => ['name' => 'English', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'dir' => 'rtl'],
        'fr' => ['name' => 'Français', 'dir' => 'ltr'],
        'es' => ['name' => 'Español', 'dir' => 'ltr'],
        'de' => ['name' => 'Deutsch', 'dir' => 'ltr'],
        'it' => ['name' => 'Italiano', 'dir' => 'ltr'],
        'pt' => ['name' => 'Português', 'dir' => 'ltr'],
        'tr' => ['name' => 'Türkçe', 'dir' => 'ltr'],
        'ru' => ['name' => 'Русский', 'dir' => 'ltr'],
        'zh_CN' => ['name' => '简体中文', 'dir' => 'ltr'],
        'ja' => ['name' => '日本語', 'dir' => 'ltr'],
        'ur' => ['name' => 'اردو', 'dir' => 'rtl'],
    ],
];
