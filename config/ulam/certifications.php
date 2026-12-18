<?php

/*
|--------------------------------------------------------------------------
| Certifications & Memberships
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['en' => ..., 'id' => ...] and are resolved with the tr() helper.
|
*/

return [
    [
        'code' => 'MSC',
        'name' => 'Marine Stewardship Council',
        'logo' => '/assets/images/Certifications/msc.png',
        'group' => [
            'en' => 'Sustainability',
            'id' => 'Keberlanjutan',
        ],
        'desc' => [
            'en' => 'Global benchmark for sustainable wild-capture fisheries and chain-of-custody traceability.',
            'id' => 'Standar global untuk perikanan tangkap berkelanjutan dan ketertelusuran rantai pasok.',
        ],
    ],
    [
        'code' => 'Dolphin Safe',
        'name' => 'Earth Island Institute',
        'logo' => '/assets/images/Certifications/dolphin-safe.png',
        'group' => [
            'en' => 'Sustainability',
            'id' => 'Keberlanjutan',
        ],
        'desc' => [
            'en' => 'Verifies tuna harvesting methods that protect dolphins and non-target marine wildlife.',
            'id' => 'Menjamin tuna ditangkap tanpa membahayakan lumba-lumba dan satwa laut lainnya.',
        ],
    ],
    [
        'code' => 'IPNLF',
        'name' => 'International Pole & Line Foundation',
        'logo' => '/assets/images/Certifications/ipnlf.png',
        'group' => [
            'en' => 'Membership',
            'id' => 'Keanggotaan',
        ],
        'desc' => [
            'en' => 'Advocating responsible one-by-one tuna fisheries and thriving coastal livelihoods.',
            'id' => 'Mendukung perikanan tuna one-by-one yang ramah lingkungan dan menyejahterakan nelayan.',
        ],
    ],
    [
        'code' => 'Indonesian Tuna',
        'name' => 'Sustainable by Tradition',
        'logo' => '/assets/images/Certifications/indonesian-tuna.png',
        'group' => [
            'en' => 'Membership',
            'id' => 'Keanggotaan',
        ],
        'desc' => [
            'en' => 'Promoting Indonesia’s heritage one-by-one handline and pole-and-line tuna globally.',
            'id' => 'Mempromosikan tuna Indonesia hasil tangkapan one-by-one berkelanjutan ke pasar dunia.',
        ],
    ],
    [
        'code' => 'BRCGS',
        'name' => 'Food Safety Certified',
        'logo' => '/assets/images/Certifications/BRCGS.jpg',
        'group' => [
            'en' => 'Food Safety',
            'id' => 'Keamanan Pangan',
        ],
        'desc' => [
            'en' => 'Internationally recognized retail food safety and manufacturing excellence standard.',
            'id' => 'Standar global keamanan dan mutu pangan yang diakui peritel internasional.',
        ],
    ],
    [
        'code' => 'HACCP',
        'name' => 'Hazard Analysis & Critical Control Point',
        'logo' => '/assets/images/Certifications/HACCP.avif',
        'group' => [
            'en' => 'Food Safety',
            'id' => 'Keamanan Pangan',
        ],
        'desc' => [
            'en' => 'Preventive systematic food safety management across every critical processing point.',
            'id' => 'Sistem pengendalian bahaya pada setiap titik kritis proses produksi pangan.',
        ],
    ],
    [
        'code' => 'Halal',
        'name' => 'Halal Certified',
        'logo' => '/assets/images/Certifications/halal.jpg',
        'group' => [
            'en' => 'Product Certification',
            'id' => 'Sertifikasi Produk',
        ],
        'desc' => [
            'en' => 'Verified halal ingredients and processing integrity for domestic and international Muslim consumers.',
            'id' => 'Kehalalan bahan dan proses produksi terjamin bagi konsumen Muslim domestik dan global.',
        ],
    ],
    [
        'code' => 'Kosher',
        'name' => 'Orthodox Union (OU)',
        'logo' => '/assets/images/Certifications/kosher.png',
        'group' => [
            'en' => 'Product Certification',
            'id' => 'Sertifikasi Produk',
        ],
        'desc' => [
            'en' => 'Meets strict Orthodox Union kosher certification standards for global export markets.',
            'id' => 'Memenuhi persyaratan kosher Orthodox Union untuk menjangkau pasar internasional.',
        ],
    ],
    [
        'code' => 'Sedex',
        'name' => 'Supplier Ethical Data Exchange',
        'logo' => '/assets/images/Certifications/sedex.png',
        'group' => [
            'en' => 'Ethical Trade',
            'id' => 'Etika Bisnis',
        ],
        'desc' => [
            'en' => 'Commitment to transparent, ethical labor standards and responsible supply chain governance.',
            'id' => 'Keanggotaan untuk praktik kerja dan rantai pasok yang etis serta transparan.',
        ],
    ],
    [
        'code' => 'PROPER',
        'name' => 'Environmental Performance Rating',
        'logo' => '/assets/images/Certifications/proper.png',
        'group' => [
            'en' => 'Environment',
            'id' => 'Lingkungan',
        ],
        'desc' => [
            'en' => 'Indonesian government environmental compliance and stewardship rating program.',
            'id' => 'Program penilaian pemerintah atas kinerja perusahaan dalam pengelolaan lingkungan hidup.',
        ],
    ],
];
