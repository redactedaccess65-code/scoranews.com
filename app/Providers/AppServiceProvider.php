<?php

namespace App\Providers;

use App\Mail\ResendHttpTransport;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Mail;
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
        Mail::extend('resend', function (array $config = []) {
            $key = $config['key'] ?? config('services.resend.key') ?? config('mail.mailers.smtp.password');

            return new ResendHttpTransport((string) $key);
        });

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
