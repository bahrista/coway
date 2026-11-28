<?php

namespace App\Http\Controllers\Public;

use App\Enums\ProductCategory;
use App\Enums\PromoPlacement;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Services\PageContentDefaults;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $page = Page::query()->where('slug', 'home')->first();
        $defaults = PageContentDefaults::home();

        $sectionsId = array_merge($defaults['sections']['id'], $page?->sections['id'] ?? []);
        $sectionsEn = array_merge($defaults['sections']['en'], $page?->sections['en'] ?? []);
        $faqs = $page?->sections['faqs'] ?? $defaults['sections']['faqs'];

        $bannerPromos = Promo::query()
            ->where('placement', PromoPlacement::Banner)
            ->ordered()
            ->get();

        $galleryPromos = Promo::query()
            ->where('placement', PromoPlacement::Gallery)
            ->ordered()
            ->get();

        $products = Product::query()->ordered()->get();

        $productCatalog = $products->values()->map(function (Product $product, int $index): array {
            $categoryKey = $product->category->value;
            $labelId = $product->category->labelId();
            $labelEn = $product->category->label();
            $number = $product->sort_order > 0 ? $product->sort_order : ($index + 1);

            return [
                'id' => strtoupper($categoryKey).'-'.$product->id,
                'category' => $categoryKey,
                'name_id' => $labelId.' — Katalog #'.$number,
                'name_en' => $labelEn.' — Catalog #'.$number,
                'image' => $product->imageUrl(),
            ];
        })->all();

        $categoryCounts = [
            'water' => $products->where('category', ProductCategory::WaterPurifier)->count(),
            'air' => $products->where('category', ProductCategory::AirPurifier)->count(),
            'others' => $products->where('category', ProductCategory::Others)->count(),
        ];

        return view('public.home', [
            'pageTitleId' => $page?->title_id ?: $defaults['title_id'],
            'pageTitleEn' => $page?->title_en ?: $defaults['title_en'],
            'metaDescription' => $page?->meta_description_id ?: $defaults['meta_description_id'],
            'sectionsId' => $sectionsId,
            'sectionsEn' => $sectionsEn,
            'faqs' => $faqs,
            'bannerPromos' => $bannerPromos,
            'galleryPromos' => $galleryPromos,
            'productCatalog' => $productCatalog,
            'categoryCounts' => $categoryCounts,
        ]);
    }
}
