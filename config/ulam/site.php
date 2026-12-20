<?php

/*
|--------------------------------------------------------------------------
| Ulam Site Configuration & Asset Registry
|--------------------------------------------------------------------------
|
| Centralized paths for verified local assets under public/assets/ as well
| as official Ulam brand channels, retail partners, and contact details.
|
*/

return [
    'brand' => 'Ulam',
    'tagline' => 'Protein Perairan Nusantara',
    'hashtag' => '#ProteinPerairanNusantara',
    'website' => 'ulam.co.id',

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
        'address' => 'RT.7/RW.3, Senayan, Kebayoran Baru, Jakarta Selatan 12190, Indonesia',
        'email' => 'info@ulam.co.id',
    ],

    'accounts' => [
        'social_handle' => '@proteindariulam',
        'linkedin_name' => 'Ulam Indonesia',
        'ecommerce_name' => 'Ulam Official Store',
    ],

    'offline_retail' => [
        [
            'name' => 'Alfamart',
            'logo' => '/assets/images/Retail/alfamart.svg',
        ],
        [
            'name' => 'Indomaret',
            'logo' => '/assets/images/Retail/indomaret.svg',
        ],
        [
            'name' => 'Super Indo',
            'logo' => '/assets/images/Retail/superindo.svg',
        ],
        [
            'name' => 'Tip Top Supermarket',
            'logo' => '/assets/images/Retail/tiptop.png',
        ],
        [
            'name' => 'Hari-Hari Pasar Swalayan',
            'logo' => '/assets/images/Retail/hari-hari.png',
        ],
        [
            'name' => 'Hypermart',
            'logo' => '/assets/images/Retail/hypermart.svg',
        ],
    ],

    'online_markets' => [
        [
            'name' => 'TikTok Shop',
            'handle' => '@proteindariulam',
            'url' => 'https://www.tiktok.com/@proteindariulam',
        ],
        [
            'name' => 'Shopee',
            'handle' => 'Ulam Official Store',
            'url' => 'https://shopee.co.id',
        ],
        [
            'name' => 'Tokopedia',
            'handle' => 'Ulam Official Store',
            'url' => 'https://www.tokopedia.com',
        ],
    ],

    'marketplaces' => [
        'TikTok Shop',
        'Shopee',
        'Tokopedia',
    ],

    'socials' => [
        'tiktok' => [
            'label' => 'TikTok',
            'handle' => '@proteindariulam',
            'url' => 'https://www.tiktok.com/@proteindariulam',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'handle' => '@proteindariulam',
            'url' => 'https://www.instagram.com/proteindariulam',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'handle' => 'Ulam Indonesia',
            'url' => 'https://www.linkedin.com',
        ],
    ],
];
