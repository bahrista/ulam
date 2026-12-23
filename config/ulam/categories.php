<?php

/*
|--------------------------------------------------------------------------
| Product Categories (Multi-Category Taxonomy)
|--------------------------------------------------------------------------
|
| Each product in config/ulam/products.php can belong to one or more
| categories listed here. Used for filtering, sorting, and category pills.
|
*/

return [
    'canned-tuna' => [
        'label' => [
            'id' => 'Tuna Kaleng',
            'en' => 'Canned Tuna',
        ],
        'home_filter' => true,
    ],
    'demersal' => [
        'label' => [
            'id' => 'Ikan Demersal',
            'en' => 'Demersal Fish',
        ],
        'home_filter' => true,
    ],
    'pelagic' => [
        'label' => [
            'id' => 'Ikan Pelagis',
            'en' => 'Pelagic Fish',
        ],
        'home_filter' => true,
    ],
    'freshwater' => [
        'label' => [
            'id' => 'Ikan Air Tawar & Payau',
            'en' => 'Freshwater & Brackish',
        ],
        'home_filter' => true,
    ],
    'frozen-seafood' => [
        'label' => [
            'id' => 'Ikan & Seafood Beku',
            'en' => 'Frozen Fish & Seafood',
        ],
        'home_filter' => true,
    ],
    'frozen-tuna' => [
        'label' => [
            'id' => 'Tuna Beku',
            'en' => 'Frozen Tuna',
        ],
        'home_filter' => true,
    ],
    'tilapia' => [
        'label' => [
            'id' => 'Fillet Tilapia',
            'en' => 'Tilapia Fillet',
        ],
        'home_filter' => true,
    ],
    'crabmeat' => [
        'label' => [
            'id' => 'Daging Rajungan',
            'en' => 'Crabmeat',
        ],
        'home_filter' => true,
    ],
    'seafood-trading' => [
        'label' => [
            'id' => 'Hasil Laut & Seafood',
            'en' => 'Marine & Seafood',
        ],
        'home_filter' => false,
    ],
    'food-service' => [
        'label' => [
            'id' => 'Food Service',
            'en' => 'Food Service',
        ],
        'home_filter' => true,
    ],
];
