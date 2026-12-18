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
     * @return list<array<string, mixed>>
     */
    public static function products(?string $category = null): array
    {
        $products = config('ulam.products', []);

        if ($category === null || $category === '' || $category === 'all') {
            return $products;
        }

        return array_values(array_filter(
            $products,
            fn (array $product): bool => ($product['category'] ?? null) === $category
        ));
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
