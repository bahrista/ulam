<?php

/*
|--------------------------------------------------------------------------
| Ulam Site Configuration & Asset Registry
|--------------------------------------------------------------------------
|
| Centralized paths for verified local assets under public/assets/ as well
| as corporate contact details, marketplaces, and social channels.
|
*/

return [
    'brand' => 'Ulam',

    'assets' => [
        'logo_light' => '/assets/logo/ulam-logo.svg',
        'logo_dark' => '/assets/logo/ulam-logo-white.svg',
        'hero_ocean' => '/assets/images/Upload/hero-banner.jpg',
        'food_hero' => '/assets/images/Upload/food-hero.webp',
        'ocean' => '/assets/images/Upload/ocean.webp',
        'underwater' => '/assets/images/Upload/underwater.webp',
        'tuna_plate' => '/assets/images/Upload/tuna-plate.webp',
    ],

    'contact' => [
        'address' => 'RT.7/RW.3, Senayan, Kebayoran Baru, South Jakarta City, Jakarta 12190, Indonesia',
        'email' => 'info@ulam.id',
    ],

    'marketplaces' => [
        'Shopee',
        'Tokopedia',
        'TikTok Shop',
        'Lazada',
    ],

    'socials' => [
        'linkedin' => [
            'label' => 'LinkedIn',
            'param' => 'linkedin',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'param' => 'instagram',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'param' => 'facebook',
        ],
        'youtube' => [
            'label' => 'YouTube',
            'param' => 'youtube',
        ],
    ],
];
