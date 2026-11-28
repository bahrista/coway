<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageContentDefaults;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->with('editor')->orderBy('id')->get();

        return view('admin.pages.index', [
            'pages' => $pages,
        ]);
    }

    public function edit(Page $page): View
    {
        $defaults = $page->slug === 'mitra'
            ? PageContentDefaults::mitra()
            : PageContentDefaults::home();

        $sections = $page->sections ?? [];
        $sections['id'] = array_merge($defaults['sections']['id'], $sections['id'] ?? []);
        $sections['en'] = array_merge($defaults['sections']['en'], $sections['en'] ?? []);

        if ($page->slug === 'home' && empty($sections['faqs'])) {
            $sections['faqs'] = $defaults['sections']['faqs'];
        }

        return view('admin.pages.edit', [
            'page' => $page,
            'sections' => $sections,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'meta_description_id' => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'sections_id' => ['required', 'array'],
            'sections_id.*' => ['nullable', 'string', 'max:5000'],
            'sections_en' => ['required', 'array'],
            'sections_en.*' => ['nullable', 'string', 'max:5000'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.q_id' => ['nullable', 'string', 'max:500'],
            'faqs.*.a_id' => ['nullable', 'string', 'max:3000'],
            'faqs.*.q_en' => ['nullable', 'string', 'max:500'],
            'faqs.*.a_en' => ['nullable', 'string', 'max:3000'],
        ]);

        $sections = [
            'id' => $validated['sections_id'],
            'en' => $validated['sections_en'],
        ];

        if ($page->slug === 'home') {
            $faqs = [];

            foreach ($validated['faqs'] ?? [] as $faq) {
                $qId = trim((string) ($faq['q_id'] ?? ''));
                $aId = trim((string) ($faq['a_id'] ?? ''));
                $qEn = trim((string) ($faq['q_en'] ?? ''));
                $aEn = trim((string) ($faq['a_en'] ?? ''));

                if ($qId !== '' || $aId !== '') {
                    $faqs[] = [
                        'q_id' => $qId,
                        'a_id' => $aId,
                        'q_en' => $qEn !== '' ? $qEn : $qId,
                        'a_en' => $aEn !== '' ? $aEn : $aId,
                    ];
                }
            }

            $sections['faqs'] = $faqs;
        }

        $page->update([
            'title_id' => $validated['title_id'],
            'title_en' => $validated['title_en'],
            'meta_description_id' => $validated['meta_description_id'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'sections' => $sections,
            'updated_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Konten halaman "'.ucfirst($page->slug).'" berhasil diperbarui.');
    }
}
