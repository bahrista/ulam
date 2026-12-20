<?php

/*
|--------------------------------------------------------------------------
| Facilities & Offices
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['id' => ..., 'en' => ...] and are resolved with the UlamContent::tr() helper.
|
*/

return [
    [
        'num' => '01',
        'city' => 'Jakarta',
        'region' => 'DKI Jakarta',
        'type' => [
            'id' => 'Kantor Pusat',
            'en' => 'Head Office',
        ],
        'desc' => [
            'id' => 'Kantor pusat Ulam di Senayan, Jakarta Selatan yang melayani koordinasi ritel nasional, mitra HoReCa, dan ekspor.',
            'en' => 'Ulam head office in Senayan, South Jakarta supporting national retail, HoReCa, and export partnerships.',
        ],
    ],
    [
        'num' => '02',
        'city' => 'Bitung',
        'region' => 'Sulawesi Utara',
        'type' => [
            'id' => 'Fasilitas Produksi',
            'en' => 'Production Facility',
        ],
        'desc' => [
            'id' => 'Fasilitas pengalengan tuna berkapasitas 100 ton/hari penghasil Isabella, Frabelle, Tuna Royale, dan precooked loin.',
            'en' => '100 tons/day tuna cannery producing Isabella, Frabelle, Tuna Royale, and precooked skipjack loin.',
        ],
    ],
    [
        'num' => '03',
        'city' => 'Semarang',
        'region' => 'Jawa Tengah',
        'type' => [
            'id' => 'Fasilitas Produksi',
            'en' => 'Production Facility',
        ],
        'desc' => [
            'id' => 'Fasilitas pengolahan fillet tilapia budidaya berkapasitas 15 ton bahan baku/hari tanpa kulit dan tanpa duri.',
            'en' => '15 tons/day aquaculture processing plant for skinless, boneless IQF frozen tilapia fillets.',
        ],
    ],
    [
        'num' => '04',
        'city' => 'Sidoarjo',
        'region' => 'Jawa Timur',
        'type' => [
            'id' => 'Fasilitas Produksi',
            'en' => 'Production Facility',
        ],
        'desc' => [
            'id' => 'Fasilitas daging rajungan pasteurisasi pilihan bermitra langsung dengan nelayan pesisir untuk pasar ekspor.',
            'en' => 'Pasteurized blue swimming crabmeat plant partnering directly with coastal fishermen for export markets.',
        ],
    ],
    [
        'num' => '05',
        'city' => 'Biak',
        'region' => 'Papua',
        'type' => [
            'id' => 'Fasilitas Produksi',
            'en' => 'Production Facility',
        ],
        'desc' => [
            'id' => 'Pusat pengolahan dan pengadaan hasil laut di Indonesia Timur dekat perairan tangkap Pasifik.',
            'en' => 'Eastern Indonesia marine processing and sourcing hub positioned near Pacific fishing grounds.',
        ],
    ],
    [
        'num' => '06',
        'city' => 'Bali',
        'region' => 'Bali',
        'type' => [
            'id' => 'Kantor Regional',
            'en' => 'Regional Office',
        ],
        'desc' => [
            'id' => 'Kantor regional yang memperkuat layanan pasokan bagi mitra perhotelan, restoran, dan kafe kawasan tengah.',
            'en' => 'Regional commercial office supporting hospitality, restaurant, and cafe partners in central Indonesia.',
        ],
    ],
];
