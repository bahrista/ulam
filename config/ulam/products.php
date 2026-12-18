<?php

/*
|--------------------------------------------------------------------------
| Product Catalog (8 products)
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['en' => ..., 'id' => ...] and are resolved with the tr() helper.
|
*/

return [
    [
        'slug' => 'tuna-saku-steak',
        'name' => 'Tuna Saku, Steak & Poke',
        'category' => 'frozen-tuna',
        'category_label' => [
            'en' => 'Frozen Tuna · Export',
            'id' => 'Tuna Beku · Ekspor',
        ],
        'badge' => [
            'en' => 'Export Signature',
            'id' => 'Unggulan Ekspor',
        ],
        'spec_short' => [
            'en' => 'Handline Frozen · US & Global Export',
            'id' => 'Handline Beku · Ekspor AS & Global',
        ],
        'img' => '/assets/images/Upload/saku.webp',
        'desc' => [
            'en' => 'Sashimi-grade frozen raw handline yellowfin tuna precision-cut into saku blocks, center-cut steaks, and poke cubes. Responsibly sourced with carbon-neutral supply chain commitment for US and international markets.',
            'id' => 'Tuna yellowfin handline mentah beku kelas sashimi yang dipotong presisi menjadi balok saku, steak, dan kubus poke. Diperoleh secara bertanggung jawab dengan komitmen rantai pasok netral karbon untuk pasar AS dan dunia.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Species & Catch',
                    'id' => 'Spesies & Tangkap',
                ],
                'v' => [
                    'en' => 'Indonesian Handline Yellowfin Tuna',
                    'id' => 'Yellowfin Tuna Handline Indonesia',
                ],
            ],
            [
                'k' => [
                    'en' => 'Cut Formats',
                    'id' => 'Format Potongan',
                ],
                'v' => [
                    'en' => 'Saku Blocks, Center-Cut Steaks, Poke Cubes',
                    'id' => 'Saku, Steak, Poke Cubes',
                ],
            ],
            [
                'k' => [
                    'en' => 'Target Markets',
                    'id' => 'Target Pasar',
                ],
                'v' => [
                    'en' => 'United States, Japan, Europe, Premium HoReCa',
                    'id' => 'Amerika Serikat, Jepang, Eropa, HoReCa Premium',
                ],
            ],
            [
                'k' => [
                    'en' => 'Certifications',
                    'id' => 'Sertifikasi',
                ],
                'v' => [
                    'en' => 'BRCGS, HACCP, MSC / IPNLF aligned, Dolphin Safe',
                    'id' => 'BRCGS, HACCP, Selaras MSC / IPNLF, Dolphin Safe',
                ],
            ],
        ],
    ],
    [
        'slug' => 'fillet-tilapia',
        'name' => 'Frozen Tilapia Fillet',
        'category' => 'tilapia',
        'category_label' => [
            'en' => 'Aquaculture · Export & Retail',
            'id' => 'Budidaya · Ekspor & Ritel',
        ],
        'badge' => [
            'en' => '15 Tons/Day Plant',
            'id' => 'Kapasitas 15 Ton/Hari',
        ],
        'spec_short' => [
            'en' => 'Skinless Boneless IQF · Semarang',
            'id' => 'Tanpa Kulit & Duri IQF · Semarang',
        ],
        'img' => '/assets/images/Article/fillet.webp',
        'desc' => [
            'en' => 'Clean-tasting, firm-textured aquaculture tilapia fillets processed at our Semarang facility. Ideal for international retail packs, private label buyers, and high-volume food service kitchens.',
            'id' => 'Fillet tilapia budidaya bertekstur lembut dan rasa bersih yang diolah di fasilitas modern Semarang. Ideal untuk kemasan ritel internasional, private label, maupun dapur food service.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Processing Capacity',
                    'id' => 'Kapasitas Produksi',
                ],
                'v' => [
                    'en' => '15 Tons Raw Material / Day (Semarang)',
                    'id' => '15 Ton Bahan Baku / Hari (Semarang)',
                ],
            ],
            [
                'k' => [
                    'en' => 'Product Form',
                    'id' => 'Bentuk Produk',
                ],
                'v' => [
                    'en' => 'Skinless, Boneless IQF Frozen Fillets',
                    'id' => 'Fillet Beku IQF Tanpa Kulit & Tanpa Duri',
                ],
            ],
            [
                'k' => [
                    'en' => 'Applications',
                    'id' => 'Aplikasi',
                ],
                'v' => [
                    'en' => 'Export Retail, Private Label, HoReCa',
                    'id' => 'Ekspor Ritel, Private Label, HoReCa',
                ],
            ],
            [
                'k' => [
                    'en' => 'Quality Assurance',
                    'id' => 'Jaminan Mutu',
                ],
                'v' => [
                    'en' => 'HACCP, Halal, Full Cold-Chain Traceability',
                    'id' => 'HACCP, Halal, Ketertelusuran Rantai Dingin',
                ],
            ],
        ],
    ],
    [
        'slug' => 'blue-swimming-crabmeat',
        'name' => 'Blue Swimming Crabmeat',
        'category' => 'crabmeat',
        'category_label' => [
            'en' => 'Crabmeat · North America Export',
            'id' => 'Rajungan · Ekspor Amerika Utara',
        ],
        'badge' => [
            'en' => 'Canada & USA Export',
            'id' => 'Ekspor Kanada & AS',
        ],
        'spec_short' => [
            'en' => 'Pasteurized Export Grade · Sidoarjo',
            'id' => 'Pasteurisasi Kelas Ekspor · Sidoarjo',
        ],
        'img' => '/assets/images/Article/crab.webp',
        'desc' => [
            'en' => 'Superior-quality blue swimming crabmeat sourced directly from local Indonesian coastal communities and processed in Sidoarjo, East Java to meet stringent Canadian and US food safety standards.',
            'id' => 'Daging rajungan kualitas unggul yang bersumber langsung dari komunitas nelayan lokal Indonesia dan diolah di Sidoarjo, Jawa Timur sesuai standar ketat pasar Kanada dan AS.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Origin & Plant',
                    'id' => 'Asal & Fasilitas',
                ],
                'v' => [
                    'en' => 'Sidoarjo, East Java (Direct Coastal Sourcing)',
                    'id' => 'Sidoarjo, Jawa Timur (Pengadaan Nelayan Lokal)',
                ],
            ],
            [
                'k' => [
                    'en' => 'Primary Markets',
                    'id' => 'Pasar Utama',
                ],
                'v' => [
                    'en' => 'Canada & United States',
                    'id' => 'Kanada & Amerika Serikat',
                ],
            ],
            [
                'k' => [
                    'en' => 'Product Type',
                    'id' => 'Jenis Produk',
                ],
                'v' => [
                    'en' => 'Pasteurized Blue Swimming Crabmeat',
                    'id' => 'Daging Rajungan Pasteurisasi',
                ],
            ],
            [
                'k' => [
                    'en' => 'Food Safety',
                    'id' => 'Keamanan Pangan',
                ],
                'v' => [
                    'en' => 'Export HACCP & Strict Shell-Free QC',
                    'id' => 'HACCP Ekspor & QC Ketat Bebas Cangkang',
                ],
            ],
        ],
    ],
    [
        'slug' => 'tuna-royale',
        'name' => 'Tuna Royale',
        'category' => 'canned-tuna',
        'category_label' => [
            'en' => 'Canned Tuna · Premium Retail',
            'id' => 'Tuna Kaleng · Ritel Premium',
        ],
        'badge' => [
            'en' => '2026 Premium Launch',
            'id' => 'Peluncuran Premium 2026',
        ],
        'spec_short' => [
            'en' => '307 Can · 180g · 3 Succulent Variants',
            'id' => 'Kaleng 307 · 180g · 3 Varian Pilihan',
        ],
        'img' => '/assets/images/Product/royale.webp',
        'desc' => [
            'en' => 'Our flagship premium canned tuna line crafted with 70% real tuna chunks to appeal to both international and Indonesian palates. Available in Sunflower Oil, Brine, and Chili in Sunflower Oil.',
            'id' => 'Lini tuna kaleng premium terbaru kami dengan 70% potongan daging tuna asli yang memadukan cita rasa internasional dan lokal. Hadir dalam varian Sunflower Oil, Brine, dan Chili in Sunflower Oil.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Packaging Format',
                    'id' => 'Format Kemasan',
                ],
                'v' => [
                    'en' => '307 Can · Net Weight 180g (Retail)',
                    'id' => 'Kaleng 307 · Berat Bersih 180g (Ritel)',
                ],
            ],
            [
                'k' => [
                    'en' => 'Variants',
                    'id' => 'Varian Rasa',
                ],
                'v' => [
                    'en' => 'Chunks in Sunflower Oil, in Brine, with Chili in Sunflower Oil',
                    'id' => 'Chunks in Sunflower Oil, in Brine, with Chili in Sunflower Oil',
                ],
            ],
            [
                'k' => [
                    'en' => 'Key Advantage',
                    'id' => 'Keunggulan Utama',
                ],
                'v' => [
                    'en' => 'Made with 70% Real Tuna, Certified & Fully Traceable',
                    'id' => 'Dibuat dengan 70% Tuna Asli, Tersertifikasi & Tertelusur',
                ],
            ],
            [
                'k' => [
                    'en' => 'OEM / Export',
                    'id' => 'OEM / Ekspor',
                ],
                'v' => [
                    'en' => 'Available for Private Label & International Distribution',
                    'id' => 'Tersedia untuk Private Label & Distribusi Internasional',
                ],
            ],
        ],
    ],
    [
        'slug' => 'frabelle',
        'name' => 'Frabelle Canned Tuna',
        'category' => 'canned-tuna',
        'category_label' => [
            'en' => 'Canned Tuna · Retail',
            'id' => 'Tuna Kaleng · Ritel',
        ],
        'badge' => [
            'en' => 'Real Tuna Chunks',
            'id' => 'Potongan Tuna Asli',
        ],
        'spec_short' => [
            'en' => '307 Can · 180g · Export Quality',
            'id' => 'Kaleng 307 · 180g · Kualitas Ekspor',
        ],
        'img' => '/assets/images/Product/frabelle.webp',
        'desc' => [
            'en' => 'Original export-quality canned tuna with generous real tuna chunks and rich natural flavor suited for both international and Indonesian culinary preferences.',
            'id' => 'Tuna kaleng berkualitas ekspor dengan potongan daging tuna asli dan cita rasa gurih autentik yang cocok untuk selera internasional maupun Indonesia.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Packaging Format',
                    'id' => 'Format Kemasan',
                ],
                'v' => [
                    'en' => '307 Can · Net Weight 180g',
                    'id' => 'Kaleng 307 · Berat Bersih 180g',
                ],
            ],
            [
                'k' => [
                    'en' => 'Texture',
                    'id' => 'Tekstur',
                ],
                'v' => [
                    'en' => 'Real Tuna Chunks, Rich Natural Flavor',
                    'id' => 'Potongan Tuna Asli, Rasa Kaya & Gurih',
                ],
            ],
            [
                'k' => [
                    'en' => 'Processing Facility',
                    'id' => 'Fasilitas Pengolahan',
                ],
                'v' => [
                    'en' => 'Bitung Facility, North Sulawesi',
                    'id' => 'Fasilitas Bitung, Sulawesi Utara',
                ],
            ],
            [
                'k' => [
                    'en' => 'Standards',
                    'id' => 'Standar',
                ],
                'v' => [
                    'en' => 'BRCGS, HACCP, Halal, Kosher, Dolphin Safe',
                    'id' => 'BRCGS, HACCP, Halal, Kosher, Dolphin Safe',
                ],
            ],
        ],
    ],
    [
        'slug' => 'isabella',
        'name' => 'Isabella Canned Tuna',
        'category' => 'canned-tuna',
        'category_label' => [
            'en' => 'Canned Tuna · Best Seller',
            'id' => 'Tuna Kaleng · Terlaris',
        ],
        'badge' => [
            'en' => 'Best Selling Brand',
            'id' => 'Merek Terlaris',
        ],
        'spec_short' => [
            'en' => '307 Can · 180g · 4 Authentic Flavors',
            'id' => 'Kaleng 307 · 180g · 4 Varian Rasa',
        ],
        'img' => '/assets/images/Product/isabella.webp',
        'desc' => [
            'en' => 'Our best-selling everyday canned tuna combining accessible value with rich flavors tailored to Indonesian homes: Sambal Goreng, Saus Woku, in Oil, and with Chili in Oil.',
            'id' => 'Produk tuna kaleng terlaris dengan harga terjangkau dan cita rasa kaya sesuai selera keluarga Indonesia: Sambal Goreng, Saus Woku, in Oil, dan with Chili in Oil.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Packaging Format',
                    'id' => 'Format Kemasan',
                ],
                'v' => [
                    'en' => '307 Can · Net Weight 180g (Retail)',
                    'id' => 'Kaleng 307 · Berat Bersih 180g (Ritel)',
                ],
            ],
            [
                'k' => [
                    'en' => '4 Flavors',
                    'id' => '4 Varian Rasa',
                ],
                'v' => [
                    'en' => 'Sambal Goreng, Saus Woku, Flakes in Oil, Chili in Oil',
                    'id' => 'Sambal Goreng, Saus Woku, Flakes in Oil, Chili in Oil',
                ],
            ],
            [
                'k' => [
                    'en' => 'Usage',
                    'id' => 'Penyajian',
                ],
                'v' => [
                    'en' => 'Ready-to-eat or quick family cooking',
                    'id' => 'Siap santap atau praktis dimasak aneka menu',
                ],
            ],
            [
                'k' => [
                    'en' => 'Availability',
                    'id' => 'Ketersediaan',
                ],
                'v' => [
                    'en' => 'Modern Retail, General Trade & Official Marketplaces',
                    'id' => 'Ritel Modern, General Trade & Toko Resmi Online',
                ],
            ],
        ],
    ],
    [
        'slug' => 'pantai-manado',
        'name' => 'Pantai Manado Food Service',
        'category' => 'food-service',
        'category_label' => [
            'en' => 'Food Service & Regional Retail',
            'id' => 'Food Service & Ritel',
        ],
        'badge' => [
            'en' => 'Food Service 1.7kg',
            'id' => 'Food Service 1,7kg',
        ],
        'spec_short' => [
            'en' => '603 Can (1,705g) & 307 Can (180g)',
            'id' => 'Kaleng 603 (1.705g) & 307 (180g)',
        ],
        'img' => '/assets/images/Product/pantai.webp',
        'desc' => [
            'en' => 'Engineered for commercial kitchens, cafes, bakeries, and catering in high-efficiency 603 cans (1,705g)—plus a beloved 307 retail line celebrating authentic Manado flavors.',
            'id' => 'Dirancang efisien untuk dapur komersial, kafe, bakery, dan katering dalam kemasan kaleng besar 603 (1.705g)—serta varian ritel 307 bercita rasa khas Manado.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Food Service Size',
                    'id' => 'Ukuran Food Service',
                ],
                'v' => [
                    'en' => '603 Can · Net Weight 1,705g (Chunk in Oil / Flakes in Oil)',
                    'id' => 'Kaleng 603 · Berat Bersih 1.705g (Chunk / Flakes in Oil)',
                ],
            ],
            [
                'k' => [
                    'en' => 'Retail Size',
                    'id' => 'Ukuran Ritel',
                ],
                'v' => [
                    'en' => '307 Can · 180g (Sambal Goreng, Saus Woku, Oil, Chili)',
                    'id' => 'Kaleng 307 · 180g (Sambal Goreng, Woku, Oil, Chili)',
                ],
            ],
            [
                'k' => [
                    'en' => 'Ideal For',
                    'id' => 'Ideal Untuk',
                ],
                'v' => [
                    'en' => 'Hotels, Cafes, Catering, Commercial Bakeries',
                    'id' => 'Hotel, Kafe, Katering, Bakery Komersial',
                ],
            ],
            [
                'k' => [
                    'en' => 'Private Label',
                    'id' => 'Private Label',
                ],
                'v' => [
                    'en' => 'Custom 211 / 307 / 603 food service specs available',
                    'id' => 'Tersedia spesifikasi custom 211 / 307 / 603',
                ],
            ],
        ],
    ],
    [
        'slug' => 'pilihan-seafood-nusantara',
        'name' => 'Archipelago Seafood Selection',
        'category' => 'seafood-trading',
        'category_label' => [
            'en' => 'Seafood Trading · Multi-City',
            'id' => 'Perdagangan Seafood · Multi-Kota',
        ],
        'badge' => [
            'en' => 'Fresh & Frozen',
            'id' => 'Segar & Beku',
        ],
        'spec_short' => [
            'en' => 'Crab · Lobster · Octopus · Marine Fish',
            'id' => 'Kepiting · Lobster · Gurita · Ikan Laut',
        ],
        'img' => '/assets/images/Upload/seafood.webp',
        'desc' => [
            'en' => 'Curated marine commodities sourced across the Indonesian archipelago—including fresh crab, lobster, octopus, and whole pelagic fish—delivered via Ulam’s multi-city trading network.',
            'id' => 'Pilihan komoditas laut segar dan beku dari seluruh kepulauan Indonesia—meliputi kepiting, lobster, gurita, dan ikan laut—melalui jaringan distribusi multi-kota Ulam.',
        ],
        'specs' => [
            [
                'k' => [
                    'en' => 'Core Commodities',
                    'id' => 'Komoditas Utama',
                ],
                'v' => [
                    'en' => 'Crab, Lobster, Octopus, Selected Archipelago Fish',
                    'id' => 'Kepiting, Lobster, Gurita, Ikan Pilihan Nusantara',
                ],
            ],
            [
                'k' => [
                    'en' => 'Sourcing Scope',
                    'id' => 'Jangkauan Pengadaan',
                ],
                'v' => [
                    'en' => 'Ulam Nationwide Archipelago Network',
                    'id' => 'Jaringan Perairan Nusantara Ulam',
                ],
            ],
            [
                'k' => [
                    'en' => 'Target Buyers',
                    'id' => 'Target Pembeli',
                ],
                'v' => [
                    'en' => 'Hotels, Fine Dining, Seafood Retailers, Wholesalers',
                    'id' => 'Hotel, Restoran, Peritel Seafood, Grosir',
                ],
            ],
            [
                'k' => [
                    'en' => 'Delivery',
                    'id' => 'Pengiriman',
                ],
                'v' => [
                    'en' => 'Multi-City Indonesian Cold-Chain Network',
                    'id' => 'Jaringan Rantai Dingin Multi-Kota Indonesia',
                ],
            ],
        ],
    ],
];
