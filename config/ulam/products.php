<?php

/*
|--------------------------------------------------------------------------
| Product Catalog (38 products — 8 Core Flagship/Portfolio + 30 Frozen Commodities)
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
        'home_featured' => true,
        'name' => 'Isabella',
        'subtitle' => [
            'id' => 'Isabella dari Ulam · Tuna Kaleng',
            'en' => 'Isabella by Ulam · Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'categories' => ['canned-tuna'],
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
        'home_featured' => true,
        'name' => 'Frabelle',
        'subtitle' => [
            'id' => 'Frabelle dari Ulam · Tuna Kaleng',
            'en' => 'Frabelle by Ulam · Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'categories' => ['canned-tuna'],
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
        'home_featured' => true,
        'name' => 'Tuna Royale',
        'subtitle' => [
            'id' => 'Tuna Royale dari Ulam · Tuna Kaleng Premium',
            'en' => 'Tuna Royale by Ulam · Premium Canned Tuna',
        ],
        'category' => 'canned-tuna',
        'categories' => ['canned-tuna', 'food-service'],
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
        'home_featured' => true,
        'name' => 'Fillet Tilapia',
        'subtitle' => [
            'id' => 'Fillet Tilapia dari Ulam · Portofolio Beku',
            'en' => 'Tilapia Fillet by Ulam · Frozen Portfolio',
        ],
        'category' => 'tilapia',
        'categories' => ['tilapia', 'freshwater', 'frozen-seafood'],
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
                'k' => ['id' => 'Opsi Fillet', 'en' => 'Fillet Options'],
                'v' => ['id' => 'Deep Skinned (DS), Non-Deep Skinned (NDS), Super Deep Skinned (SDS) · 2–3 oz, 3–5 oz, 5–7 oz, 7–9 oz · Top Loin / Bottom Portion / Pre-Cut / Skin On', 'en' => 'Deep Skinned (DS), Non-Deep Skinned (NDS), Super Deep Skinned (SDS) · 2–3 oz, 3–5 oz, 5–7 oz, 7–9 oz · Top Loin / Bottom Portion / Pre-Cut / Skin On'],
            ],
            [
                'k' => ['id' => 'Ikan Utuh & Steak', 'en' => 'Whole Fish & Steak'],
                'v' => ['id' => 'Whole Round, WGGS (Whole Gutted, Gilled & Scaled · 3–5 oz | 5–7 oz), Tilapia Steak', 'en' => 'Whole Round, WGGS (Whole Gutted, Gilled & Scaled · 3–5 oz | 5–7 oz), Tilapia Steak'],
            ],
            [
                'k' => ['id' => 'Produk Sampingan', 'en' => 'By-Product Range'],
                'v' => ['id' => 'Belly Meat, Skin, Collar Meat, Collar Bone, Trimming Meat, Dried Scale, Fish Frame', 'en' => 'Belly Meat, Skin, Collar Meat, Collar Bone, Trimming Meat, Dried Scale, Fish Frame'],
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
        'home_featured' => true,
        'name' => 'Tuna Saku, Steak & Poke',
        'subtitle' => [
            'id' => 'Tuna Beku dari Ulam · Portofolio Premium',
            'en' => 'Frozen Tuna by Ulam · Premium Portfolio',
        ],
        'category' => 'frozen-tuna',
        'categories' => ['frozen-tuna', 'pelagic', 'frozen-seafood', 'food-service'],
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
                'v' => ['id' => 'Tuna Loin (3–5 lb, 5–8 lb · 15/30 lb), Tuna Saku (8/12/13 oz+ · 10/22 lb), Tuna Steaks (4/6/8/10 oz · 10 lb), Tuna Ground Meat (1 lb IVP · 10 lb), Tuna Poke & Chunk Meat (1 lb IVP · 15/30 lb)', 'en' => 'Tuna Loin (3–5 lb, 5–8 lb · 15/30 lb), Tuna Saku (8/12/13 oz+ · 10/22 lb), Tuna Steaks (4/6/8/10 oz · 10 lb), Tuna Ground Meat (1 lb IVP · 10 lb), Tuna Poke & Chunk Meat (1 lb IVP · 15/30 lb)'],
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
        'home_featured' => true,
        'name' => 'Daging Rajungan',
        'subtitle' => [
            'id' => 'Daging Rajungan dari Ulam · Portofolio Laut',
            'en' => 'Blue Swimming Crabmeat by Ulam',
        ],
        'category' => 'crabmeat',
        'categories' => ['crabmeat', 'seafood-trading'],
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
        'home_featured' => true,
        'name' => 'Pantai Manado Food Service',
        'subtitle' => [
            'id' => 'Pantai Manado dari Ulam · Food Service',
            'en' => 'Pantai Manado by Ulam · Food Service',
        ],
        'category' => 'food-service',
        'categories' => ['food-service', 'canned-tuna'],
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
        'home_featured' => true,
        'name' => 'Pilihan Hasil Laut Nusantara',
        'subtitle' => [
            'id' => 'Hasil Laut Pilihan dari Ulam',
            'en' => 'Archipelago Seafood Selection by Ulam',
        ],
        'category' => 'seafood-trading',
        'categories' => ['seafood-trading', 'frozen-seafood'],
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
    [
        'slug' => 'layang',
        'code' => '01',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Layang',
        'subtitle' => [
            'id' => 'Ikan Layang Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Scad (Layang) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 01',
            'en' => 'Frozen Pelagic · 01',
        ],
        'spec_short' => [
            'id' => 'Ikan Layang Utuh Beku · Rantai Dingin UNJ',
            'en' => 'Whole Frozen Scad · UNJ Cold-Chain',
        ],
        'img' => '/assets/images/Product/commodities/layang.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Layang beku pilihan dari perairan Nusantara. Daging gurih, kaya protein, dan cocok untuk olahan goreng, pindang, maupun pasokan rutin pasar modern, katering, dan HoReCa.',
            'en' => 'Selected frozen Indian scad (Layang) from Indonesian waters—savory, protein-rich, and ideal for frying, simmering, retail, catering, and HoReCa supply.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '01 · Ikan Layang (Pelagis)', 'en' => '01 · Layang / Scad (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Grosir, Katering & HoReCa', 'en' => 'Retail, Wholesale, Catering & HoReCa']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'cakalang',
        'code' => '02',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Cakalang',
        'subtitle' => [
            'id' => 'Ikan Cakalang Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Skipjack Tuna (Cakalang) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-tuna', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Tuna Beku',
            'en' => 'Pelagic Fish · Frozen Tuna',
        ],
        'badge' => [
            'id' => 'Pelagis & Tuna · 02',
            'en' => 'Pelagic & Tuna · 02',
        ],
        'spec_short' => [
            'id' => 'Cakalang Utuh Beku · Sumber Protein Laut',
            'en' => 'Whole Frozen Skipjack · Marine Protein',
        ],
        'img' => '/assets/images/Product/commodities/cakalang.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Cakalang (Skipjack Tuna) beku bermutu tinggi dari perairan Indonesia Timur. Padat daging, cocok untuk cakalang fufu, suwir pedas, hingga bahan baku dapur komersial.',
            'en' => 'High-grade frozen Skipjack Tuna (Cakalang) sourced from Indonesian waters—firm, flavorful, and versatile for smoked/shredded dishes and commercial kitchens.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '02 · Cakalang (Pelagis / Tuna)', 'en' => '02 · Skipjack Tuna / Cakalang']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran, Katering, Pengolahan & Grosir', 'en' => 'Restaurants, Catering, Processing & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'salem',
        'code' => '03',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Salem',
        'subtitle' => [
            'id' => 'Ikan Salem Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Pacific Mackerel (Salem) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 03',
            'en' => 'Frozen Pelagic · 03',
        ],
        'spec_short' => [
            'id' => 'Ikan Salem Beku · Kaya Omega-3',
            'en' => 'Frozen Mackerel · Rich in Omega-3',
        ],
        'img' => '/assets/images/Product/commodities/salem.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Salem beku bertekstur lembut dengan kandungan lemak sehat alami. Populer untuk olahan panggang, kukus, balado, serta menu harian keluarga dan katering.',
            'en' => 'Frozen Pacific Mackerel (Salem) with tender flesh and natural healthy oils—ideal for grilling, steaming, spicy sauces, and daily catering menus.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '03 · Ikan Salem (Pelagis)', 'en' => '03 · Salem / Pacific Mackerel']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Katering, HoReCa & Grosir', 'en' => 'Retail, Catering, HoReCa & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'kembung-banjar',
        'code' => '04',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Kembung Banjar',
        'subtitle' => [
            'id' => 'Ikan Kembung Banjar Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Indian Mackerel (Kembung Banjar) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 04',
            'en' => 'Frozen Pelagic · 04',
        ],
        'spec_short' => [
            'id' => 'Kembung Banjar Utuh Beku · Favorit Keluarga',
            'en' => 'Whole Frozen Indian Mackerel · Family Favorite',
        ],
        'img' => '/assets/images/Product/commodities/kembung-banjar.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Kembung Banjar beku segar dengan daging tebal dan gurih. Andalan untuk kembung goreng, bakar kecap, pesmol, serta menu gizi harian keluarga.',
            'en' => 'Fresh-frozen Indian Mackerel (Kembung Banjar) with thick, savory meat—a staple for frying, grilling, pesmol, and nutritious family meals.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '04 · Kembung Banjar (Pelagis)', 'en' => '04 · Kembung Banjar (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel Modern, Pasar, Katering & Rumah Makan', 'en' => 'Modern Retail, Markets, Catering & Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'deho',
        'code' => '05',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Deho',
        'subtitle' => [
            'id' => 'Ikan Deho Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Deho (Bullet Tuna) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 05',
            'en' => 'Frozen Pelagic · 05',
        ],
        'spec_short' => [
            'id' => 'Ikan Deho Utuh Beku · Rantai Dingin UNJ',
            'en' => 'Whole Frozen Deho · UNJ Cold-Chain',
        ],
        'img' => '/assets/images/Product/commodities/deho.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Deho beku asal perairan Indonesia Timur dengan rasa daging yang khas dan gurih—cocok untuk masakan rica-rica, woku, pindang, maupun usaha kuliner.',
            'en' => 'Frozen Deho sourced from Eastern Indonesian waters with rich savory flavor—ideal for rica-rica, woku, pindang, and foodservice kitchens.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '05 · Ikan Deho (Pelagis)', 'en' => '05 · Deho (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Katering & Rumah Makan Nusantara', 'en' => 'Wholesale, Catering & Indonesian Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'lisong',
        'code' => '06',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Lisong',
        'subtitle' => [
            'id' => 'Ikan Lisong Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Frigate Tuna (Lisong) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 06',
            'en' => 'Frozen Pelagic · 06',
        ],
        'spec_short' => [
            'id' => 'Ikan Lisong Beku · Daging Padat & Ekonomis',
            'en' => 'Frozen Lisong · Firm Flesh & Economical',
        ],
        'img' => '/assets/images/Product/commodities/lisong.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Lisong beku berdaging padat yang ekonomis dan serbaguna—ideal untuk pengolahan pindang, balado, suwir, hingga pasokan katering skala besar.',
            'en' => 'Frozen Frigate Tuna (Lisong) offering firm flesh and great value—suited for simmering, spicy sauces, shredded tuna dishes, and high-volume catering.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '06 · Ikan Lisong (Pelagis)', 'en' => '06 · Lisong / Frigate Tuna']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Pengolahan & Katering', 'en' => 'Wholesale, Processing & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'kembung-gepeng',
        'code' => '07',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Kembung Gepeng',
        'subtitle' => [
            'id' => 'Ikan Kembung Gepeng Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Short Mackerel (Kembung Gepeng) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 07',
            'en' => 'Frozen Pelagic · 07',
        ],
        'spec_short' => [
            'id' => 'Kembung Gepeng Beku · Gurih & Praktis',
            'en' => 'Frozen Short Mackerel · Savory & Practical',
        ],
        'img' => '/assets/images/Product/commodities/kembung-gepeng.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Kembung Gepeng beku berkualitas yang cepat matang saat digoreng maupun dikukus, dengan rasa manis alami khas ikan laut Nusantara.',
            'en' => 'Quality frozen Short Mackerel (Kembung Gepeng) that cooks quickly for frying or steaming, delivering naturally sweet marine flavor.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '07 · Kembung Gepeng (Pelagis)', 'en' => '07 · Kembung Gepeng (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Pasar Modern & Katering', 'en' => 'Retail, Modern Markets & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'tongkol',
        'code' => '08',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Tongkol',
        'subtitle' => [
            'id' => 'Ikan Tongkol Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Kawakawa / Tongkol · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 08',
            'en' => 'Frozen Pelagic · 08',
        ],
        'spec_short' => [
            'id' => 'Ikan Tongkol Utuh Beku · Kaya Protein',
            'en' => 'Whole Frozen Tongkol · High Protein',
        ],
        'img' => '/assets/images/Product/commodities/tongkol.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Tongkol beku berdaging tebal dan padat—komoditas favorit dapur Indonesia untuk tongkol balado, gulai, suwir kemangi, dan pasokan katering.',
            'en' => 'Thick, firm-fleshed frozen Tongkol (Kawakawa)—an Indonesian kitchen staple for spicy balado, curries, shredded basil dishes, and catering.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '08 · Ikan Tongkol (Pelagis)', 'en' => '08 · Tongkol / Kawakawa (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Grosir, Katering & Rumah Makan', 'en' => 'Retail, Wholesale, Catering & Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'baby-tuna',
        'code' => '09',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Baby Tuna',
        'subtitle' => [
            'id' => 'Baby Tuna Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Baby Tuna · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-tuna', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Tuna Beku',
            'en' => 'Pelagic Fish · Frozen Tuna',
        ],
        'badge' => [
            'id' => 'Pelagis & Tuna · 09',
            'en' => 'Pelagic & Tuna · 09',
        ],
        'spec_short' => [
            'id' => 'Baby Tuna Utuh Beku · Daging Lembut',
            'en' => 'Whole Frozen Baby Tuna · Tender Flesh',
        ],
        'img' => '/assets/images/Product/commodities/baby-tuna.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Baby Tuna beku dengan tekstur daging lebih lembut dan rasa bersih—cocok untuk bakar bumbu kecap, rica-rica, maupun menu spesial restoran.',
            'en' => 'Frozen Baby Tuna with tender texture and clean flavor—great for grilling, spicy rica-rica, and restaurant specialty dishes.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '09 · Baby Tuna (Pelagis / Tuna)', 'en' => '09 · Baby Tuna']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran, Hotel, Katering & Grosir', 'en' => 'Restaurants, Hotels, Catering & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'bandeng-tarakan',
        'code' => '10',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Bandeng Tarakan',
        'subtitle' => [
            'id' => 'Ikan Bandeng Tarakan Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Tarakan Milkfish · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar & Payau · Beku',
            'en' => 'Freshwater & Brackish · Frozen',
        ],
        'badge' => [
            'id' => 'Payau Beku · 10',
            'en' => 'Brackish Frozen · 10',
        ],
        'spec_short' => [
            'id' => 'Bandeng Asal Tarakan · Daging Gurih & Tebal',
            'en' => 'Tarakan Origin Milkfish · Thick & Savory',
        ],
        'img' => '/assets/images/Product/commodities/bandeng-tarakan.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Bandeng unggulan asal Tarakan, Kalimantan Utara yang dibekukan segar—terkenal berdaging tebal, gurih alami, dan tidak bau lumpur.',
            'en' => 'Premium Milkfish (Bandeng) from Tarakan, North Kalimantan—flash-frozen for clean taste, thick savory meat, and zero muddy aftertaste.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '10 · Bandeng Tarakan (Payau)', 'en' => '10 · Bandeng Tarakan (Milkfish)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Bandeng Presto, Bakar, Ritel & Katering', 'en' => 'Pressure-Cooked, Grilled, Retail & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'bentrong',
        'code' => '11',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Bentrong',
        'subtitle' => [
            'id' => 'Ikan Bentrong Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Bigeye Scad (Bentrong) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 11',
            'en' => 'Frozen Pelagic · 11',
        ],
        'spec_short' => [
            'id' => 'Ikan Bentrong Utuh Beku · Rantai Dingin UNJ',
            'en' => 'Whole Frozen Bigeye Scad · UNJ Cold-Chain',
        ],
        'img' => '/assets/images/Product/commodities/bentrong.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Bentrong (Selar Bentong) beku berdaging padat dan gurih—pilihan tepat untuk bakar sambal dabu-dabu, goreng kering, maupun pasokan grosir.',
            'en' => 'Frozen Bigeye Scad (Bentrong) with firm, savory flesh—excellent for grilling with sambal, crispy frying, and wholesale distribution.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '11 · Ikan Bentrong (Pelagis)', 'en' => '11 · Bentrong / Bigeye Scad']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Pasar, Ritel, Katering & Rumah Makan', 'en' => 'Markets, Retail, Catering & Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'dori',
        'code' => '12',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Dori',
        'subtitle' => [
            'id' => 'Fillet Ikan Dori Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Dory Fillet · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar · Beku',
            'en' => 'Freshwater Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Fillet Beku · 12',
            'en' => 'Frozen Fillet · 12',
        ],
        'spec_short' => [
            'id' => 'Fillet Dori Tanpa Duri · Praktis Siap Masak',
            'en' => 'Boneless Dory Fillet · Kitchen-Ready',
        ],
        'img' => '/assets/images/Product/commodities/dori.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Fillet ikan Dori beku tanpa kulit dan tanpa duri dengan daging putih lembut—favorit utama untuk fish & chips, tumis mentega, bekal anak, dan dapur HoReCa.',
            'en' => 'Skinless, boneless frozen Dory fillets with mild, tender white flesh—a top choice for fish & chips, pan-searing, kids’ meals, and HoReCa kitchens.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '12 · Fillet Ikan Dori', 'en' => '12 · Frozen Dory Fillet']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Fillet Beku Tanpa Duri · Rantai Dingin', 'en' => 'Boneless Frozen Fillet · Cold-Chain']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Kafe, Restoran, Hotel, Katering & Keluarga', 'en' => 'Cafes, Restaurants, Hotels, Catering & Families']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'cumi',
        'code' => '13',
        'tier' => 'portfolio',
        'home_featured' => true,
        'name' => 'Cumi',
        'subtitle' => [
            'id' => 'Cumi-Cumi Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Squid (Cumi) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'seafood-trading',
        'categories' => ['seafood-trading', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Hasil Laut · Beku',
            'en' => 'Marine & Seafood · Frozen',
        ],
        'badge' => [
            'id' => 'Seafood Beku · 13',
            'en' => 'Frozen Seafood · 13',
        ],
        'spec_short' => [
            'id' => 'Cumi Utuh Beku · Bersih & Kenyal Alami',
            'en' => 'Whole Frozen Squid · Clean & Tender',
        ],
        'img' => '/assets/images/Product/commodities/cumi.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Cumi-cumi utuh beku berkualitas tinggi yang segar dan bersih—ideal untuk cumi goreng tepung, saus padang, bakar kecap, maupun menu restoran seafood.',
            'en' => 'High-quality whole frozen squid—clean, naturally tender, and ideal for calamari, spicy Padang sauce, grilled skewers, and seafood restaurants.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '13 · Cumi-Cumi Beku', 'en' => '13 · Frozen Squid (Cumi)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran Seafood, Hotel, Katering & Ritel', 'en' => 'Seafood Restaurants, Hotels, Catering & Retail']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'bandeng-makasar',
        'code' => '14',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Bandeng Makasar',
        'subtitle' => [
            'id' => 'Ikan Bandeng Makasar Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Makassar Milkfish · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar & Payau · Beku',
            'en' => 'Freshwater & Brackish · Frozen',
        ],
        'badge' => [
            'id' => 'Payau Beku · 14',
            'en' => 'Brackish Frozen · 14',
        ],
        'spec_short' => [
            'id' => 'Bandeng Asal Makassar · Segar Beku',
            'en' => 'Makassar Origin Milkfish · Fresh Frozen',
        ],
        'img' => '/assets/images/Product/commodities/bandeng-makasar.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Bandeng pilihan asal Makassar, Sulawesi Selatan yang dibekukan cepat untuk menjaga rasa manis gurih khas bandeng pesisir Sulawesi.',
            'en' => 'Selected Milkfish from Makassar, South Sulawesi—blast-frozen to preserve its signature sweet, savory coastal flavor.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '14 · Bandeng Makasar (Payau)', 'en' => '14 · Bandeng Makasar (Milkfish)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Ritel Modern & Katering', 'en' => 'Wholesale, Modern Retail & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'bandeng-gorontalo',
        'code' => '15',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Bandeng Gorontalo',
        'subtitle' => [
            'id' => 'Ikan Bandeng Gorontalo Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Gorontalo Milkfish · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar & Payau · Beku',
            'en' => 'Freshwater & Brackish · Frozen',
        ],
        'badge' => [
            'id' => 'Payau Beku · 15',
            'en' => 'Brackish Frozen · 15',
        ],
        'spec_short' => [
            'id' => 'Bandeng Asal Gorontalo · Segar Beku',
            'en' => 'Gorontalo Origin Milkfish · Fresh Frozen',
        ],
        'img' => '/assets/images/Product/commodities/bandeng-gorontalo.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Bandeng beku asal perairan Gorontalo dengan kualitas daging bersih, gurih, dan konsisten untuk kebutuhan rumah tangga maupun mitra usaha kuliner.',
            'en' => 'Frozen Milkfish from Gorontalo offering clean, savory flesh and consistent sizing for households and culinary partners.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '15 · Bandeng Gorontalo (Payau)', 'en' => '15 · Bandeng Gorontalo (Milkfish)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Grosir & Katering', 'en' => 'Retail, Wholesale & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'tude',
        'code' => '16',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Tude',
        'subtitle' => [
            'id' => 'Ikan Tude Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Tude (Scad / Selar) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 16',
            'en' => 'Frozen Pelagic · 16',
        ],
        'spec_short' => [
            'id' => 'Ikan Tude Utuh Beku · Khas Manado & Timur',
            'en' => 'Whole Frozen Tude · Eastern Indonesia Favorite',
        ],
        'img' => '/assets/images/Product/commodities/tude.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Tude beku favorit masakan Manado dan Indonesia Timur—lezat diolah menjadi tude bakar rica, woku belanga, atau kuah asam.',
            'en' => 'Frozen Tude, a beloved fish in Manado and Eastern Indonesian cuisine—delicious grilled with rica-rica, cooked in woku, or sour broth.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '16 · Ikan Tude (Pelagis)', 'en' => '16 · Tude (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran Manado, Katering & Grosir', 'en' => 'Manado Restaurants, Catering & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'selar',
        'code' => '17',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Selar',
        'subtitle' => [
            'id' => 'Ikan Selar Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Yellowstripe Scad (Selar) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 17',
            'en' => 'Frozen Pelagic · 17',
        ],
        'spec_short' => [
            'id' => 'Ikan Selar Beku · Gurih Renyah Digoreng',
            'en' => 'Frozen Yellowstripe Scad · Crispy & Savory',
        ],
        'img' => '/assets/images/Product/commodities/selar.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Selar Kuning beku berukuran pas untuk lauk harian keluarga. Sangat renyah saat digoreng garing maupun dipadukan dengan sambal terasi.',
            'en' => 'Frozen Yellowstripe Scad (Selar) sized ideally for everyday family meals—crisp when fried and pairs wonderfully with traditional sambal.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '17 · Ikan Selar (Pelagis)', 'en' => '17 · Selar / Yellowstripe Scad']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Pasar, Warteg & Katering', 'en' => 'Retail, Markets, Eateries & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'maesang',
        'code' => '18',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Maesang',
        'subtitle' => [
            'id' => 'Ikan Maesang Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Maesang · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 18',
            'en' => 'Frozen Pelagic · 18',
        ],
        'spec_short' => [
            'id' => 'Ikan Maesang Utuh Beku · Perairan Sulawesi',
            'en' => 'Whole Frozen Maesang · Sulawesi Waters',
        ],
        'img' => '/assets/images/Product/commodities/maesang.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Maesang beku asal perairan Sulawesi Utara dengan daging tebal dan gurih—cocok untuk olahan bakar, kuah santan, maupun pasokan grosir.',
            'en' => 'Frozen Maesang from North Sulawesi waters with thick, savory meat—well-suited for grilling, coconut-milk curries, and wholesale supply.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '18 · Ikan Maesang (Pelagis)', 'en' => '18 · Maesang (Pelagic)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Katering & Rumah Makan', 'en' => 'Wholesale, Catering & Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'tengkek',
        'code' => '19',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Tengkek',
        'subtitle' => [
            'id' => 'Ikan Tengkek Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Torpedo Scad (Tengkek) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Beku',
            'en' => 'Pelagic Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Pelagis Beku · 19',
            'en' => 'Frozen Pelagic · 19',
        ],
        'spec_short' => [
            'id' => 'Ikan Tengkek Beku · Daging Padat & Gurih',
            'en' => 'Frozen Torpedo Scad · Firm & Savory',
        ],
        'img' => '/assets/images/Product/commodities/tengkek.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Tengkek (Tetengkek) beku berdaging padat yang cocok untuk ikan bakar, goreng bumbu kuning, maupun kebutuhan dapur komersial.',
            'en' => 'Frozen Torpedo Scad (Tengkek) with firm texture, ideal for grilling, turmeric-spiced frying, and commercial kitchen supply.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '19 · Ikan Tengkek (Pelagis)', 'en' => '19 · Tengkek / Torpedo Scad']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Pasar, Katering & HoReCa', 'en' => 'Wholesale, Markets, Catering & HoReCa']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'semar',
        'code' => '20',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Semar',
        'subtitle' => [
            'id' => 'Ikan Semar Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Moonfish (Semar) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'demersal',
        'categories' => ['demersal', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Demersal · Beku',
            'en' => 'Demersal Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Demersal Beku · 20',
            'en' => 'Frozen Demersal · 20',
        ],
        'spec_short' => [
            'id' => 'Ikan Semar / Moonfish · Daging Putih Lembut',
            'en' => 'Frozen Moonfish · Tender White Flesh',
        ],
        'img' => '/assets/images/Product/commodities/semar.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Semar (Moonfish) merupakan ikan demersal berbadan pipih dengan daging putih lembut dan minim duri halus—nikmat untuk tim, goreng tepung, atau asam manis.',
            'en' => 'Moonfish (Ikan Semar) is a flat-bodied demersal fish with tender white flesh and minimal fine bones—great for steaming, crispy frying, or sweet-and-sour dishes.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '20 · Ikan Semar (Demersal)', 'en' => '20 · Semar / Moonfish (Demersal)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran Seafood, Katering & Ritel', 'en' => 'Seafood Restaurants, Catering & Retail']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'lele-filet',
        'code' => '21',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Lele Filet',
        'subtitle' => [
            'id' => 'Fillet Ikan Lele Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Catfish Fillet (Lele Filet) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar · Beku',
            'en' => 'Freshwater Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Air Tawar Beku · 21',
            'en' => 'Freshwater Frozen · 21',
        ],
        'spec_short' => [
            'id' => 'Fillet Lele Tanpa Duri · Higienis Siap Olah',
            'en' => 'Boneless Catfish Fillet · Hygienic & Ready',
        ],
        'img' => '/assets/images/Product/commodities/lele-filet.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Lele Filet beku bersih tanpa kepala, kulit, dan duri—praktis langsung digoreng tepung, dibakar, atau dijadikan menu katering anak dan perkantoran.',
            'en' => 'Clean, skinless and boneless frozen catfish fillet—ready to bread, pan-fry, grill, or serve in school and corporate catering.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '21 · Lele Filet (Air Tawar)', 'en' => '21 · Lele Filet (Catfish Fillet)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Fillet Beku Tanpa Duri · Rantai Dingin', 'en' => 'Boneless Frozen Fillet · Cold-Chain']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Katering, Kafe, Ritel & Rumah Tangga', 'en' => 'Catering, Cafes, Retail & Households']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'como',
        'code' => '22',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Como',
        'subtitle' => [
            'id' => 'Ikan Como Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Como Fish · PT Ulam Nusantara Jaya',
        ],
        'category' => 'demersal',
        'categories' => ['demersal', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Demersal · Beku',
            'en' => 'Demersal Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Demersal Beku · 22',
            'en' => 'Frozen Demersal · 22',
        ],
        'spec_short' => [
            'id' => 'Ikan Demersal Como Beku · Rantai Dingin UNJ',
            'en' => 'Frozen Demersal Como · UNJ Cold-Chain',
        ],
        'img' => '/assets/images/Product/commodities/como.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Como beku dari kelompok ikan demersal dasar laut Nusantara—bertekstur lembut dan gurih, ideal untuk olahan goreng, gulai, serta pasokan grosir.',
            'en' => 'Frozen Como from Indonesia’s demersal reef and bottom-dwelling fisheries—tender, savory, and suited for frying, curries, and wholesale.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '22 · Ikan Como (Demersal)', 'en' => '22 · Como (Demersal)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Grosir, Katering & Rumah Makan Seafood', 'en' => 'Wholesale, Catering & Seafood Eateries']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'trimin',
        'code' => '23',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Trimin',
        'subtitle' => [
            'id' => 'Tuna Trimin Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Tuna Trimmings (Trimin) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'pelagic',
        'categories' => ['pelagic', 'frozen-tuna', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Pelagis · Tuna Beku',
            'en' => 'Pelagic Fish · Frozen Tuna',
        ],
        'badge' => [
            'id' => 'Tuna & Pelagis · 23',
            'en' => 'Tuna & Pelagic · 23',
        ],
        'spec_short' => [
            'id' => 'Daging Potongan Tuna Beku · Praktis Serbaguna',
            'en' => 'Frozen Tuna Trimmings · Versatile Prep',
        ],
        'img' => '/assets/images/Product/commodities/trimin.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Trimin (potongan daging tuna bersih beku) yang sangat efisien untuk isian bakso ikan, nugget, siomay, tumisan nasi goreng, serta dapur katering dan HoReCa.',
            'en' => 'Frozen tuna trimmings (Trimin)—highly efficient for fish balls, nuggets, dumplings, fried rice, and commercial catering kitchens.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '23 · Tuna Trimin (Pelagis / Tuna)', 'en' => '23 · Trimin (Tuna Trimmings)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Daging Potongan Beku · Rantai Dingin', 'en' => 'Frozen Meat Trimmings · Cold-Chain']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Industri Olahan, Katering, Kafe & Restoran', 'en' => 'Food Processing, Catering, Cafes & Restaurants']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'kuwe',
        'code' => '24',
        'tier' => 'portfolio',
        'home_featured' => true,
        'name' => 'Kuwe',
        'subtitle' => [
            'id' => 'Ikan Kuwe Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Trevally (Kuwe) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'demersal',
        'categories' => ['demersal', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Demersal · Beku',
            'en' => 'Demersal Fish · Frozen',
        ],
        'badge' => [
            'id' => '★ Demersal · 24',
            'en' => '★ Demersal · 24',
        ],
        'spec_short' => [
            'id' => 'Ikan Kuwe / Trevally · Primadona Seafood Bakar',
            'en' => 'Trevally / Kuwe · Grilled Seafood Favorite',
        ],
        'img' => '/assets/images/Product/commodities/kuwe.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Kuwe (Trevally) adalah primadona ikan demersal untuk menu bakar dan kukus restoran seafood. Daging putih tebal, padat, manis alami, dan tidak mudah hancur.',
            'en' => 'Trevally (Ikan Kuwe) is a prized demersal fish for grilled and steamed seafood menus—featuring thick, firm, naturally sweet white meat.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '24 · Ikan Kuwe (Demersal)', 'en' => '24 · Kuwe / Trevally (Demersal)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran Seafood, Hotel, Katering & Grosir', 'en' => 'Seafood Restaurants, Hotels, Catering & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'nila',
        'code' => '25',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Nila',
        'subtitle' => [
            'id' => 'Ikan Nila Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Tilapia (Nila) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'tilapia', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar · Tilapia',
            'en' => 'Freshwater Fish · Tilapia',
        ],
        'badge' => [
            'id' => 'Air Tawar & Tilapia · 25',
            'en' => 'Freshwater & Tilapia · 25',
        ],
        'spec_short' => [
            'id' => 'Ikan Nila Utuh Beku · Bersih & Kaya Protein',
            'en' => 'Whole Frozen Tilapia · Clean & High Protein',
        ],
        'img' => '/assets/images/Product/commodities/nila.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Nila (Tilapia) utuh beku budidaya berkualitas—berdaging tebal, rasa bersih tanpa bau tanah, cocok untuk nila bakar, goreng terbang, maupun pesmol.',
            'en' => 'Quality farmed whole frozen Tilapia (Nila)—thick-fleshed with a clean taste, ideal for grilling, crispy frying, and traditional Indonesian sauces.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '25 · Ikan Nila (Air Tawar / Tilapia)', 'en' => '25 · Nila / Whole Tilapia']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Ritel, Rumah Makan, Katering & Keluarga', 'en' => 'Retail, Restaurants, Catering & Families']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'kakap-merah',
        'code' => '26',
        'tier' => 'portfolio',
        'home_featured' => true,
        'name' => 'Kakap Merah',
        'subtitle' => [
            'id' => 'Ikan Kakap Merah Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Red Snapper (Kakap Merah) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'demersal',
        'categories' => ['demersal', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Demersal · Beku',
            'en' => 'Demersal Fish · Frozen',
        ],
        'badge' => [
            'id' => '★ Demersal · 26',
            'en' => '★ Demersal · 26',
        ],
        'spec_short' => [
            'id' => 'Kakap Merah / Red Snapper · Kualitas Restoran',
            'en' => 'Red Snapper · Restaurant Grade',
        ],
        'img' => '/assets/images/Product/commodities/kakap-merah.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Kakap Merah (Red Snapper) adalah ikan demersal karang unggulan dengan daging putih lembut, manis alami, dan bergizi tinggi—pilihan utama hotel, restoran, dan katering.',
            'en' => 'Red Snapper (Kakap Merah) is a flagship demersal reef fish prized for tender, naturally sweet white flesh—a staple for hotels, seafood restaurants, and catering.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '26 · Kakap Merah (Demersal)', 'en' => '26 · Red Snapper / Kakap Merah (Demersal)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Hotel, Restoran Seafood, Katering & Ekspor', 'en' => 'Hotels, Seafood Restaurants, Catering & Export']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'udang-kupas',
        'code' => '27',
        'tier' => 'portfolio',
        'home_featured' => true,
        'name' => 'Udang Kupas',
        'subtitle' => [
            'id' => 'Udang Kupas Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Peeled Shrimp · PT Ulam Nusantara Jaya',
        ],
        'category' => 'seafood-trading',
        'categories' => ['seafood-trading', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Hasil Laut · Beku',
            'en' => 'Marine & Seafood · Frozen',
        ],
        'badge' => [
            'id' => 'Seafood Beku · 27',
            'en' => 'Frozen Seafood · 27',
        ],
        'spec_short' => [
            'id' => 'Udang Kupas Bersih Beku · Praktis Tanpa Ribet',
            'en' => 'Clean Peeled Frozen Shrimp · Ready to Cook',
        ],
        'img' => '/assets/images/Product/commodities/udang-kupas.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Udang Kupas beku yang sudah dibersihkan—tinggal bilas dan langsung tumis untuk capcay, nasi goreng, tempura, maupun kebutuhan dapur restoran.',
            'en' => 'Pre-peeled, clean frozen shrimp—ready to toss straight into stir-fries, fried rice, tempura, and busy restaurant kitchens.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '27 · Udang Kupas Beku', 'en' => '27 · Frozen Peeled Shrimp']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Kupas Bersih Beku · Rantai Dingin', 'en' => 'Peeled Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Dapur Keluarga, Kafe, Restoran & Katering', 'en' => 'Home Kitchens, Cafes, Restaurants & Catering']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'manyung',
        'code' => '28',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Manyung',
        'subtitle' => [
            'id' => 'Ikan Manyung Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Marine Catfish (Manyung) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'demersal',
        'categories' => ['demersal', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Demersal · Beku',
            'en' => 'Demersal Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Demersal Beku · 28',
            'en' => 'Frozen Demersal · 28',
        ],
        'spec_short' => [
            'id' => 'Ikan Manyung / Jambal · Daging Tebal & Gurih',
            'en' => 'Marine Catfish · Thick & Savory',
        ],
        'img' => '/assets/images/Product/commodities/manyung.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Manyung adalah ikan demersal berdaging tebal yang terkenal untuk mangut kepala manyung, ikan asap, maupun olahan gulai pedas khas Pantura dan Jawa.',
            'en' => 'Marine Catfish (Manyung) is a thick-fleshed demersal fish celebrated in traditional smoked fish and spicy mangut curries across Java.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '28 · Ikan Manyung (Demersal)', 'en' => '28 · Manyung / Marine Catfish (Demersal)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Rumah Makan Khas Jawa, Katering & Grosir', 'en' => 'Traditional Restaurants, Catering & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'gurame',
        'code' => '29',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Gurame',
        'subtitle' => [
            'id' => 'Ikan Gurame Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Gourami (Gurame) · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar · Beku',
            'en' => 'Freshwater Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Air Tawar Beku · 29',
            'en' => 'Freshwater Frozen · 29',
        ],
        'spec_short' => [
            'id' => 'Ikan Gurame Beku · Favorit Menu Keluarga',
            'en' => 'Frozen Gourami · Family Dining Favorite',
        ],
        'img' => '/assets/images/Product/commodities/gurame.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Ikan Gurame beku berdaging tebal dan gurih dengan duri besar yang mudah dipisahkan—andalan untuk gurame asam manis, bakar kecap, dan pesmol.',
            'en' => 'Frozen Gourami (Gurame) with thick, savory flesh and large easily separated bones—a classic for sweet-and-sour, grilled, and pesmol menus.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '29 · Ikan Gurame (Air Tawar)', 'en' => '29 · Gurame / Gourami']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Utuh Beku · Rantai Dingin Terjaga', 'en' => 'Whole Frozen · Cold-Chain Protected']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Restoran Keluarga, Hotel, Katering & Ritel', 'en' => 'Family Restaurants, Hotels, Catering & Retail']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
    [
        'slug' => 'kerok-patin',
        'code' => '30',
        'tier' => 'portfolio',
        'home_featured' => false,
        'name' => 'Kerok Patin',
        'subtitle' => [
            'id' => 'Daging Kerok Patin Beku · PT Ulam Nusantara Jaya',
            'en' => 'Frozen Scraped Patin Meat · PT Ulam Nusantara Jaya',
        ],
        'category' => 'freshwater',
        'categories' => ['freshwater', 'frozen-seafood'],
        'category_label' => [
            'id' => 'Ikan Air Tawar · Beku',
            'en' => 'Freshwater Fish · Frozen',
        ],
        'badge' => [
            'id' => 'Air Tawar Beku · 30',
            'en' => 'Freshwater Frozen · 30',
        ],
        'spec_short' => [
            'id' => 'Daging Kerok Patin · Bahan Baku Olahan',
            'en' => 'Scraped Patin Meat · Food Processing Grade',
        ],
        'img' => '/assets/images/Product/commodities/kerok-patin.jpg',
        'img_fit' => 'contain',
        'desc' => [
            'id' => 'Kerok Patin (daging giling/kerok ikan patin beku) yang bersih dan lembut—sangat cocok untuk pembuatan pempek, bakso ikan, otak-otak, siomay, dan olahan UMKM maupun industri.',
            'en' => 'Clean, smooth frozen scraped Patin meat (Kerok Patin)—ideal for pempek, fish balls, otak-otak, dumplings, and commercial food processing.',
        ],
        'specs' => [
            ['k' => ['id' => 'Kode Katalog', 'en' => 'Catalog Code'], 'v' => ['id' => '30 · Kerok Patin (Air Tawar)', 'en' => '30 · Kerok Patin (Scraped Catfish Meat)']],
            ['k' => ['id' => 'Format & Penyimpanan', 'en' => 'Format & Storage'], 'v' => ['id' => 'Daging Kerok Beku · Rantai Dingin', 'en' => 'Frozen Scraped Meat · Cold-Chain']],
            ['k' => ['id' => 'Cocok Untuk', 'en' => 'Best For'], 'v' => ['id' => 'Industri Olahan, Pempek, Katering & Grosir', 'en' => 'Food Processing, Pempek, Catering & Wholesale']],
            ['k' => ['id' => 'Distribusi', 'en' => 'Distribution'], 'v' => ['id' => 'PT Ulam Nusantara Jaya', 'en' => 'PT Ulam Nusantara Jaya']],
        ],
    ],
];
