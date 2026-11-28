<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageContentDefaults;
use Illuminate\View\View;

class MitraController extends Controller
{
    public function index(): View
    {
        $page = Page::query()->where('slug', 'mitra')->first();
        $defaults = PageContentDefaults::mitra();

        $sectionsId = array_merge($defaults['sections']['id'], $page?->sections['id'] ?? []);
        $sectionsEn = array_merge($defaults['sections']['en'], $page?->sections['en'] ?? []);

        return view('public.mitra', [
            'pageTitleId' => $page?->title_id ?: $defaults['title_id'],
            'pageTitleEn' => $page?->title_en ?: $defaults['title_en'],
            'metaDescription' => $page?->meta_description_id ?: $defaults['meta_description_id'],
            'sectionsId' => $sectionsId,
            'sectionsEn' => $sectionsEn,
        ]);
    }
}
