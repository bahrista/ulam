<?php

/*
|--------------------------------------------------------------------------
| Product Catalog (8 products — Phase 1 Canned Tuna Heroes first)
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['id' => ..., 'en' => ...] and are resolved with the UlamContent::tr() helper.
|
*/

return [
    [
        'slug' => 'isabella',
        'tier' => 'hero',
        'name' => 'Isabella',
        'subtitle' => [
            'id' => 'Isabella dari Ulam · Tuna Kaleng',
            'en' => 'Isabella by Ulam · Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'category_label' => [
            'id' => 'Tuna Kaleng · Cita Rasa Lokal',
            'en' => 'Canned Tuna · Local Flavor',
        ],
        'badge' => [
            'id' => '★ Cita Rasa Lokal',
            'en' => '★ Local Flavor Hero',
        ],
        'spec_short' => [
            'id' => 'Kaleng 307 · 180g · 4 Varian Rasa Indonesia',
            'en' => '307 Can · 180g · 4 Indonesian Flavors',
        ],
        'img' => '/assets/images/Product/isabella.webp',
        'desc' => [
            'id' => 'Isabella dari Ulam adalah andalan harian Ulamara yang praktis dan cocok di lidah Keluarga Indonesia. Tersedia dalam varian Sambal Goreng, Saus Woku, Cabe dalam Minyak, dan Minyak Nabati—tinggal buka, tumis sebentar, langsung jadi lauk favorit Si Kecil.',
            'en' => 'Isabella by Ulam is an everyday pantry hero crafted for Indonesian family palates. Available in Sambal Goreng, Saus Woku, Chili in Oil, and Vegetable Oil—ready to heat, toss, or serve in minutes.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Format Kemasan', 'en' => 'Packaging Format'],
                'v' => ['id' => 'Kaleng 307 · Berat Bersih 180g (Ritel)', 'en' => '307 Can · Net Weight 180g (Retail)'],
            ],
            [
                'k' => ['id' => '4 Varian Rasa', 'en' => '4 Flavors'],
                'v' => ['id' => 'Sambal Goreng, Saus Woku, Cabe dalam Minyak, Minyak Nabati', 'en' => 'Sambal Goreng, Saus Woku, Chili in Oil, Vegetable Oil'],
            ],
            [
                'k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'],
                'v' => ['id' => 'Lauk harian praktis, nasi goreng, isian roti & bekal Si Kecil', 'en' => 'Quick daily meals, fried rice, sandwiches & kids’ lunchboxes'],
            ],
            [
                'k' => ['id' => 'Tempat Beli', 'en' => 'Where to Buy'],
                'v' => ['id' => 'Alfamart, Indomaret, Supermarket & Ulam Official Store', 'en' => 'Alfamart, Indomaret, Supermarkets & Ulam Official Store'],
            ],
        ],
    ],
    [
        'slug' => 'frabelle',
        'tier' => 'hero',
        'name' => 'Frabelle',
        'subtitle' => [
            'id' => 'Frabelle dari Ulam · Tuna Kaleng',
            'en' => 'Frabelle by Ulam · Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'category_label' => [
            'id' => 'Tuna Kaleng · Ekonomis & Gurih',
            'en' => 'Canned Tuna · Value & Savory',
        ],
        'badge' => [
            'id' => 'BPOM & Halal',
            'en' => 'BPOM & Halal',
        ],
        'spec_short' => [
            'id' => 'Kaleng 307 · 180g · Potongan Tuna Asli',
            'en' => '307 Can · 180g · Real Tuna Chunks',
        ],
        'img' => '/assets/images/Product/frabelle.webp',
        'desc' => [
            'id' => 'Frabelle dari Ulam menghadirkan potongan ikan tuna dalam minyak yang gurih, ekonomis, dan serbaguna untuk aneka resep harian Ulamara. Terdaftar BPOM dan tersertifikasi Halal sehingga tenang disajikan untuk seluruh Keluarga Indonesia.',
            'en' => 'Frabelle by Ulam brings savory, budget-friendly real tuna chunks in oil—versatile for everyday cooking, BPOM-registered, and Halal-certified for peace of mind.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Format Kemasan', 'en' => 'Packaging Format'],
                'v' => ['id' => 'Kaleng 307 · Berat Bersih 180g', 'en' => '307 Can · Net Weight 180g'],
            ],
            [
                'k' => ['id' => 'Tekstur & Rasa', 'en' => 'Texture & Taste'],
                'v' => ['id' => 'Potongan Tuna Asli dalam Minyak, Gurih Alami', 'en' => 'Real Tuna Chunks in Oil, Rich Natural Flavor'],
            ],
            [
                'k' => ['id' => 'Fasilitas Pengolahan', 'en' => 'Processing Facility'],
                'v' => ['id' => 'Fasilitas Pengalengan Bitung, Sulawesi Utara', 'en' => 'Bitung Canning Facility, North Sulawesi'],
            ],
            [
                'k' => ['id' => 'Sertifikasi & Jaminan', 'en' => 'Certifications'],
                'v' => ['id' => 'BPOM, Halal, HACCP, BRC Food, Dolphin Safe', 'en' => 'BPOM, Halal, HACCP, BRC Food, Dolphin Safe'],
            ],
        ],
    ],
    [
        'slug' => 'tuna-royale',
        'tier' => 'hero',
        'name' => 'Tuna Royale',
        'subtitle' => [
            'id' => 'Tuna Royale dari Ulam · Tuna Kaleng Premium',
            'en' => 'Tuna Royale by Ulam · Premium Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'category_label' => [
            'id' => 'Tuna Kaleng · 70% Tuna Asli',
            'en' => 'Canned Tuna · 70% Real Tuna',
        ],
        'badge' => [
            'id' => '★ 70% Tuna Asli · BRC Food',
            'en' => '★ 70% Real Tuna · BRC Food',
        ],
        'spec_short' => [
            'id' => 'Kaleng 307 · 180g · Sunflower Oil, Brine, Chili',
            'en' => '307 Can · 180g · Sunflower Oil, Brine, Chili',
        ],
        'img' => '/assets/images/Product/royale.webp',
        'desc' => [
            'id' => 'Tuna Royale dari Ulam dibuat dengan 70% potongan daging tuna asli yang lembut dan padat protein—pintu masuk praktis untuk menikmati tuna berstandar BRC Food di rumah. Tersedia dalam varian Sunflower Oil, Brine, dan Chili in Sunflower Oil.',
            'en' => 'Tuna Royale by Ulam features 70% real tuna chunks crafted for BRC Food-grade quality at home. Available in Sunflower Oil, Brine, and Chili in Sunflower Oil.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Format Kemasan', 'en' => 'Packaging Format'],
                'v' => ['id' => 'Kaleng 307 · Berat Bersih 180g', 'en' => '307 Can · Net Weight 180g'],
            ],
            [
                'k' => ['id' => 'Varian Pilihan', 'en' => 'Variants'],
                'v' => ['id' => 'Sunflower Oil, Brine, Chili in Sunflower Oil', 'en' => 'Sunflower Oil, Brine, Chili in Sunflower Oil'],
            ],
            [
                'k' => ['id' => 'Keunggulan Utama', 'en' => 'Key Advantage'],
                'v' => ['id' => '70% Daging Tuna Asli, Tersertifikasi BRC Food & Tertelusur', 'en' => '70% Real Tuna Chunks, BRC Food Certified & Traceable'],
            ],
            [
                'k' => ['id' => 'Pilihan Kemitraan', 'en' => 'Partnership'],
                'v' => ['id' => 'Tersedia untuk Ritel, HoReCa & Private Label', 'en' => 'Available for Retail, HoReCa & Private Label'],
            ],
        ],
    ],
    [
        'slug' => 'fillet-tilapia',
        'tier' => 'portfolio',
        'name' => 'Fillet Tilapia',
        'subtitle' => [
            'id' => 'Fillet Tilapia dari Ulam · Portofolio Beku',
            'en' => 'Tilapia Fillet by Ulam · Frozen Portfolio',
        ],
        'category' => 'tilapia',
        'category_label' => [
            'id' => 'Portofolio · Fillet Tilapia',
            'en' => 'Portfolio · Tilapia Fillet',
        ],
        'badge' => [
            'id' => 'Tanpa Kulit & Duri',
            'en' => 'Skinless & Boneless',
        ],
        'spec_short' => [
            'id' => 'IQF Beku · Fasilitas Semarang (15 Ton/Hari)',
            'en' => 'IQF Frozen · Semarang Facility (15 Tons/Day)',
        ],
        'img' => '/assets/images/Article/fillet.webp',
        'desc' => [
            'id' => 'Fillet tilapia budidaya tanpa kulit dan tanpa duri dari fasilitas Ulam di Semarang. Daging lembut, rasa bersih, dan aman untuk menu protein harian Si Kecil maupun kebutuhan dapur HoReCa.',
            'en' => 'Clean-tasting, skinless and boneless aquaculture tilapia fillets processed at our Semarang facility. Ideal for family kitchens, kids’ meals, and HoReCa supply.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Kapasitas Produksi', 'en' => 'Processing Capacity'],
                'v' => ['id' => '15 Ton Bahan Baku / Hari (Semarang)', 'en' => '15 Tons Raw Material / Day (Semarang)'],
            ],
            [
                'k' => ['id' => 'Bentuk Produk', 'en' => 'Product Form'],
                'v' => ['id' => 'Fillet Beku IQF Tanpa Kulit & Tanpa Duri', 'en' => 'Skinless, Boneless IQF Frozen Fillets'],
            ],
            [
                'k' => ['id' => 'Aplikasi', 'en' => 'Applications'],
                'v' => ['id' => 'Menu Keluarga, HoReCa, Ekspor & Private Label', 'en' => 'Family Meals, HoReCa, Export & Private Label'],
            ],
            [
                'k' => ['id' => 'Jaminan Mutu', 'en' => 'Quality Assurance'],
                'v' => ['id' => 'HACCP, Halal & Rantai Dingin Tertelusur', 'en' => 'HACCP, Halal & Full Cold-Chain Traceability'],
            ],
        ],
    ],
    [
        'slug' => 'tuna-saku-steak',
        'tier' => 'portfolio',
        'name' => 'Tuna Saku, Steak & Poke',
        'subtitle' => [
            'id' => 'Tuna Beku dari Ulam · Portofolio Premium',
            'en' => 'Frozen Tuna by Ulam · Premium Portfolio',
        ],
        'category' => 'frozen-tuna',
        'category_label' => [
            'id' => 'Portofolio · Tuna Beku',
            'en' => 'Portfolio · Frozen Tuna',
        ],
        'badge' => [
            'id' => 'Kualitas Ekspor',
            'en' => 'Export Grade',
        ],
        'spec_short' => [
            'id' => 'Yellowfin Handline · Saku, Steak & Poke',
            'en' => 'Handline Yellowfin · Saku, Steak & Poke',
        ],
        'img' => '/assets/images/Upload/saku.webp',
        'desc' => [
            'id' => 'Potongan tuna yellowfin handline beku berstandar ekspor—hadir dalam format saku, center-cut steak, dan poke cubes untuk kreasi kuliner di rumah maupun dapur restoran dan hotel.',
            'en' => 'Sashimi-grade frozen raw handline yellowfin tuna cut into saku blocks, center-cut steaks, and poke cubes for creative home kitchens and HoReCa partners.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Spesies & Tangkap', 'en' => 'Species & Catch'],
                'v' => ['id' => 'Yellowfin Tuna Handline Indonesia', 'en' => 'Indonesian Handline Yellowfin Tuna'],
            ],
            [
                'k' => ['id' => 'Format Potongan', 'en' => 'Cut Formats'],
                'v' => ['id' => 'Saku, Steak, Poke Cubes', 'en' => 'Saku Blocks, Center-Cut Steaks, Poke Cubes'],
            ],
            [
                'k' => ['id' => 'Target Pasar', 'en' => 'Target Markets'],
                'v' => ['id' => 'HoReCa Indonesia, Amerika Serikat, Jepang, Eropa', 'en' => 'Indonesian HoReCa, US, Japan, Europe'],
            ],
            [
                'k' => ['id' => 'Sertifikasi', 'en' => 'Certifications'],
                'v' => ['id' => 'BRCGS, HACCP, Selaras MSC / IPNLF, Dolphin Safe', 'en' => 'BRCGS, HACCP, MSC / IPNLF Aligned, Dolphin Safe'],
            ],
        ],
    ],
    [
        'slug' => 'blue-swimming-crabmeat',
        'tier' => 'portfolio',
        'name' => 'Daging Rajungan',
        'subtitle' => [
            'id' => 'Daging Rajungan dari Ulam · Portofolio Laut',
            'en' => 'Blue Swimming Crabmeat by Ulam',
        ],
        'category' => 'crabmeat',
        'category_label' => [
            'id' => 'Portofolio · Rajungan & Hasil Laut',
            'en' => 'Portfolio · Crabmeat & Seafood',
        ],
        'badge' => [
            'id' => 'Pasteurisasi Ekspor',
            'en' => 'Export Pasteurized',
        ],
        'spec_short' => [
            'id' => 'Blue Swimming Crabmeat · Sidoarjo',
            'en' => 'Blue Swimming Crabmeat · Sidoarjo',
        ],
        'img' => '/assets/images/Article/crab.webp',
        'desc' => [
            'id' => 'Daging rajungan pilihan yang bersumber langsung dari komunitas nelayan pesisir Indonesia dan diolah higienis di fasilitas Ulam Sidoarjo untuk memenuhi standar ekspor Kanada & Amerika Serikat.',
            'en' => 'Superior-quality blue swimming crabmeat sourced from coastal fishing communities and processed in Sidoarjo to meet Canadian and US food safety standards.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Asal & Fasilitas', 'en' => 'Origin & Plant'],
                'v' => ['id' => 'Sidoarjo, Jawa Timur (Nelayan Lokal)', 'en' => 'Sidoarjo, East Java (Coastal Sourcing)'],
            ],
            [
                'k' => ['id' => 'Pasar Utama', 'en' => 'Primary Markets'],
                'v' => ['id' => 'Kanada, Amerika Serikat & HoReCa Premium', 'en' => 'Canada, United States & Premium HoReCa'],
            ],
            [
                'k' => ['id' => 'Jenis Produk', 'en' => 'Product Type'],
                'v' => ['id' => 'Daging Rajungan Pasteurisasi', 'en' => 'Pasteurized Blue Swimming Crabmeat'],
            ],
            [
                'k' => ['id' => 'Keamanan Pangan', 'en' => 'Food Safety'],
                'v' => ['id' => 'HACCP Ekspor & QC Ketat Bebas Cangkang', 'en' => 'Export HACCP & Strict Shell-Free QC'],
            ],
        ],
    ],
    [
        'slug' => 'pantai-manado',
        'tier' => 'portfolio',
        'name' => 'Pantai Manado Food Service',
        'subtitle' => [
            'id' => 'Pantai Manado dari Ulam · Food Service',
            'en' => 'Pantai Manado by Ulam · Food Service',
        ],
        'category' => 'food-service',
        'category_label' => [
            'id' => 'Portofolio · Food Service',
            'en' => 'Portfolio · Food Service',
        ],
        'badge' => [
            'id' => 'Kemasan Besar 1,7kg',
            'en' => 'Food Service 1.7kg',
        ],
        'spec_short' => [
            'id' => 'Kaleng 603 (1.705g) & 307 (180g)',
            'en' => '603 Can (1,705g) & 307 Can (180g)',
        ],
        'img' => '/assets/images/Product/pantai.webp',
        'desc' => [
            'id' => 'Dirancang efisien untuk dapur kafe, bakery, katering, dan restoran dalam kemasan kaleng besar 603 (1.705g)—plus varian ritel 307 bercita rasa khas Manado untuk Keluarga Indonesia.',
            'en' => 'Engineered for cafes, bakeries, catering, and commercial kitchens in high-efficiency 603 cans (1,705g)—plus a 307 retail line celebrating authentic Manado flavors.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Ukuran Food Service', 'en' => 'Food Service Size'],
                'v' => ['id' => 'Kaleng 603 · Berat Bersih 1.705g (Chunk / Flakes in Oil)', 'en' => '603 Can · Net Weight 1,705g (Chunk / Flakes in Oil)'],
            ],
            [
                'k' => ['id' => 'Ukuran Ritel', 'en' => 'Retail Size'],
                'v' => ['id' => 'Kaleng 307 · 180g (Sambal Goreng, Woku, Oil, Chili)', 'en' => '307 Can · 180g (Sambal Goreng, Woku, Oil, Chili)'],
            ],
            [
                'k' => ['id' => 'Ideal Untuk', 'en' => 'Ideal For'],
                'v' => ['id' => 'Hotel, Kafe, Katering, Bakery Komersial', 'en' => 'Hotels, Cafes, Catering, Commercial Bakeries'],
            ],
            [
                'k' => ['id' => 'Private Label', 'en' => 'Private Label'],
                'v' => ['id' => 'Tersedia spesifikasi custom 211 / 307 / 603', 'en' => 'Custom 211 / 307 / 603 food service specs available'],
            ],
        ],
    ],
    [
        'slug' => 'pilihan-seafood-nusantara',
        'tier' => 'portfolio',
        'name' => 'Pilihan Hasil Laut Nusantara',
        'subtitle' => [
            'id' => 'Hasil Laut Pilihan dari Ulam',
            'en' => 'Archipelago Seafood Selection by Ulam',
        ],
        'category' => 'seafood-trading',
        'category_label' => [
            'id' => 'Portofolio · Hasil Laut',
            'en' => 'Portfolio · Seafood Trading',
        ],
        'badge' => [
            'id' => 'Segar & Beku',
            'en' => 'Fresh & Frozen',
        ],
        'spec_short' => [
            'id' => 'Kepiting · Lobster · Gurita · Ikan Laut',
            'en' => 'Crab · Lobster · Octopus · Marine Fish',
        ],
        'img' => '/assets/images/Upload/seafood.webp',
        'desc' => [
            'id' => 'Ragam hasil laut segar dan beku dari perairan Indonesia—meliputi kepiting, lobster, gurita, dan ikan pilihan—didistribusikan melalui jaringan rantai dingin multi-kota Ulam.',
            'en' => 'Curated fresh and frozen marine commodities across the Indonesian archipelago—crab, lobster, octopus, and pelagic fish—delivered via Ulam’s cold-chain network.',
        ],
        'specs' => [
            [
                'k' => ['id' => 'Komoditas Utama', 'en' => 'Core Commodities'],
                'v' => ['id' => 'Kepiting, Lobster, Gurita, Ikan Pilihan Nusantara', 'en' => 'Crab, Lobster, Octopus, Selected Archipelago Fish'],
            ],
            [
                'k' => ['id' => 'Jangkauan Pengadaan', 'en' => 'Sourcing Scope'],
                'v' => ['id' => 'Jaringan Perairan Nusantara Ulam', 'en' => 'Ulam Nationwide Archipelago Network'],
            ],
            [
                'k' => ['id' => 'Target Pembeli', 'en' => 'Target Buyers'],
                'v' => ['id' => 'Hotel, Restoran, Peritel Seafood, Grosir', 'en' => 'Hotels, Restaurants, Seafood Retailers, Wholesalers'],
            ],
            [
                'k' => ['id' => 'Pengiriman', 'en' => 'Delivery'],
                'v' => ['id' => 'Jaringan Rantai Dingin Multi-Kota Indonesia', 'en' => 'Multi-City Indonesian Cold-Chain Network'],
            ],
        ],
    ],
];
