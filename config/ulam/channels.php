<?php

/*
|--------------------------------------------------------------------------
| Find Our Product - distribution channels
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['en' => ..., 'id' => ...] and are resolved with the tr() helper.
|
*/

return [
    [
        'id' => 'export',
        'label' => [
            'en' => 'Export Partners',
            'id' => 'Mitra Ekspor',
        ],
        'title' => [
            'en' => 'Trusted by Importers & Private-Label Brands in 50+ Countries',
            'id' => 'Dipercaya Importir & Merek Global di 50+ Negara',
        ],
        'desc' => [
            'en' => 'Supplying private-label canned tuna, precooked skipjack loin, handline tuna saku/steak, frozen tilapia fillets, and blue swimming crabmeat to the USA, Canada, Australia, and beyond.',
            'id' => 'Memasok tuna kaleng private label, precooked loin, tuna saku/steak handline, fillet tilapia beku, dan daging rajungan ke AS, Kanada, Australia, dan pasar global lainnya.',
        ],
        'partners' => [
            'Northshore Fine Foods',
            'Coral Bay Imports',
            'Maple Tide Seafood',
            'Southern Reef Foods',
            'Harbor & Co.',
            'Pacific Line Trading',
        ],
        'cta_label' => [
            'en' => 'Request Export Partnership',
            'id' => 'Ajukan Kemitraan Ekspor',
        ],
        'cta_route' => 'partner',
        'cta_params' => [
            'type' => 'overseas-importer',
        ],
    ],
    [
        'id' => 'distributor',
        'label' => [
            'en' => 'Distributors',
            'id' => 'Distributor Lokal',
        ],
        'title' => [
            'en' => 'Nationwide Wholesale & Regional Distribution',
            'id' => 'Jaringan Distributor & Grosir Se-Nusantara',
        ],
        'desc' => [
            'en' => 'Our distributor partners ensure steady availability of Ulam products across major Indonesian islands and emerging regional markets.',
            'id' => 'Jaringan distributor dan grosir memastikan ketersediaan produk Ulam secara merata di berbagai provinsi di Indonesia.',
        ],
        'partners' => [
            'Sumber Laut Mitra Pangan',
            'Nusa Distribusi',
            'Timur Logistik',
            'Sinar Grosir',
            'Pangan Prima',
            'Bahari Niaga',
        ],
        'cta_label' => [
            'en' => 'Apply as a Distributor',
            'id' => 'Daftar Jadi Distributor',
        ],
        'cta_route' => 'partner',
        'cta_params' => [
            'type' => 'distributor',
        ],
    ],
    [
        'id' => 'horeca',
        'label' => [
            'en' => 'Hotel & Restaurant',
            'id' => 'Hotel & Restoran',
        ],
        'title' => [
            'en' => 'Chef-Grade Cuts for Hotels & Fine Dining',
            'id' => 'Potongan Premium untuk Hotel & Restoran',
        ],
        'desc' => [
            'en' => 'Consistent tuna saku, center-cut steaks, tilapia fillets, crabmeat, and fresh archipelago seafood tailored for culinary teams.',
            'id' => 'Tuna saku, steak, fillet tilapia, rajungan, dan seafood Nusantara segar untuk dapur hotel dan restoran yang mengutamakan konsistensi mutu.',
        ],
        'partners' => [
            'Samudra Hotel & Resort',
            'Laut Biru Dining',
            'Harbour Kitchen',
            'Bahari Grill',
            'Teluk Resort',
            'RM Pesisir',
        ],
        'cta_label' => [
            'en' => 'Inquire for HoReCa Supply',
            'id' => 'Hubungi Tim HoReCa',
        ],
        'cta_route' => 'partner',
        'cta_params' => [
            'type' => 'horeca',
        ],
    ],
    [
        'id' => 'foodservice',
        'label' => [
            'en' => 'Cafe & Food Service',
            'id' => 'Kafe & Food Service',
        ],
        'title' => [
            'en' => 'High-Efficiency Packs for Cafes & Catering',
            'id' => 'Kemasan Efisien untuk Kafe & Katering',
        ],
        'desc' => [
            'en' => 'Practical commercial solutions including Pantai Manado 603 cans (1,705g) for bakeries, poke bowls, sushi bars, and central kitchens.',
            'id' => 'Solusi praktis termasuk kemasan besar Pantai Manado 603 (1.705g) untuk kafe, bakery, poke bar, dan dapur katering.',
        ],
        'partners' => [
            'Kopi Dermaga',
            'Poke Nusa',
            'Sushi Karang',
            'Dapur Katering',
            'Bento Laut',
            'Kafe Ombak',
        ],
        'cta_label' => [
            'en' => 'Explore Food Service Line',
            'id' => 'Lihat Produk Food Service',
        ],
        'cta_route' => 'products.show',
        'cta_params' => [
            'slug' => 'pantai-manado',
        ],
    ],
    [
        'id' => 'retail',
        'label' => [
            'en' => 'Modern Retail',
            'id' => 'Ritel Modern',
        ],
        'title' => [
            'en' => 'Available Across Supermarkets & Modern Trade',
            'id' => 'Hadir di Supermarket & Ritel Modern',
        ],
        'desc' => [
            'en' => 'Isabella, Frabelle, Pantai Manado, and upcoming Tuna Royale canned tuna stocked across modern supermarkets and specialty grocers.',
            'id' => 'Produk tuna kaleng Isabella, Frabelle, Pantai Manado, dan Tuna Royale hadir di rak supermarket dan toko ritel modern di berbagai kota.',
        ],
        'partners' => [
            'Segar Mart',
            'Pasar Nusa Supermarket',
            'Kita Market',
            'Toko Bahari',
            'Raya Swalayan',
            'Mart Harian',
        ],
        'cta_label' => [
            'en' => 'Browse Retail Products',
            'id' => 'Lihat Produk Ritel',
        ],
        'cta_route' => 'products.index',
        'cta_params' => [],
    ],
    [
        'id' => 'marketplace',
        'label' => [
            'en' => 'Online Marketplace',
            'id' => 'Marketplace Online',
        ],
        'title' => [
            'en' => 'Official Stores on Indonesia’s Leading Marketplaces',
            'id' => 'Belanja Praktis di Toko Resmi Online',
        ],
        'desc' => [
            'en' => 'Order authentic Ulam consumer products directly from our verified official online stores.',
            'id' => 'Dapatkan produk resmi Ulam dengan mudah melalui toko official kami di marketplace favorit Anda.',
        ],
        'partners' => [
            'Shopee Official',
            'Tokopedia Official',
            'TikTok Shop',
            'Lazada Official',
            'Blibli',
            'GrabMart',
        ],
        'cta_label' => [
            'en' => 'Explore Consumer Brands',
            'id' => 'Lihat Merek Konsumen',
        ],
        'cta_route' => 'products.index',
        'cta_params' => [],
    ],
];
