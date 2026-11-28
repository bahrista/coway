@extends('layouts.admin')

@section('title', 'Edit Halaman: '.ucfirst($page->slug))

@section('content')
    @php
        $idFields = $sections['id'] ?? [];
        $enFields = $sections['en'] ?? [];
        $faqs = $sections['faqs'] ?? [];

        $homeFieldLabels = [
            'hero_headline' => 'Hero — Headline',
            'hero_subheadline' => 'Hero — Sub Headline',
            'hero_tagline' => 'Hero — Tagline Pill',
            'prob_eyebrow' => 'Section Problem — Eyebrow',
            'prob_headline' => 'Section Problem — Headline',
            'prob_desc' => 'Section Problem — Deskripsi',
            'prob_1_title' => 'Problem Card 1 — Judul',
            'prob_1_desc' => 'Problem Card 1 — Deskripsi',
            'prob_2_title' => 'Problem Card 2 — Judul',
            'prob_2_desc' => 'Problem Card 2 — Deskripsi',
            'prob_3_title' => 'Problem Card 3 — Judul',
            'prob_3_desc' => 'Problem Card 3 — Deskripsi',
            'sol_eyebrow' => 'Section Solution — Eyebrow',
            'sol_headline' => 'Section Solution — Headline',
            'sol_desc' => 'Section Solution — Deskripsi',
            'sol_1_tag' => 'Solution 1 — Badge',
            'sol_1_title' => 'Solution 1 — Judul',
            'sol_1_desc' => 'Solution 1 — Deskripsi',
            'sol_1_chip_1' => 'Solution 1 — Chip 1',
            'sol_1_chip_2' => 'Solution 1 — Chip 2',
            'sol_1_chip_3' => 'Solution 1 — Chip 3',
            'sol_hl_tag' => 'Highlight CODY — Badge',
            'sol_hl_title' => 'Highlight CODY — Judul',
            'sol_hl_desc' => 'Highlight CODY — Deskripsi',
            'sol_hl_stat1_val' => 'Highlight CODY — Stat 1 Value',
            'sol_hl_stat1_lbl' => 'Highlight CODY — Stat 1 Label',
            'sol_hl_stat2_val' => 'Highlight CODY — Stat 2 Value',
            'sol_hl_stat2_lbl' => 'Highlight CODY — Stat 2 Label',
            'sol_2_tag' => 'Solution 2 — Badge',
            'sol_2_title' => 'Solution 2 — Judul',
            'sol_2_desc' => 'Solution 2 — Deskripsi',
            'sol_2_chip_1' => 'Solution 2 — Chip 1',
            'sol_2_chip_2' => 'Solution 2 — Chip 2',
            'sol_2_chip_3' => 'Solution 2 — Chip 3',
            'sol_3_tag' => 'Solution 3 — Badge',
            'sol_3_title' => 'Solution 3 — Judul',
            'sol_3_desc' => 'Solution 3 — Deskripsi',
            'sol_3_chip_1' => 'Solution 3 — Chip 1',
            'sol_3_chip_2' => 'Solution 3 — Chip 2',
            'sol_3_chip_3' => 'Solution 3 — Chip 3',
            'prod_eyebrow' => 'Section Produk — Eyebrow',
            'prod_headline' => 'Section Produk — Headline',
            'prod_desc' => 'Section Produk — Deskripsi',
            'cta_eyebrow' => 'Section CTA — Eyebrow',
            'cta_headline' => 'Section CTA — Headline',
            'cta_desc' => 'Section CTA — Deskripsi',
            'cta_benefit_1' => 'CTA — Keunggulan 1',
            'cta_benefit_2' => 'CTA — Keunggulan 2',
            'cta_benefit_3' => 'CTA — Keunggulan 3',
            'cta_benefit_4' => 'CTA — Keunggulan 4',
            'cta_form_title' => 'CTA Form — Judul',
            'cta_form_subtitle' => 'CTA Form — Subjudul',
            'faq_eyebrow' => 'Section FAQ — Eyebrow',
            'faq_headline' => 'Section FAQ — Headline',
            'faq_desc' => 'Section FAQ — Deskripsi',
        ];

        $mitraFieldLabels = [
            'hero_eyebrow' => 'Hero — Eyebrow',
            'hero_headline' => 'Hero — Headline',
            'hero_subheadline' => 'Hero — Sub Headline',
            'hero_tagline' => 'Hero — Tagline Pill',
            'about_eyebrow' => 'Keunggulan — Eyebrow',
            'about_headline' => 'Keunggulan — Headline',
            'about_desc' => 'Keunggulan — Deskripsi',
            'benefit_1_title' => 'Keunggulan 1 — Judul',
            'benefit_1_desc' => 'Keunggulan 1 — Deskripsi',
            'benefit_2_title' => 'Keunggulan 2 — Judul',
            'benefit_2_desc' => 'Keunggulan 2 — Deskripsi',
            'benefit_3_title' => 'Keunggulan 3 — Judul',
            'benefit_3_desc' => 'Keunggulan 3 — Deskripsi',
            'benefit_4_title' => 'Keunggulan 4 — Judul',
            'benefit_4_desc' => 'Keunggulan 4 — Deskripsi',
            'steps_eyebrow' => 'Alur Daftar — Eyebrow',
            'steps_headline' => 'Alur Daftar — Headline',
            'step_1_title' => 'Langkah 1 — Judul',
            'step_1_desc' => 'Langkah 1 — Deskripsi',
            'step_2_title' => 'Langkah 2 — Judul',
            'step_2_desc' => 'Langkah 2 — Deskripsi',
            'step_3_title' => 'Langkah 3 — Judul',
            'step_3_desc' => 'Langkah 3 — Deskripsi',
            'cta_eyebrow' => 'CTA Daftar — Eyebrow',
            'cta_headline' => 'CTA Daftar — Headline',
            'cta_desc' => 'CTA Daftar — Deskripsi',
            'cta_btn' => 'CTA Daftar — Teks Tombol',
        ];

        $fieldMap = $page->slug === 'mitra' ? $mitraFieldLabels : $homeFieldLabels;
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.pages.index') }}" class="text-xs font-bold text-[#0068B5] hover:underline">← Kembali ke Daftar Pages</a>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Editor Halaman {{ ucfirst($page->slug) }}</h2>
        </div>
        <a href="{{ $page->slug === 'home' ? route('home') : route('mitra') }}" target="_blank"
           class="px-4 py-2 rounded-xl text-xs font-bold text-[#0068B5] bg-white border border-slate-200 hover:border-[#00A8E1]">
            Lihat Halaman Publik ↗
        </a>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SEO & Page Title -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">Informasi Halaman &amp; SEO</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Halaman (Indonesia)</label>
                    <input type="text" name="title_id" value="{{ old('title_id', $page->title_id) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Page Title (English)</label>
                    <input type="text" name="title_en" value="{{ old('title_en', $page->title_en) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Description (Indonesia)</label>
                    <textarea name="meta_description_id" rows="2"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20">{{ old('meta_description_id', $page->meta_description_id) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Description (English)</label>
                    <textarea name="meta_description_en" rows="2"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20">{{ old('meta_description_en', $page->meta_description_en) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Bilingual Language Tabs -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Konten Teks Section</h3>
                <div class="inline-flex p-1 rounded-full bg-slate-100 border border-slate-200">
                    <button type="button" data-page-tab="id" class="page-lang-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#00A8E1] text-white">Bahasa Indonesia</button>
                    <button type="button" data-page-tab="en" class="page-lang-tab px-4 py-1.5 rounded-full text-xs font-bold text-slate-600">English</button>
                </div>
            </div>

            <!-- ID Fields -->
            <div id="page-panel-id" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($fieldMap as $key => $label)
                    @php $isLong = str_contains($key, 'desc') || str_contains($key, 'subtitle') || str_contains($key, 'subheadline'); @endphp
                    <div class="{{ $isLong ? 'md:col-span-2' : '' }}">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ $label }} (ID)</label>
                        @if ($isLong)
                            <textarea name="sections_id[{{ $key }}]" rows="2"
                                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20">{{ old('sections_id.'.$key, $idFields[$key] ?? '') }}</textarea>
                        @else
                            <input type="text" name="sections_id[{{ $key }}]" value="{{ old('sections_id.'.$key, $idFields[$key] ?? '') }}"
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- EN Fields -->
            <div id="page-panel-en" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($fieldMap as $key => $label)
                    @php $isLong = str_contains($key, 'desc') || str_contains($key, 'subtitle') || str_contains($key, 'subheadline'); @endphp
                    <div class="{{ $isLong ? 'md:col-span-2' : '' }}">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ $label }} (EN)</label>
                        @if ($isLong)
                            <textarea name="sections_en[{{ $key }}]" rows="2"
                                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20">{{ old('sections_en.'.$key, $enFields[$key] ?? '') }}</textarea>
                        @else
                            <input type="text" name="sections_en[{{ $key }}]" value="{{ old('sections_en.'.$key, $enFields[$key] ?? '') }}"
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        @if ($page->slug === 'home')
            <!-- FAQ Repeater -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Daftar FAQ (Section 8)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Tambahkan, ubah, atau hapus pertanyaan yang tampil di halaman Beranda.</p>
                    </div>
                    <button type="button" id="add-faq-btn"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                        + Tambah FAQ
                    </button>
                </div>

                <div id="faq-repeater" class="space-y-4">
                    @foreach (old('faqs', $faqs) as $idx => $faq)
                        <div class="faq-row rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#0068B5]">FAQ #{{ $idx + 1 }}</span>
                                <button type="button" class="remove-faq-btn text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pertanyaan (ID)</label>
                                    <input type="text" name="faqs[{{ $idx }}][q_id]" value="{{ $faq['q_id'] ?? '' }}"
                                           class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Question (EN)</label>
                                    <input type="text" name="faqs[{{ $idx }}][q_en]" value="{{ $faq['q_en'] ?? '' }}"
                                           class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jawaban (ID)</label>
                                    <textarea name="faqs[{{ $idx }}][a_id]" rows="2"
                                              class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">{{ $faq['a_id'] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Answer (EN)</label>
                                    <textarea name="faqs[{{ $idx }}][a_en]" rows="2"
                                              class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">{{ $faq['a_en'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-md transition-colors">
                Simpan Perubahan Halaman
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = document.querySelectorAll('.page-lang-tab');
        const panelId = document.getElementById('page-panel-id');
        const panelEn = document.getElementById('page-panel-en');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const lang = this.getAttribute('data-page-tab');
                tabs.forEach(function (t) {
                    const active = t.getAttribute('data-page-tab') === lang;
                    t.classList.toggle('bg-[#00A8E1]', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('text-slate-600', !active);
                });
                if (lang === 'en') {
                    panelId.classList.add('hidden');
                    panelEn.classList.remove('hidden');
                } else {
                    panelEn.classList.add('hidden');
                    panelId.classList.remove('hidden');
                }
            });
        });

        const repeater = document.getElementById('faq-repeater');
        const addBtn = document.getElementById('add-faq-btn');
        if (repeater && addBtn) {
            let faqIndex = repeater.querySelectorAll('.faq-row').length;

            repeater.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-faq-btn')) {
                    e.target.closest('.faq-row')?.remove();
                }
            });

            addBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'faq-row rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3';
                row.innerHTML =
                    '<div class="flex items-center justify-between">' +
                        '<span class="text-xs font-extrabold uppercase tracking-wider text-[#0068B5]">FAQ Baru</span>' +
                        '<button type="button" class="remove-faq-btn text-xs font-bold text-rose-600 hover:underline">Hapus</button>' +
                    '</div>' +
                    '<div class="grid grid-cols-1 md:grid-cols-2 gap-3">' +
                        '<div><label class="block text-xs font-semibold text-slate-600 mb-1">Pertanyaan (ID)</label><input type="text" name="faqs[' + faqIndex + '][q_id]" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" /></div>' +
                        '<div><label class="block text-xs font-semibold text-slate-600 mb-1">Question (EN)</label><input type="text" name="faqs[' + faqIndex + '][q_en]" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm" /></div>' +
                        '<div><label class="block text-xs font-semibold text-slate-600 mb-1">Jawaban (ID)</label><textarea name="faqs[' + faqIndex + '][a_id]" rows="2" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm"></textarea></div>' +
                        '<div><label class="block text-xs font-semibold text-slate-600 mb-1">Answer (EN)</label><textarea name="faqs[' + faqIndex + '][a_en]" rows="2" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm"></textarea></div>' +
                    '</div>';
                repeater.appendChild(row);
                faqIndex++;
            });
        }
    })();
</script>
@endpush
