<?php

namespace App\Support;

use Illuminate\Support\Facades\App;

class UlamContent
{
    /**
     * Resolve a bilingual array value (['en' => ..., 'id' => ...]) or return plain string.
     *
     * @param  array<string, mixed>|string|null  $value
     */
    public static function tr(array|string|null $value, ?string $locale = null): mixed
    {
        if ($value === null || is_string($value)) {
            return $value ?? '';
        }

        $lang = $locale ?? App::getLocale();

        if (array_key_exists($lang, $value)) {
            return $value[$lang];
        }

        return $value['id'] ?? $value['en'] ?? '';
    }

    /**
     * Check whether a public asset path exists on disk.
     */
    public static function assetExists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        $relative = ltrim($path, '/');

        return is_file(public_path($relative));
    }

    /**
     * Detect an official company profile video file in public/assets/video if present.
     */
    public static function comproVideoUrl(): ?string
    {
        $directory = public_path('assets/video');

        if (! is_dir($directory)) {
            return null;
        }

        $matches = glob($directory.'/*.{mp4,webm,mov}', GLOB_BRACE) ?: [];

        if ($matches === []) {
            return null;
        }

        return '/assets/video/'.basename($matches[0]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function site(): array
    {
        return config('ulam.site', []);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function categories(): array
    {
        return config('ulam.categories', []);
    }

    /**
     * Resolve all category slugs assigned to a product.
     *
     * @param  array<string, mixed>  $product
     * @return list<string>
     */
    public static function productCategories(array $product): array
    {
        $categories = $product['categories'] ?? null;
        if (is_array($categories) && $categories !== []) {
            return array_values(array_unique(array_filter(
                $categories,
                fn (mixed $cat): bool => is_string($cat) && $cat !== ''
            )));
        }

        $primary = $product['category'] ?? null;

        return is_string($primary) && $primary !== '' ? [$primary] : [];
    }

    public static function categoryLabel(string $slug, ?string $locale = null): string
    {
        $category = self::categories()[$slug] ?? null;
        if (is_array($category) && isset($category['label'])) {
            return (string) self::tr($category['label'], $locale);
        }

        return $slug;
    }

    /**
     * @param  array<int, string>|string|null  $categories
     * @return list<array<string, mixed>>
     */
    public static function products(array|string|null $categories = null, ?string $sort = null, ?string $search = null): array
    {
        $products = config('ulam.products', []);

        $selectedCategories = [];
        if (is_string($categories)) {
            if ($categories !== '' && $categories !== 'all') {
                $selectedCategories = [$categories];
            }
        } elseif (is_array($categories)) {
            $selectedCategories = array_values(array_unique(array_filter(
                $categories,
                fn (mixed $cat): bool => is_string($cat) && $cat !== '' && $cat !== 'all'
            )));
        }

        if ($selectedCategories !== []) {
            $products = array_values(array_filter(
                $products,
                fn (array $product): bool => array_intersect($selectedCategories, self::productCategories($product)) !== []
            ));
        }

        $query = trim((string) ($search ?? ''));
        if ($query !== '') {
            $products = array_values(array_filter($products, function (array $product) use ($query): bool {
                $haystacks = [
                    (string) ($product['name'] ?? ''),
                    (string) ($product['slug'] ?? ''),
                    (string) self::tr($product['subtitle'] ?? null, 'id'),
                    (string) self::tr($product['subtitle'] ?? null, 'en'),
                    (string) self::tr($product['spec_short'] ?? null, 'id'),
                    (string) self::tr($product['spec_short'] ?? null, 'en'),
                    (string) self::tr($product['desc'] ?? null, 'id'),
                    (string) self::tr($product['desc'] ?? null, 'en'),
                ];

                foreach (self::productCategories($product) as $catSlug) {
                    $haystacks[] = self::categoryLabel($catSlug, 'id');
                    $haystacks[] = self::categoryLabel($catSlug, 'en');
                }

                foreach ($haystacks as $text) {
                    if ($text !== '' && mb_stripos($text, $query) !== false) {
                        return true;
                    }
                }

                return false;
            }));
        }

        if ($sort === 'popular') {
            $indexed = [];
            foreach (array_values($products) as $idx => $product) {
                $rank = ($product['tier'] ?? '') === 'hero'
                    ? 0
                    : ((($product['home_featured'] ?? false) === true) ? 1 : 2);
                $indexed[] = ['rank' => $rank, 'idx' => $idx, 'product' => $product];
            }
            usort($indexed, function (array $a, array $b): int {
                if ($a['rank'] !== $b['rank']) {
                    return $a['rank'] <=> $b['rank'];
                }

                return $a['idx'] <=> $b['idx'];
            });
            $products = array_column($indexed, 'product');
        } elseif ($sort === 'name-asc') {
            usort($products, fn (array $a, array $b): int => strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? '')));
        } elseif ($sort === 'name-desc') {
            usort($products, fn (array $a, array $b): int => strcasecmp((string) ($b['name'] ?? ''), (string) ($a['name'] ?? '')));
        }

        return array_values($products);
    }

    /**
     * @return array<string, int>
     */
    public static function categoryCounts(): array
    {
        $all = self::products();
        $counts = ['all' => count($all)];

        foreach (array_keys(self::categories()) as $categoryKey) {
            $counts[$categoryKey] = count(array_filter(
                $all,
                fn (array $product): bool => in_array($categoryKey, self::productCategories($product), true)
            ));
        }

        return $counts;
    }

    /**
     * @param  array<string, mixed>  $product
     * @return list<array<string, mixed>>
     */
    public static function relatedProducts(array $product, int $limit = 4): array
    {
        $slug = (string) ($product['slug'] ?? '');
        $targetCategories = self::productCategories($product);
        $primaryCategory = $targetCategories[0] ?? null;

        $scored = [];
        foreach (self::products() as $candidate) {
            if (($candidate['slug'] ?? '') === $slug) {
                continue;
            }

            $candidateCats = self::productCategories($candidate);
            $overlap = count(array_intersect($targetCategories, $candidateCats));
            if ($overlap === 0) {
                continue;
            }

            $primaryBonus = ($primaryCategory !== null && in_array($primaryCategory, $candidateCats, true)) ? 10 : 0;
            $scored[] = [
                'score' => $primaryBonus + $overlap,
                'product' => $candidate,
            ];
        }

        usort($scored, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return array_slice(array_column($scored, 'product'), 0, $limit);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findProduct(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if (($product['slug'] ?? null) === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function certifications(): array
    {
        return config('ulam.certifications', []);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function channels(): array
    {
        return config('ulam.channels', []);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function recipes(): array
    {
        return config('ulam.recipes', []);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findRecipe(string $slug): ?array
    {
        foreach (self::recipes() as $recipe) {
            if (($recipe['slug'] ?? null) === $slug) {
                return $recipe;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function articles(): array
    {
        return config('ulam.articles', []);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findArticle(string $slug): ?array
    {
        foreach (self::articles() as $article) {
            if (($article['slug'] ?? null) === $slug) {
                return $article;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function facilities(): array
    {
        return config('ulam.facilities', []);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function comproChapters(): array
    {
        return config('ulam.compro_chapters', []);
    }
}
