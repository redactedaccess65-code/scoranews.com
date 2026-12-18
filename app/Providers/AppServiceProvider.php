<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.admin'], function ($view): void {
            if (! Schema::hasTable('categories') || ! Schema::hasTable('articles')) {
                $view->with('navCategories', collect());
                $view->with('breakingHeadlines', collect());

                return;
            }

            $navCategories = Category::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            $breakingHeadlines = Article::query()
                ->published()
                ->breaking()
                ->orderByDesc('published_at')
                ->take(6)
                ->get(['id', 'title', 'slug', 'published_at']);

            $view->with('navCategories', $navCategories);
            $view->with('breakingHeadlines', $breakingHeadlines);
        });
    }
}
