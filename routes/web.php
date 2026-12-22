<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

// Public News & Blogging Routes for scoranews.com
Route::get('/', [NewsController::class, 'home'])->name('home');
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');
Route::post('/news/{article:slug}/comments', [NewsController::class, 'storeComment'])->name('news.comments.store');

Route::get('/category/{category:slug}', [NewsController::class, 'category'])->name('news.category');
Route::get('/tag/{tag:slug}', [NewsController::class, 'tag'])->name('news.tag');
Route::get('/author/{user}', [NewsController::class, 'author'])->name('news.author');
Route::get('/search', [NewsController::class, 'search'])->name('news.search');

Route::post('/newsletter/subscribe', [NewsController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/about', [NewsController::class, 'about'])->name('news.about');
Route::get('/contact', [NewsController::class, 'contact'])->name('news.contact');
Route::post('/contact', [NewsController::class, 'submitContact'])->name('news.contact.submit');

// Syndication & SEO
Route::get('/feed', [NewsController::class, 'feed'])->name('news.feed');
Route::get('/sitemap.xml', [NewsController::class, 'sitemap'])->name('news.sitemap');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Password Reset
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Editorial Admin Dashboard
Route::middleware(['auth', 'editorial'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('articles', AdminArticleController::class)->except(['show']);

        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}/toggle', [AdminCommentController::class, 'toggle'])->name('comments.toggle');
        Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

        Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [AdminSubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });
