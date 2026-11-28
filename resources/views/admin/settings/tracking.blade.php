@extends('layouts.admin')

@section('title', 'Setting — Tracking & Scripts')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Tracking &amp; Custom Scripts</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">ID dan custom script yang diisi akan otomatis ter-render pada layout halaman publik website.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.tracking.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">Integrasi Analytics &amp; Pixel</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Google Analytics 4 (GA4)</label>
                        <input type="text" name="ga4_measurement_id" value="{{ old('ga4_measurement_id', $values['ga4_measurement_id']) }}"
                               placeholder="G-XXXXXXXXXX"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-mono focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Pixel ID</label>
                        <input type="text" name="meta_pixel_id" value="{{ old('meta_pixel_id', $values['meta_pixel_id']) }}"
                               placeholder="123456789012345"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-mono focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Google Tag Manager (GTM)</label>
                        <input type="text" name="gtm_container_id" value="{{ old('gtm_container_id', $values['gtm_container_id']) }}"
                               placeholder="GTM-XXXXXXX"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-mono focus:border-[#00A8E1] focus:outline-none" />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">Custom HTML / JavaScript</h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Custom Script untuk <code>&lt;head&gt;</code></label>
                    <textarea name="custom_head_script" rows="5" placeholder="<!-- Contoh: verifikasi domain, TikTok Pixel, custom CSS/JS -->"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-mono leading-relaxed focus:border-[#00A8E1] focus:outline-none">{{ old('custom_head_script', $values['custom_head_script']) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Custom Script untuk <code>&lt;body&gt;</code></label>
                    <textarea name="custom_body_script" rows="5" placeholder="<!-- Contoh: live chat widget, noscript tags, custom event tracking -->"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-mono leading-relaxed focus:border-[#00A8E1] focus:outline-none">{{ old('custom_body_script', $values['custom_body_script']) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm">
                    Simpan Tracking &amp; Scripts
                </button>
            </div>
        </form>
    </div>
@endsection
