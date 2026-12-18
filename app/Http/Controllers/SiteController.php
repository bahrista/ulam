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
        $allowedCategories = ['all', 'frozen-tuna', 'canned-tuna', 'tilapia', 'crabmeat', 'food-service', 'seafood-trading'];
        $activeCategory = (string) $request->query('category', 'all');

        if (! in_array($activeCategory, $allowedCategories, true)) {
            $activeCategory = 'all';
        }

        return view('pages.products.index', [
            'activeCategory' => $activeCategory,
            'products' => UlamContent::products($activeCategory),
        ]);
    }

    public function productsShow(string $slug): View
    {
        $product = UlamContent::findProduct($slug);

        if ($product === null) {
            abort(404);
        }

        return view('pages.products.show', [
            'product' => $product,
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
