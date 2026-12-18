<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Subscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'total_views' => (int) Article::sum('views_count'),
            'categories_count' => Category::count(),
            'comments_count' => Comment::count(),
            'subscribers_count' => Subscriber::where('is_active', true)->count(),
        ];

        $recentArticles = Article::with(['category', 'author'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        $recentComments = Comment::with('article')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArticles', 'recentComments'));
    }
}
