<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductCategory;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'pages' => Page::query()->count(),
                'articles_total' => Article::query()->count(),
                'articles_published' => Article::query()->published()->count(),
                'products_total' => Product::query()->count(),
                'products_water' => Product::query()->where('category', ProductCategory::WaterPurifier)->count(),
                'products_air' => Product::query()->where('category', ProductCategory::AirPurifier)->count(),
                'products_others' => Product::query()->where('category', ProductCategory::Others)->count(),
                'promos_total' => Promo::query()->count(),
                'users_total' => User::query()->count(),
            ],
            'recentArticles' => Article::query()->with('author')->latest()->limit(5)->get(),
        ]);
    }
}
