<?php

/*
|--------------------------------------------------------------------------
| Recipes — Dapur Ulam
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['id' => ..., 'en' => ...] and are resolved with the UlamContent::tr() helper.
|
*/

return [
    [
        'slug' => 'nasi-goreng-tuna',
        'tag' => [
            'id' => 'Dapur Ulam · Anti-Gagal',
            'en' => 'Dapur Ulam · Easy Meal',
        ],
        'title' => [
            'id' => 'Nasi Goreng Tuna Ulam',
            'en' => 'Ulam Tuna Fried Rice',
        ],
        'time' => [
            'id' => '25 MENIT · 2 PORSI',
            'en' => '25 MIN · 2 SERVINGS',
        ],
        'img' => '/assets/images/Recipe/rice.webp',
        'product_used' => 'Isabella / Frabelle dari Ulam (180g)',
        'summary' => [
            'id' => 'Menu andalan anti-ribet untuk Ulamara! Nasi goreng gurih kaya protein pakai Isabella Sambal Goreng atau Frabelle—pas untuk makan malam hangat maupun bekal Si Kecil.',
            'en' => 'A fuss-free favorite! Savory, protein-rich fried rice using Isabella or Frabelle tuna—perfect for quick weeknight dinners or kids’ lunchboxes.',
        ],
        'ingredients' => [
            'id' => [
                '2 piring nasi putih dingin',
                '1 kaleng (180g) Isabella atau Frabelle dari Ulam, tiriskan secukupnya',
                '2 siung bawang putih, cincang halus',
                '3 butir bawang merah, iris tipis',
                '1 butir telur & 1 batang daun bawang, iris',
                '1 sdm kecap manis, minyak goreng, garam, dan lada secukupnya',
            ],
            'en' => [
                '2 plates of chilled cooked rice',
                '1 can (180g) Isabella or Frabelle by Ulam, drained slightly',
                '2 cloves garlic, finely minced',
                '3 shallots, thinly sliced',
                '1 egg & 1 stalk spring onion, chopped',
                '1 tbsp sweet soy sauce, cooking oil, salt, and pepper to taste',
            ],
        ],
        'steps' => [
            'id' => [
                'Tumis bawang merah dan bawang putih hingga harum.',
                'Masukkan telur, lalu orak-arik hingga matang merata.',
                'Tambahkan tuna Isabella atau Frabelle dari Ulam, aduk perlahan agar potongan tetap utuh. Masukkan nasi dingin dan kecap manis.',
                'Masak di atas api besar hingga panas merata. Sesuaikan bumbu bila memakai varian Sambal Goreng atau Saus Woku.',
                'Taburkan daun bawang dan sajikan hangat untuk Keluarga Indonesia.',
            ],
            'en' => [
                'Sauté sliced shallots and minced garlic in a hot wok until fragrant.',
                'Push aromatics aside, crack in the egg, and scramble until set.',
                'Fold in Ulam tuna gently, then add chilled rice and sweet soy sauce.',
                'Stir-fry over high heat until evenly heated; adjust seasoning to match your chosen flavor.',
                'Garnish with chopped spring onions and serve warm.',
            ],
        ],
    ],
    [
        'slug' => 'spaghetti-tuna-pedas',
        'tag' => [
            'id' => 'Dapur Ulam · Praktis 20 Menit',
            'en' => 'Dapur Ulam · 20-Min Dish',
        ],
        'title' => [
            'id' => 'Spaghetti Tuna Pedas',
            'en' => 'Spicy Aglio Olio Tuna Spaghetti',
        ],
        'time' => [
            'id' => '20 MENIT · 2 PORSI',
            'en' => '20 MIN · 2 SERVINGS',
        ],
        'img' => '/assets/images/Recipe/pasta.webp',
        'product_used' => 'Tuna Royale / Frabelle dari Ulam (180g)',
        'summary' => [
            'id' => 'Bikin pasta ala kafe di rumah dalam 20 menit! Potongan 70% tuna asli dari Tuna Royale Chili berpadu bawang putih harum—hemat di kantong, spesial di meja makan.',
            'en' => 'Cafe-style pasta at home in 20 minutes! Real tuna chunks from Tuna Royale or Frabelle tossed with aromatic garlic and chili.',
        ],
        'ingredients' => [
            'id' => [
                '200 g spaghetti',
                '1 kaleng (180g) Tuna Royale atau Frabelle dari Ulam',
                '3 siung bawang putih, cincang',
                '2 sdm minyak bunga matahari / zaitun, cabai segar sesuai selera',
                'Garam, lada hitam, dan daun peterseli secukupnya',
            ],
            'en' => [
                '200g spaghetti',
                '1 can (180g) Tuna Royale or Frabelle by Ulam',
                '3 cloves garlic, minced',
                '2 tbsp sunflower or olive oil, fresh chili to taste',
                'Salt, cracked black pepper, and fresh parsley',
            ],
        ],
        'steps' => [
            'id' => [
                'Rebus spaghetti sesuai petunjuk kemasan hingga al dente. Sisihkan 3 sdm air rebusan.',
                'Tumis bawang putih dan cabai dengan minyak hingga harum dan tidak gosong.',
                'Masukkan potongan Tuna Royale atau Frabelle dari Ulam, aduk perlahan hingga hangat merata.',
                'Tambahkan spaghetti serta sedikit air rebusan pasta agar bumbu menempel lembut.',
                'Koreksi rasa, taburkan peterseli cincang, dan sajikan selagi hangat.',
            ],
            'en' => [
                'Boil spaghetti until al dente; reserve 3 tbsp of pasta water.',
                'Sauté minced garlic and chili in oil over medium-low heat until aromatic.',
                'Add tuna chunks and toss gently until warmed through.',
                'Add spaghetti and reserved pasta water; toss until glossy and coated.',
                'Season to taste, finish with chopped parsley, and serve immediately.',
            ],
        ],
    ],
    [
        'slug' => 'tuna-sandwich-panggang',
        'tag' => [
            'id' => 'Dapur Ulam · Ide Bekal Si Kecil',
            'en' => 'Dapur Ulam · Lunchbox Idea',
        ],
        'title' => [
            'id' => 'Tuna Sandwich Panggang',
            'en' => 'Golden Grilled Tuna Melt Sandwich',
        ],
        'time' => [
            'id' => '15 MENIT · 2 PORSI',
            'en' => '15 MIN · 2 SERVINGS',
        ],
        'img' => '/assets/images/Recipe/sandwich.webp',
        'product_used' => 'Isabella / Frabelle dari Ulam (180g)',
        'summary' => [
            'id' => 'Sarapan dan bekal sekolah favorit Si Kecil yang siap dalam 15 menit. Roti panggang renyah berpadu isian tuna lembut yang gurih dan keju leleh penuh gizi.',
            'en' => 'A 15-minute breakfast and school lunchbox favorite—crisp golden toasted bread filled with creamy seasoned tuna and melted cheese.',
        ],
        'ingredients' => [
            'id' => [
                '4 lembar roti tawar',
                '1 kaleng (180g) Isabella Minyak Nabati atau Frabelle dari Ulam, tiriskan',
                '2 sdm mayones',
                '1 sdm bawang bombai cincang halus (opsional)',
                '2 lembar keju cheddar dan lada secukupnya',
            ],
            'en' => [
                '4 slices of sandwich bread',
                '1 can (180g) Isabella or Frabelle by Ulam, well drained',
                '2 tbsp mayonnaise',
                '1 tbsp finely diced onion (optional)',
                '2 slices cheddar cheese & cracked black pepper',
            ],
        ],
        'steps' => [
            'id' => [
                'Campur tuna tiris, mayones, bawang bombai cincang, dan sedikit lada hingga rata.',
                'Oleskan isian tuna secukupnya di atas roti, lalu tumpuk dengan keju cheddar.',
                'Panggang di teflon api kecil hingga kedua sisi keemasan dan keju meleleh sempurna.',
                'Potong diagonal agar mudah digenggam Si Kecil, lalu sajikan selagi hangat.',
            ],
            'en' => [
                'Combine drained tuna, mayonnaise, diced onion, and black pepper in a bowl.',
                'Spread the tuna mixture generously onto bread and layer with cheese slices.',
                'Toast on a skillet over low heat until golden brown and cheese melts.',
                'Slice diagonally and serve warm.',
            ],
        ],
    ],
];
