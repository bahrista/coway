@extends('layouts.public')

@section('title', $pageTitleId)
@section('meta_description', $metaDescription)

@section('content')
    <!-- Hero Banner (Same Coway Blue Gradient Card as Home) -->
    <section class="w-full bg-white pt-6 sm:pt-8 pb-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] shadow-[0_22px_50px_-16px_rgba(0,104,181,0.38)]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-20 w-96 h-96 rounded-full bg-[#38BDF8]/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col items-center justify-center text-center py-14 sm:py-20 px-6 sm:px-12">
                    <span data-i18n="hero_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-wide text-white bg-white/15 backdrop-blur-md border border-white/25">
                        {{ $sectionsId['hero_eyebrow'] }}
                    </span>
                    <h1 data-i18n="hero_headline" class="mt-5 max-w-3xl text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-[1.15]">
                        {{ $sectionsId['hero_headline'] }}
                    </h1>
                    <p data-i18n="hero_subheadline" class="mt-4 max-w-2xl text-base sm:text-xl font-medium text-[#E0F5FF] leading-relaxed">
                        {{ $sectionsId['hero_subheadline'] }}
                    </p>
                    <div class="mt-7 inline-flex items-center justify-center px-5 sm:px-7 py-2.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25">
                        <p data-i18n="hero_tagline" class="text-xs sm:text-sm font-semibold text-white tracking-[0.1em] uppercase">
                            {{ $sectionsId['hero_tagline'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="w-full bg-white py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="about_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-[#E6F7FD] border border-[#00A8E1]/20">
                    {{ $sectionsId['about_eyebrow'] }}
                </span>
                <h2 data-i18n="about_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['about_headline'] }}
                </h2>
                <p data-i18n="about_desc" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $sectionsId['about_desc'] }}
                </p>
            </div>

            <div class="mt-10 sm:mt-14 grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ([1, 2, 3, 4] as $num)
                    <article class="group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-8 border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.08)] hover:-translate-y-1 hover:border-[#00A8E1]/40 hover:shadow-[0_20px_40px_-16px_rgba(0,104,181,0.18)] transition-all duration-300">
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] group-hover:bg-[#00A8E1] group-hover:text-white flex items-center justify-center font-extrabold text-base transition-colors">
                                0{{ $num }}
                            </div>
                        </div>
                        <h3 data-i18n="benefit_{{ $num }}_title" class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $sectionsId['benefit_'.$num.'_title'] }}
                        </h3>
                        <p data-i18n="benefit_{{ $num }}_desc" class="mt-2.5 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            {{ $sectionsId['benefit_'.$num.'_desc'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3 Steps Section -->
    <section class="w-full bg-gradient-to-b from-slate-50/90 via-[#F3FAFE]/80 to-white border-t border-slate-100 py-16 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="steps_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-white border border-[#00A8E1]/25 shadow-sm">
                    {{ $sectionsId['steps_eyebrow'] }}
                </span>
                <h2 data-i18n="steps_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['steps_headline'] }}
                </h2>
            </div>

            <div class="mt-10 sm:mt-14 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ([1, 2, 3] as $step)
                    <div class="rounded-3xl bg-white p-7 border border-slate-200/80 shadow-sm">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#00A8E1] text-white font-extrabold text-sm shadow-md">
                            {{ $step }}
                        </span>
                        <h3 data-i18n="step_{{ $step }}_title" class="mt-5 text-lg font-bold text-slate-900">
                            {{ $sectionsId['step_'.$step.'_title'] }}
                        </h3>
                        <p data-i18n="step_{{ $step }}_desc" class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                            {{ $sectionsId['step_'.$step.'_desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Mitra Registration CTA Form -->
    <section class="w-full bg-white py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] p-6 sm:p-10 lg:p-12 shadow-[0_24px_54px_-18px_rgba(0,71,133,0.42)]">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 text-white">
                        <span data-i18n="cta_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold text-white bg-white/15 border border-white/25">
                            {{ $sectionsId['cta_eyebrow'] }}
                        </span>
                        <h2 data-i18n="cta_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                            {{ $sectionsId['cta_headline'] }}
                        </h2>
                        <p data-i18n="cta_desc" class="mt-4 text-sm sm:text-base text-[#E0F5FF] leading-relaxed">
                            {{ $sectionsId['cta_desc'] }}
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xl">
                            <form id="mitra-cta-form" class="space-y-4">
                                <div>
                                    <label for="mitra-name" data-i18n="mitra_label_name" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                                    <input id="mitra-name" type="text" required placeholder="Masukkan nama Anda" data-i18n-placeholder="mitra_placeholder_name"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                                </div>
                                <div>
                                    <label for="mitra-wa" data-i18n="mitra_label_wa" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">No. WhatsApp</label>
                                    <input id="mitra-wa" type="tel" required placeholder="08xxxxxxxxxx"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
                                </div>
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm sm:text-[15px] font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] shadow-lg transition-colors">
                                    <span data-i18n="cta_btn">{{ $sectionsId['cta_btn'] }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    window.COWAY_PAGE_I18N = {
        id: Object.assign(@js($sectionsId), {
            page_title: @js($pageTitleId),
            mitra_label_name: 'Nama Lengkap',
            mitra_placeholder_name: 'Masukkan nama Anda',
            mitra_label_wa: 'No. WhatsApp',
        }),
        en: Object.assign(@js($sectionsEn), {
            page_title: @js($pageTitleEn),
            mitra_label_name: 'Full Name',
            mitra_placeholder_name: 'Enter your full name',
            mitra_label_wa: 'WhatsApp Number',
        }),
    };

    (function () {
        const waTarget = @js($siteSettings->whatsappNumber());
        const form = document.getElementById('mitra-cta-form');

        form?.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('mitra-name')?.value.trim() || '';
            const wa = document.getElementById('mitra-wa')?.value.trim() || '';
            if (!name || wa.replace(/\D/g, '').length < 9) {
                alert(window.cowayCurrentLang === 'en' ? 'Please enter your name and valid WhatsApp number.' : 'Mohon isi nama dan nomor WhatsApp yang valid.');
                return;
            }
            const msg = window.cowayCurrentLang === 'en'
                ? 'Hello Coway Indonesia,\nMy Name: ' + name + '\nWhatsApp: ' + wa + '\nI am interested in joining as an Official Coway Health Planner Partner. Please share registration details.'
                : 'Halo Coway Indonesia,\nNama saya: ' + name + '\nNo. WhatsApp: ' + wa + '\nSaya tertarik bergabung menjadi Mitra Health Planner Resmi Coway. Mohon informasi syarat & jadwal pendaftarannya.';
            window.open('https://wa.me/' + waTarget + '?text=' + encodeURIComponent(msg), '_blank', 'noopener,noreferrer');
        });
    })();
</script>
@endpush
