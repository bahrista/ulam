<?php

namespace App\Http\Controllers;

use App\Support\UlamContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'products' => UlamContent::products(),
            'certifications' => UlamContent::certifications(),
            'channels' => UlamContent::channels(),
            'recipes' => UlamContent::recipes(),
            'articles' => UlamContent::articles(),
            'comproChapters' => UlamContent::comproChapters(),
            'comproVideoUrl' => UlamContent::comproVideoUrl(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'facilities' => UlamContent::facilities(),
        ]);
    }

    public function productsIndex(Request $request): View
    {
        $categories = UlamContent::categories();
        $validCategories = array_keys($categories);

        $rawCategories = $request->query('categories', []);
        if (! is_array($rawCategories)) {
            $rawCategories = [$rawCategories];
        }

        $legacyCategory = (string) $request->query('category', '');
        if ($legacyCategory !== '' && $legacyCategory !== 'all') {
            $rawCategories[] = $legacyCategory;
        }

        $selectedCategories = array_values(array_unique(array_filter(
            $rawCategories,
            fn (mixed $cat): bool => is_string($cat) && in_array($cat, $validCategories, true)
        )));

        $searchQuery = trim((string) $request->query('q', ''));

        $allowedSorts = ['default', 'popular', 'name-asc', 'name-desc'];
        $activeSort = (string) $request->query('sort', 'default');

        if (! in_array($activeSort, $allowedSorts, true)) {
            $activeSort = 'default';
        }

        return view('pages.products.index', [
            'selectedCategories' => $selectedCategories,
            'activeCategory' => $selectedCategories[0] ?? 'all',
            'activeSort' => $activeSort,
            'searchQuery' => $searchQuery,
            'categories' => $categories,
            'categoryCounts' => UlamContent::categoryCounts(),
            'products' => UlamContent::products($selectedCategories, $activeSort, $searchQuery),
        ]);
    }

    public function productsShow(string $slug): View
    {
        $product = UlamContent::findProduct($slug);

        if ($product === null) {
            abort(404);
        }

        $productCategories = array_map(
            fn (string $cat): array => [
                'slug' => $cat,
                'label' => UlamContent::categoryLabel($cat),
            ],
            UlamContent::productCategories($product)
        );

        return view('pages.products.show', [
            'product' => $product,
            'productCategories' => $productCategories,
            'relatedProducts' => UlamContent::relatedProducts($product, 4),
        ]);
    }

    public function sustainability(): View
    {
        return view('pages.insight.sustainability', [
            'certifications' => UlamContent::certifications(),
        ]);
    }

    public function recipesIndex(): View
    {
        return view('pages.insight.recipes.index', [
            'recipes' => UlamContent::recipes(),
        ]);
    }

    public function recipesShow(string $slug): View
    {
        $recipe = UlamContent::findRecipe($slug);

        if ($recipe === null) {
            abort(404);
        }

        return view('pages.insight.recipes.show', [
            'recipe' => $recipe,
        ]);
    }

    public function articlesIndex(): View
    {
        return view('pages.insight.articles.index', [
            'articles' => UlamContent::articles(),
        ]);
    }

    public function articlesShow(string $slug): View
    {
        $article = UlamContent::findArticle($slug);

        if ($article === null) {
            abort(404);
        }

        return view('pages.insight.articles.show', [
            'article' => $article,
        ]);
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, ['en', 'id'], true)) {
            $locale = 'id';
        }

        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        return redirect()->back(fallback: route('home'))
            ->with('toast', __('site.common.language_switched'));
    }
}
