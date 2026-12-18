<?php

/*
|--------------------------------------------------------------------------
| Recipes (From Sea to Table)
|--------------------------------------------------------------------------
|
| Static structured content (phase 1, no database). Bilingual values use
| ['en' => ..., 'id' => ...] and are resolved with the tr() helper.
|
*/

return [
    [
        'slug' => 'nasi-goreng-tuna',
        'title' => [
            'en' => 'Ulam Tuna Fried Rice',
            'id' => 'Nasi Goreng Tuna Ulam',
        ],
        'time' => [
            'en' => '25 MIN · 2 SERVINGS',
            'id' => '25 MENIT · 2 PORSI',
        ],
        'img' => '/assets/images/Recipe/rice.webp',
        'product_used' => 'Isabella / Frabelle Canned Tuna 180g',
        'summary' => [
            'en' => 'A savory, protein-rich Indonesian comfort classic elevated with flaky canned tuna and aromatic shallots.',
            'id' => 'Inspirasi resep rumahan klasik yang gurih dan kaya protein dengan tuna kaleng pilihan serta aroma bawang yang harum.',
        ],
        'ingredients' => [
            'en' => [
                '2 plates of chilled cooked rice',
                '1 can (180g) Ulam Tuna (Isabella or Frabelle), drained slightly',
                '2 cloves garlic, finely minced',
                '3 shallots, thinly sliced',
                '1 egg & 1 stalk spring onion, chopped',
                '1 tbsp sweet soy sauce, cooking oil, salt, and pepper to taste',
            ],
            'id' => [
                '2 piring nasi putih dingin',
                '1 kaleng tuna 180 g (Isabella / Frabelle), tiriskan secukupnya',
                '2 siung bawang putih, cincang halus',
                '3 butir bawang merah, iris tipis',
                '1 butir telur & 1 batang daun bawang, iris',
                '1 sdm kecap manis, minyak goreng, garam, dan lada secukupnya',
            ],
        ],
        'steps' => [
            'en' => [
                'Sauté sliced shallots and minced garlic in a hot wok until fragrant.',
                'Push aromatics aside, crack in the egg, and scramble until set.',
                'Fold in the canned tuna gently, then add chilled rice and sweet soy sauce.',
                'Stir-fry over high heat until evenly heated; adjust seasoning to match your chosen tuna flavor.',
                'Garnish with chopped spring onions and serve warm.',
            ],
            'id' => [
                'Tumis bawang merah dan bawang putih hingga harum.',
                'Masukkan telur, lalu orak-arik hingga matang.',
                'Tambahkan tuna, aduk perlahan. Masukkan nasi dingin dan kecap manis.',
                'Aduk di atas api besar hingga panas merata. Sesuaikan bumbu dengan varian rasa tuna.',
                'Taburkan daun bawang dan sajikan selagi hangat.',
            ],
        ],
    ],
    [
        'slug' => 'spaghetti-tuna-pedas',
        'title' => [
            'en' => 'Spicy Aglio Olio Tuna Spaghetti',
            'id' => 'Spaghetti Tuna Pedas',
        ],
        'time' => [
            'en' => '20 MIN · 2 SERVINGS',
            'id' => '20 MENIT · 2 PORSI',
        ],
        'img' => '/assets/images/Recipe/pasta.webp',
        'product_used' => 'Tuna Royale / Frabelle Tuna Chunks 180g',
        'summary' => [
            'en' => 'Al dente spaghetti tossed with garlic, red chili, and tender tuna chunks—ready in 20 minutes for weeknights or cafe menus.',
            'id' => 'Spaghetti al dente berpadu bawang putih, cabai, dan potongan tuna lembut—praktis 20 menit untuk menu harian maupun kafe.',
        ],
        'ingredients' => [
            'en' => [
                '200g spaghetti',
                '1 can (180g) Ulam Tuna Chunks (Tuna Royale or Frabelle)',
                '3 cloves garlic, minced',
                '2 tbsp olive or sunflower oil, fresh chili to taste',
                'Salt, cracked black pepper, and fresh parsley',
            ],
            'id' => [
                '200 g spaghetti',
                '1 kaleng tuna 180 g (Tuna Royale / Frabelle)',
                '3 siung bawang putih, cincang',
                '2 sdm minyak, cabai segar sesuai selera',
                'Garam, lada hitam, dan daun peterseli secukupnya',
            ],
        ],
        'steps' => [
            'en' => [
                'Boil spaghetti according to package directions until al dente; reserve 3 tbsp of pasta water.',
                'Sauté minced garlic and chili in oil over medium-low heat until aromatic.',
                'Add tuna chunks and toss gently until warmed through.',
                'Add spaghetti and reserved pasta water; toss until glossy and coated.',
                'Season to taste, finish with chopped parsley, and serve immediately.',
            ],
            'id' => [
                'Rebus spaghetti sesuai petunjuk kemasan hingga al dente. Sisihkan sedikit air rebusan.',
                'Tumis bawang putih dan cabai dengan minyak hingga harum.',
                'Masukkan tuna dan aduk perlahan hingga panas merata.',
                'Tambahkan spaghetti serta sedikit air rebusan pasta, aduk hingga menyatu.',
                'Koreksi rasa, taburkan peterseli cincang, dan sajikan.',
            ],
        ],
    ],
    [
        'slug' => 'tuna-sandwich-panggang',
        'title' => [
            'en' => 'Golden Grilled Tuna Melt Sandwich',
            'id' => 'Tuna Sandwich Panggang',
        ],
        'time' => [
            'en' => '15 MIN · 2 SERVINGS',
            'id' => '15 MENIT · 2 PORSI',
        ],
        'img' => '/assets/images/Recipe/sandwich.webp',
        'product_used' => 'Pantai Manado / Isabella Canned Tuna',
        'summary' => [
            'en' => 'Crisp golden toasted bread filled with creamy seasoned tuna and melted cheese—an effortless breakfast or cafe favorite.',
            'id' => 'Roti panggang keemasan berisi paduan tuna lembut dan keju leleh—pilihan praktis untuk sarapan atau menu kafe.',
        ],
        'ingredients' => [
            'en' => [
                '4 slices of sandwich bread',
                '1 can (180g) Ulam Tuna, well drained',
                '2 tbsp mayonnaise',
                '1 tbsp finely diced onion',
                '2 slices cheddar cheese & cracked black pepper',
            ],
            'id' => [
                '4 lembar roti tawar',
                '1 kaleng tuna 180 g, tiriskan',
                '2 sdm mayones',
                '1 sdm bawang bombai cincang halus',
                '2 lembar keju cheddar dan lada secukupnya',
            ],
        ],
        'steps' => [
            'en' => [
                'Combine drained tuna, mayonnaise, diced onion, and black pepper in a bowl.',
                'Spread the tuna mixture generously onto bread and layer with cheese slices.',
                'Toast on a skillet over low heat, flipping once until both sides are golden brown and cheese melts.',
                'Slice diagonally and serve warm.',
            ],
            'id' => [
                'Campur tuna tiris, mayones, bawang bombai cincang, dan lada hingga rata.',
                'Letakkan isian tuna dan lembaran keju di antara dua lembar roti.',
                'Panggang di atas wajan dengan api kecil, balik hingga kedua sisi keemasan dan keju meleleh.',
                'Potong diagonal dan sajikan selagi hangat.',
            ],
        ],
    ],
];
