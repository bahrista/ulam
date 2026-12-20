<?php

/*
|--------------------------------------------------------------------------
| Distribution Channels (Offline Retail, Online Market & B2B)
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['id' => ..., 'en' => ...] and are resolved with the UlamContent::tr() helper.
|
*/

return [
    [
        'id' => 'offline',
        'label' => [
            'id' => 'Offline Retail',
            'en' => 'Offline Retail',
        ],
        'title' => [
            'id' => 'Dekat dengan Ulamara di Minimarket & Supermarket',
            'en' => 'Easy to Find at Minimarkets & Supermarkets',
        ],
        'desc' => [
            'id' => 'Belanja tuna kaleng Isabella, Frabelle, dan Tuna Royale langsung saat belanja harian di Alfamart, Indomaret, serta jaringan supermarket terdekat.',
            'en' => 'Pick up Isabella, Frabelle, and Tuna Royale canned tuna on your daily grocery run at Alfamart, Indomaret, and major supermarkets.',
        ],
        'partners' => [
            'Alfamart',
            'Indomaret',
            'Superindo',
            'Tip Top',
            'Hari-Hari',
            'Hypermart',
        ],
        'cta_label' => [
            'id' => 'Lihat Katalog Produk',
            'en' => 'Browse Product Catalog',
        ],
        'cta_route' => 'products.index',
        'cta_params' => [],
    ],
    [
        'id' => 'online',
        'label' => [
            'id' => 'Online Market',
            'en' => 'Online Market',
        ],
        'title' => [
            'id' => 'Praktis Pesan dari Ulam Official Store',
            'en' => 'Shop Easily at Ulam Official Store',
        ],
        'desc' => [
            'id' => 'Stok protein ikan di rumah tanpa repot keluar. Pesan langsung melalui TikTok Shop @proteindariulam, Shopee, dan Tokopedia.',
            'en' => 'Keep your pantry stocked without leaving home. Order directly from TikTok Shop @proteindariulam, Shopee, and Tokopedia.',
        ],
        'partners' => [
            'TikTok Shop (@proteindariulam)',
            'Shopee (Ulam Official Store)',
            'Tokopedia (Ulam Official Store)',
        ],
        'cta_label' => [
            'id' => 'Lihat Produk Tuna Kaleng',
            'en' => 'Explore Canned Tuna',
        ],
        'cta_route' => 'products.index',
        'cta_params' => [
            'category' => 'canned-tuna',
        ],
    ],
    [
        'id' => 'horeca',
        'label' => [
            'id' => 'HoReCa & Kemitraan B2B',
            'en' => 'HoReCa & B2B Partnership',
        ],
        'title' => [
            'id' => 'Pasokan Protein Perairan Stabil untuk Mitra Bisnis',
            'en' => 'Reliable Seafood Supply for Business Partners',
        ],
        'desc' => [
            'id' => 'Kami melayani kebutuhan hotel, restoran, kafe, katering, distributor, hingga private label dengan standar mutu terjaga dan dokumen sertifikasi lengkap.',
            'en' => 'We support hotels, restaurants, cafes, catering, distributors, and private-label brands with consistent quality and full certification.',
        ],
        'partners' => [
            'Hotel & Resort',
            'Restoran & Fine Dining',
            'Kafe & Katering',
            'Distributor Regional',
            'Ritel Modern',
            'Private Label / OEM',
        ],
        'cta_label' => [
            'id' => 'Ajukan Kemitraan B2B',
            'en' => 'Start B2B Inquiry',
        ],
        'cta_route' => 'partner',
        'cta_params' => [
            'type' => 'horeca',
        ],
    ],
];
