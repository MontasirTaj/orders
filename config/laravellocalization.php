<?php

return [
    // Define supported locales (must include app default locale)
    'supportedLocales' => [
        'ar' => [
            'name' => 'Arabic',
            'script' => 'Arab',
            'native' => 'العربية',
            'regional' => 'ar_SA',
        ],
        'en' => [
            'name' => 'English',
            'script' => 'Latn',
            'native' => 'English',
            'regional' => 'en_GB',
        ],
    ],

    // Use the browser Accept-Language header when no locale is set
    'useAcceptLanguageHeader' => true,

    // Hide default locale in URL if true (keep visible for clarity)
    'hideDefaultLocaleInURL' => false,

    // Optional ordering
    'localesOrder' => ['ar', 'en'],

    // Key used by the package
    'localeKey' => 'locale',
];
