@extends('layouts.public')

@section('title', $pageTitleId)
@section('meta_description', $metaDescription)

@section('content')
    <!-- ===================================================================== -->
    <!-- SECTION 2: HERO BANNER (ROUNDED COWAY BLUE GRADIENT CARD)             -->
    <!-- ===================================================================== -->
    <section id="home" class="w-full bg-white pt-6 sm:pt-8 pb-4 sm:pb-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] shadow-[0_22px_50px_-16px_rgba(0,104,181,0.38)]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-20 w-96 h-96 rounded-full bg-[#38BDF8]/20 blur-3xl"></div>

                <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-25" viewBox="0 0 1200 460" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="1060" cy="85" r="155" stroke="white" stroke-width="1.2" stroke-opacity="0.32" />
                    <circle cx="1060" cy="85" r="102" stroke="white" stroke-width="1" stroke-opacity="0.22" />
                    <circle cx="130" cy="390" r="125" stroke="white" stroke-width="1.2" stroke-opacity="0.24" />
                    <circle cx="130" cy="390" r="72" stroke="white" stroke-width="1" stroke-opacity="0.16" />
                    <path d="M-60 365 C 210 250, 440 430, 740 310 C 950 225, 1110 295, 1270 195" stroke="white" stroke-width="1.4" stroke-opacity="0.45" />
                    <circle cx="235" cy="105" r="5" fill="white" fill-opacity="0.4" />
                    <circle cx="950" cy="365" r="6" fill="white" fill-opacity="0.3" />
                </svg>

                <div class="relative z-10 flex flex-col items-center justify-center text-center py-14 sm:py-20 lg:py-24 px-6 sm:px-12">
                    <h1 data-i18n="hero_headline" class="max-w-3xl text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-white tracking-tight leading-[1.15] drop-shadow-sm">
                        {{ $sectionsId['hero_headline'] }}
                    </h1>
                    <h2 data-i18n="hero_subheadline" class="mt-3.5 sm:mt-5 text-lg sm:text-2xl lg:text-[26px] font-medium text-[#E0F5FF]">
                        {{ $sectionsId['hero_subheadline'] }}
                    </h2>
                    <div class="mt-7 sm:mt-8 inline-flex items-center justify-center px-5 sm:px-7 py-2.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 shadow-sm">
                        <p data-i18n="hero_tagline" class="text-xs sm:text-sm font-semibold text-white tracking-[0.12em] uppercase">
                            {{ $sectionsId['hero_tagline'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 3: SLIDER BANNER & PROMO GALLERY (DYNAMIC FROM DATABASE)      -->
    <!-- ===================================================================== -->
    @if ($bannerPromos->isNotEmpty() || $galleryPromos->isNotEmpty())
        <section id="promo-slider" aria-label="Promo Banner Slider" class="w-full bg-white py-4 sm:py-6">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($bannerPromos->isNotEmpty())
                    <div id="banner-slider-container" class="relative group rounded-2xl sm:rounded-3xl overflow-hidden bg-slate-100 shadow-[0_14px_38px_-14px_rgba(15,23,42,0.16)] border border-slate-200/70 select-none">
                        <div id="slider-track" class="flex transition-transform duration-500 ease-out will-change-transform">
                            @foreach ($bannerPromos as $index => $banner)
                                <div class="w-full flex-shrink-0">
                                    <img src="{{ $banner->imageUrl() }}" alt="Promo Coway Banner {{ $index + 1 }}" class="w-full h-auto block" draggable="false"
                                         onerror="this.onerror=null;this.src='https://placehold.co/1200x440/00A8E1/ffffff?text=Coway+Promo';" />
                                </div>
                            @endforeach
                        </div>

                        @if ($bannerPromos->count() > 1)
                            <button id="slider-prev" type="button" aria-label="Banner sebelumnya"
                                    class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/75 backdrop-blur-md border border-white/60 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                            </button>
                            <button id="slider-next" type="button" aria-label="Banner berikutnya"
                                    class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/75 backdrop-blur-md border border-white/60 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if ($bannerPromos->count() > 1)
                        <div id="slider-dots" role="tablist" aria-label="Navigasi slide banner" class="mt-4 flex items-center justify-center gap-2">
                            @foreach ($bannerPromos as $index => $banner)
                                <button type="button" role="tab" aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}" data-slide-to="{{ $index }}"
                                        class="slider-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-8 bg-[#00A8E1]' : 'w-2.5 bg-slate-300 hover:bg-[#00A8E1]/60' }}"></button>
                            @endforeach
                        </div>
                    @endif
                @endif

                @if ($galleryPromos->isNotEmpty())
                    <div id="promo-gallery-container" class="relative mt-6 sm:mt-8 select-none" aria-label="Slider Gambar Promo Coway">
                        <div class="relative overflow-hidden rounded-2xl">
                            <div class="-mx-2">
                                <div id="promo-gallery-track" class="flex will-change-transform"></div>
                            </div>

                            @if ($galleryPromos->count() > 1)
                                <button id="promo-gallery-prev" type="button" aria-label="Promo sebelumnya"
                                        class="absolute left-2.5 sm:left-3.5 top-1/2 -translate-y-1/2 z-10 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/85 backdrop-blur-md border border-slate-200/80 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                    </svg>
                                </button>
                                <button id="promo-gallery-next" type="button" aria-label="Promo berikutnya"
                                        class="absolute right-2.5 sm:right-3.5 top-1/2 -translate-y-1/2 z-10 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/85 backdrop-blur-md border border-slate-200/80 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <div id="promo-gallery-dots" role="tablist" aria-label="Navigasi gambar promo" class="mt-4 flex items-center justify-center gap-2"></div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- SECTION 4: PROBLEM SECTION (3 SYMMETRICAL CARDS)                      -->
    <!-- ===================================================================== -->
    <section id="problem" class="w-full bg-white py-14 sm:py-20 scroll-mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="prob_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-[#E6F7FD] border border-[#00A8E1]/20">
                    {{ $sectionsId['prob_eyebrow'] }}
                </span>
                <h2 data-i18n="prob_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['prob_headline'] }}
                </h2>
                <p data-i18n="prob_desc" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $sectionsId['prob_desc'] }}
                </p>
            </div>

            <div class="mt-10 sm:mt-14 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-7">
                <!-- Card 01 -->
                <article class="group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-8 border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.08)] hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-16px_rgba(0,104,181,0.18)] hover:border-[#00A8E1]/40 transition-all duration-300">
                    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#00A8E1] via-[#0068B5] to-[#004785] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="flex items-start justify-between">
                        <div class="p-3 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] group-hover:bg-[#00A8E1] group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.25C12 3.25 6.25 10.1 6.25 14.5a5.75 5.75 0 1011.5 0C17.75 10.1 12 3.25 12 3.25z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 15.25a2.5 2.5 0 002.5 2.25" />
                                <circle cx="15.5" cy="11.5" r="0.85" fill="currentColor" stroke="none" />
                                <circle cx="13.5" cy="13.8" r="0.7" fill="currentColor" stroke="none" />
                            </svg>
                        </div>
                        <span class="text-sm font-extrabold tracking-widest text-slate-300 group-hover:text-[#00A8E1]/60 transition-colors duration-300">01</span>
                    </div>
                    <h3 data-i18n="prob_1_title" class="mt-6 text-lg sm:text-xl font-bold text-slate-900 leading-snug">{{ $sectionsId['prob_1_title'] }}</h3>
                    <p data-i18n="prob_1_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['prob_1_desc'] }}</p>
                </article>

                <!-- Card 02 -->
                <article class="group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-8 border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.08)] hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-16px_rgba(0,104,181,0.18)] hover:border-[#00A8E1]/40 transition-all duration-300">
                    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#00A8E1] via-[#0068B5] to-[#004785] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="flex items-start justify-between">
                        <div class="p-3 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] group-hover:bg-[#00A8E1] group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 9.5h11a2.5 2.5 0 10-2.5-2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 14h14.5a2.5 2.5 0 11-2.5 2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 18.25h6.75" />
                                <circle cx="19" cy="7.25" r="1" fill="currentColor" stroke="none" />
                                <circle cx="16.25" cy="5.5" r="0.75" fill="currentColor" stroke="none" />
                                <circle cx="20.25" cy="10.25" r="0.75" fill="currentColor" stroke="none" />
                            </svg>
                        </div>
                        <span class="text-sm font-extrabold tracking-widest text-slate-300 group-hover:text-[#00A8E1]/60 transition-colors duration-300">02</span>
                    </div>
                    <h3 data-i18n="prob_2_title" class="mt-6 text-lg sm:text-xl font-bold text-slate-900 leading-snug">{{ $sectionsId['prob_2_title'] }}</h3>
                    <p data-i18n="prob_2_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['prob_2_desc'] }}</p>
                </article>

                <!-- Card 03 -->
                <article class="group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-8 border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.08)] hover:-translate-y-1.5 hover:shadow-[0_20px_40px_-16px_rgba(0,104,181,0.18)] hover:border-[#00A8E1]/40 transition-all duration-300">
                    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#00A8E1] via-[#0068B5] to-[#004785] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="flex items-start justify-between">
                        <div class="p-3 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] group-hover:bg-[#00A8E1] group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="8.25" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.75v4.5l3 1.75" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25l2.25-1.5M19.5 5.25l-2.25-1.5" />
                            </svg>
                        </div>
                        <span class="text-sm font-extrabold tracking-widest text-slate-300 group-hover:text-[#00A8E1]/60 transition-colors duration-300">03</span>
                    </div>
                    <h3 data-i18n="prob_3_title" class="mt-6 text-lg sm:text-xl font-bold text-slate-900 leading-snug">{{ $sectionsId['prob_3_title'] }}</h3>
                    <p data-i18n="prob_3_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['prob_3_desc'] }}</p>
                </article>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 5: SOLUTION SECTION (BENTO GRID MODERN)                       -->
    <!-- ===================================================================== -->
    <section id="solution" class="w-full bg-gradient-to-b from-slate-50/90 via-[#F3FAFE]/80 to-[#EBF7FD]/50 border-t border-slate-100 py-16 sm:py-24 scroll-mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="sol_eyebrow" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-white border border-[#00A8E1]/25 shadow-sm">
                    {{ $sectionsId['sol_eyebrow'] }}
                </span>
                <h2 data-i18n="sol_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['sol_headline'] }}
                </h2>
                <p data-i18n="sol_desc" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $sectionsId['sol_desc'] }}
                </p>
            </div>

            <div class="mt-10 sm:mt-14 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6">
                <!-- Solution 01 -->
                <article class="lg:col-span-7 group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-9 border border-slate-200/80 shadow-[0_8px_30px_-14px_rgba(15,23,42,0.08)] hover:border-[#00A8E1]/50 hover:shadow-[0_22px_45px_-18px_rgba(0,104,181,0.18)] transition-all duration-300 flex flex-col justify-between">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-20 -right-20 w-60 h-60 rounded-full bg-[#00A8E1]/10 blur-3xl group-hover:bg-[#00A8E1]/15 transition-colors duration-300"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-4">
                            <span data-i18n="sol_1_tag" class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide text-[#0068B5] bg-[#E6F7FD]">{{ $sectionsId['sol_1_tag'] }}</span>
                            <div class="w-12 h-12 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-[#00A8E1] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2.75l7 3v5.5c0 4.6-2.95 8.55-7 10-4.05-1.45-7-5.4-7-10v-5.5l7-3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.75c0 0-2.75 3.15-2.75 5.15a2.75 2.75 0 105.5 0c0-2-2.75-5.15-2.75-5.15z" />
                                </svg>
                            </div>
                        </div>
                        <h3 data-i18n="sol_1_title" class="mt-6 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">{{ $sectionsId['sol_1_title'] }}</h3>
                        <p data-i18n="sol_1_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['sol_1_desc'] }}</p>
                    </div>
                    <div class="relative z-10 mt-7 pt-5 border-t border-slate-100 flex flex-wrap gap-2">
                        <span data-i18n="sol_1_chip_1" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_1_chip_1'] }}</span>
                        <span data-i18n="sol_1_chip_2" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_1_chip_2'] }}</span>
                        <span data-i18n="sol_1_chip_3" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_1_chip_3'] }}</span>
                    </div>
                </article>

                <!-- Highlight Card (CODY Care) -->
                <article class="lg:col-span-5 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0077C2] to-[#005596] p-7 sm:p-9 text-white shadow-[0_20px_46px_-16px_rgba(0,85,150,0.42)] flex flex-col justify-between">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 w-56 h-56 rounded-full border border-white/20 bg-white/5"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute -top-8 -right-8 w-36 h-36 rounded-full border border-white/15"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 -left-16 w-52 h-52 rounded-full bg-[#38BDF8]/20 blur-2xl"></div>
                    <div class="relative z-10">
                        <span data-i18n="sol_hl_tag" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide text-white bg-white/15 backdrop-blur-md border border-white/25">
                            <svg class="w-3.5 h-3.5 text-[#BAE6FD]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            {{ $sectionsId['sol_hl_tag'] }}
                        </span>
                        <h3 data-i18n="sol_hl_title" class="mt-6 text-xl sm:text-2xl font-extrabold text-white tracking-tight leading-snug">{{ $sectionsId['sol_hl_title'] }}</h3>
                        <p data-i18n="sol_hl_desc" class="mt-3 text-sm sm:text-[15px] text-[#E0F5FF] leading-relaxed">{{ $sectionsId['sol_hl_desc'] }}</p>
                    </div>
                    <div class="relative z-10 mt-7 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 p-3.5 sm:p-4">
                            <p data-i18n="sol_hl_stat1_val" class="text-sm sm:text-base font-extrabold text-white leading-tight">{{ $sectionsId['sol_hl_stat1_val'] }}</p>
                            <p data-i18n="sol_hl_stat1_lbl" class="mt-1 text-[11px] sm:text-xs font-medium text-[#E0F5FF]/90">{{ $sectionsId['sol_hl_stat1_lbl'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 p-3.5 sm:p-4">
                            <p data-i18n="sol_hl_stat2_val" class="text-sm sm:text-base font-extrabold text-white leading-tight">{{ $sectionsId['sol_hl_stat2_val'] }}</p>
                            <p data-i18n="sol_hl_stat2_lbl" class="mt-1 text-[11px] sm:text-xs font-medium text-[#E0F5FF]/90">{{ $sectionsId['sol_hl_stat2_lbl'] }}</p>
                        </div>
                    </div>
                </article>

                <!-- Solution 02 -->
                <article class="lg:col-span-6 group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-9 border border-slate-200/80 shadow-[0_8px_30px_-14px_rgba(15,23,42,0.08)] hover:border-[#00A8E1]/50 hover:shadow-[0_22px_45px_-18px_rgba(0,104,181,0.18)] transition-all duration-300 flex flex-col justify-between">
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-[#00A8E1]/5 blur-2xl group-hover:bg-[#00A8E1]/10 transition-colors duration-300"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <span data-i18n="sol_2_tag" class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide text-[#0068B5] bg-[#E6F7FD]">{{ $sectionsId['sol_2_tag'] }}</span>
                            <div class="flex items-center gap-3">
                                <div aria-label="Indikator Kualitas Udara 4 Warna" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-slate-50 border border-slate-200/80">
                                    <span class="w-2 h-2 rounded-full bg-[#00A8E1] ring-2 ring-[#00A8E1]/25" title="Clean"></span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-500/85" title="Moderate"></span>
                                    <span class="w-2 h-2 rounded-full bg-amber-400/90" title="Unhealthy"></span>
                                    <span class="w-2 h-2 rounded-full bg-rose-500/85" title="Very Unhealthy"></span>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-[#00A8E1] group-hover:text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.5h11.5a2.25 2.25 0 10-2.25-2.25" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12.75h15.25a2.25 2.25 0 11-2.25 2.25" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 17h8.25a2 2 0 11-2 2" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <h3 data-i18n="sol_2_title" class="mt-6 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">{{ $sectionsId['sol_2_title'] }}</h3>
                        <p data-i18n="sol_2_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['sol_2_desc'] }}</p>
                    </div>
                    <div class="relative z-10 mt-7 pt-5 border-t border-slate-100 flex flex-wrap gap-2">
                        <span data-i18n="sol_2_chip_1" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_2_chip_1'] }}</span>
                        <span data-i18n="sol_2_chip_2" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_2_chip_2'] }}</span>
                        <span data-i18n="sol_2_chip_3" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_2_chip_3'] }}</span>
                    </div>
                </article>

                <!-- Solution 03 -->
                <article class="lg:col-span-6 group relative overflow-hidden rounded-3xl bg-white p-7 sm:p-9 border border-slate-200/80 shadow-[0_8px_30px_-14px_rgba(15,23,42,0.08)] hover:border-[#00A8E1]/50 hover:shadow-[0_22px_45px_-18px_rgba(0,104,181,0.18)] transition-all duration-300 flex flex-col justify-between">
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-[#00A8E1]/5 blur-2xl group-hover:bg-[#00A8E1]/10 transition-colors duration-300"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <span data-i18n="sol_3_tag" class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide text-[#0068B5] bg-[#E6F7FD]">{{ $sectionsId['sol_3_tag'] }}</span>
                            <div class="w-12 h-12 rounded-2xl bg-[#E6F7FD] text-[#00A8E1] flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:bg-[#00A8E1] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                                </svg>
                            </div>
                        </div>
                        <h3 data-i18n="sol_3_title" class="mt-6 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">{{ $sectionsId['sol_3_title'] }}</h3>
                        <p data-i18n="sol_3_desc" class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">{{ $sectionsId['sol_3_desc'] }}</p>
                    </div>
                    <div class="relative z-10 mt-7 pt-5 border-t border-slate-100 flex flex-wrap gap-2">
                        <span data-i18n="sol_3_chip_1" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_3_chip_1'] }}</span>
                        <span data-i18n="sol_3_chip_2" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_3_chip_2'] }}</span>
                        <span data-i18n="sol_3_chip_3" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200/80"><span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span> {{ $sectionsId['sol_3_chip_3'] }}</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 6: OUR PRODUCT (3 INTERACTIVE CATEGORY TABS + LIGHTBOX)       -->
    <!-- ===================================================================== -->
    <section id="product" class="w-full bg-white border-t border-slate-100 py-16 sm:py-24 scroll-mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="prod_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-[#E6F7FD] border border-[#00A8E1]/20">
                    {{ $sectionsId['prod_eyebrow'] }}
                </span>
                <h2 data-i18n="prod_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['prod_headline'] }}
                </h2>
                <p data-i18n="prod_desc" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $sectionsId['prod_desc'] }}
                </p>
            </div>

            <!-- 3 Interactive Category Tabs -->
            <div class="mt-9 sm:mt-11 flex justify-center">
                <div role="tablist" aria-label="Kategori Produk Coway"
                     class="inline-flex items-center gap-1.5 sm:gap-2 p-1.5 rounded-full bg-slate-100/90 border border-slate-200/80 max-w-full overflow-x-auto no-scrollbar shadow-inner">
                    <button type="button" role="tab" id="tab-water" aria-selected="true" aria-controls="product-grid" data-category-tab="water"
                            class="product-tab whitespace-nowrap inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 bg-[#00A8E1] text-white shadow-[0_6px_18px_-6px_rgba(0,168,225,0.65)]">
                        <span data-i18n="tab_water">Water Purifier</span>
                        <span class="tab-count inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full text-[11px] font-extrabold bg-white/25 text-white">{{ $categoryCounts['water'] }}</span>
                    </button>

                    <button type="button" role="tab" id="tab-air" aria-selected="false" aria-controls="product-grid" data-category-tab="air"
                            class="product-tab whitespace-nowrap inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 text-slate-600 hover:text-[#00A8E1] hover:bg-white/60">
                        <span data-i18n="tab_air">Air Purifier</span>
                        <span class="tab-count inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full text-[11px] font-extrabold bg-slate-200/80 text-slate-600">{{ $categoryCounts['air'] }}</span>
                    </button>

                    <button type="button" role="tab" id="tab-others" aria-selected="false" aria-controls="product-grid" data-category-tab="others"
                            class="product-tab whitespace-nowrap inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 text-slate-600 hover:text-[#00A8E1] hover:bg-white/60">
                        <span data-i18n="tab_others">Lainnya</span>
                        <span class="tab-count inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full text-[11px] font-extrabold bg-slate-200/80 text-slate-600">{{ $categoryCounts['others'] }}</span>
                    </button>
                </div>
            </div>

            <div id="product-grid" role="tabpanel" aria-live="polite" class="mt-10 sm:mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5"></div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 7: CTA CONSULTATION FORM (NAMA & NO WHATSAPP + PRODUCT SYNC)  -->
    <!-- ===================================================================== -->
    <section id="cta" class="w-full bg-gradient-to-b from-white via-[#F3FAFE]/70 to-white py-14 sm:py-20 scroll-mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] p-6 sm:p-10 lg:p-12 shadow-[0_24px_54px_-18px_rgba(0,71,133,0.42)]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-white/15 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#38BDF8]/20 blur-3xl"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <div class="lg:col-span-6 text-white">
                        <span data-i18n="cta_eyebrow" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-white bg-white/15 backdrop-blur-md border border-white/25">
                            <span class="w-2 h-2 rounded-full bg-[#7DD3FC]"></span>
                            {{ $sectionsId['cta_eyebrow'] }}
                        </span>
                        <h2 data-i18n="cta_headline" class="mt-5 text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                            {{ $sectionsId['cta_headline'] }}
                        </h2>
                        <p data-i18n="cta_desc" class="mt-4 text-sm sm:text-base text-[#E0F5FF] leading-relaxed">
                            {{ $sectionsId['cta_desc'] }}
                        </p>

                        <ul class="mt-7 space-y-3.5">
                            @foreach (['cta_benefit_1', 'cta_benefit_2', 'cta_benefit_3', 'cta_benefit_4'] as $benefitKey)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex-shrink-0 w-6 h-6 rounded-full bg-white/20 text-white flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    <span data-i18n="{{ $benefitKey }}" class="text-sm sm:text-[15px] font-medium text-white/95">{{ $sectionsId[$benefitKey] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="lg:col-span-6">
                        <div id="cta-form-card" class="rounded-3xl bg-white p-6 sm:p-8 shadow-[0_24px_50px_-15px_rgba(0,40,85,0.35)] border border-white/80 transition-all duration-300">
                            <div class="mb-5">
                                <h3 data-i18n="cta_form_title" class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $sectionsId['cta_form_title'] }}</h3>
                                <p data-i18n="cta_form_subtitle" class="mt-1 text-xs sm:text-sm text-slate-500">{{ $sectionsId['cta_form_subtitle'] }}</p>
                            </div>

                            <!-- Selected Product Banner -->
                            <div id="selected-product-banner" class="hidden mb-5 rounded-2xl bg-[#F3FAFE] border border-[#00A8E1]/30 p-3 sm:p-3.5 transition-all duration-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200/80 overflow-hidden flex items-center justify-center shrink-0 p-1">
                                        <img id="selected-product-thumb" src="" alt="Produk Pilihan" class="w-full h-full object-contain" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p data-i18n="cta_selected_label" class="text-[11px] font-bold uppercase tracking-wider text-[#0068B5]">Produk yang Diminati</p>
                                        <p id="selected-product-name" class="text-xs sm:text-sm font-bold text-slate-900 truncate"></p>
                                        <p id="selected-product-category" class="text-[11px] font-medium text-slate-500 truncate"></p>
                                    </div>
                                    <button id="clear-selected-product" type="button" aria-label="Hapus pilihan produk"
                                            class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-400 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 flex items-center justify-center transition-colors duration-200 shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Warning Alert -->
                            <div id="cta-warning-alert" role="alert" aria-live="assertive" class="hidden mb-5 rounded-2xl bg-amber-50 border border-amber-300/80 px-4 py-3.5 text-amber-900">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                    <p id="cta-warning-text" class="text-xs sm:text-[13px] font-semibold leading-relaxed"></p>
                                </div>
                            </div>

                            <!-- Success Banner -->
                            <div id="cta-success-banner" role="status" aria-live="polite" class="hidden mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-emerald-900">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p id="cta-success-text" class="text-xs sm:text-[13px] font-semibold leading-relaxed"></p>
                                </div>
                            </div>

                            <form id="cta-form" novalidate class="space-y-4">
                                <div>
                                    <label for="cta-name" data-i18n="cta_label_name" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                                    <input id="cta-name" name="name" type="text" autocomplete="name" placeholder="Masukkan nama Anda" data-i18n-placeholder="cta_placeholder_name"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20 transition-all duration-200" />
                                    <p id="cta-name-error" class="hidden mt-1.5 text-xs font-semibold text-rose-600"></p>
                                </div>

                                <div>
                                    <label for="cta-whatsapp" data-i18n="cta_label_wa" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">No. WhatsApp</label>
                                    <input id="cta-whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" data-i18n-placeholder="cta_placeholder_wa"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20 transition-all duration-200" />
                                    <p id="cta-whatsapp-error" class="hidden mt-1.5 text-xs font-semibold text-rose-600"></p>
                                </div>

                                <button id="cta-submit-btn" type="submit"
                                        class="w-full mt-2 inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl text-sm sm:text-[15px] font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] active:scale-[0.99] shadow-[0_10px_24px_-8px_rgba(37,211,102,0.7)] transition-all duration-200">
                                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.5 0 .16 5.33.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 005.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zm-8.46 18.3h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.83 9.83 0 01-1.51-5.24c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.87-9.88 9.87zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z" />
                                    </svg>
                                    <span data-i18n="cta_btn_submit">Chat to WhatsApp</span>
                                </button>

                                <p data-i18n="cta_privacy_note" class="text-center text-[11px] sm:text-xs text-slate-400 pt-1">
                                    Data Anda hanya digunakan untuk konsultasi promo oleh Health Planner resmi Coway.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- SECTION 8: FAQ SECTION (DYNAMIC ACCORDION)                            -->
    <!-- ===================================================================== -->
    <section id="faq" class="w-full bg-slate-50/70 border-t border-slate-100 py-16 sm:py-24 scroll-mt-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span data-i18n="faq_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-[13px] font-semibold tracking-wide text-[#0068B5] bg-[#E6F7FD] border border-[#00A8E1]/20">
                    {{ $sectionsId['faq_eyebrow'] }}
                </span>
                <h2 data-i18n="faq_headline" class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $sectionsId['faq_headline'] }}
                </h2>
                <p data-i18n="faq_desc" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $sectionsId['faq_desc'] }}
                </p>
            </div>

            <div id="faq-accordion" class="mt-10 sm:mt-14 max-w-4xl mx-auto space-y-3.5"></div>
        </div>
    </section>

    <!-- PRODUCT IMAGE LIGHTBOX MODAL -->
    <div id="product-lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Pratinjau Gambar Produk"
         class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 bg-slate-900/80 backdrop-blur-md transition-opacity duration-200 opacity-0">
        <div id="lightbox-panel" class="relative w-full max-w-4xl rounded-3xl bg-white shadow-2xl overflow-hidden border border-white/20 transform transition-transform duration-200 scale-95">
            <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-slate-100 bg-white">
                <span id="lightbox-counter" class="text-xs sm:text-sm font-semibold text-slate-500">1 / 1</span>
                <button id="lightbox-close" type="button" aria-label="Tutup pratinjau"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-600 hover:bg-[#00A8E1] hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="relative bg-white flex items-center justify-center p-4 sm:p-6 min-h-[340px] sm:min-h-[480px] max-h-[74vh]">
                <button id="lightbox-prev" type="button" aria-label="Produk sebelumnya"
                        class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/95 border border-slate-200/90 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </button>
                <img id="lightbox-img" src="" alt="Coway Product Catalog Preview" decoding="async" class="max-h-[64vh] w-auto max-w-full object-contain select-none" />
                <button id="lightbox-next" type="button" aria-label="Produk berikutnya"
                        class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/95 border border-slate-200/90 text-slate-700 hover:bg-[#00A8E1] hover:text-white hover:border-[#00A8E1] shadow-md flex items-center justify-center transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>

            <div class="flex items-center justify-center px-5 sm:px-6 py-4 border-t border-slate-100 bg-white">
                <button id="lightbox-promo-btn" type="button"
                        class="inline-flex items-center justify-center gap-2 px-7 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-[0_6px_18px_-6px_rgba(0,168,225,0.65)] transition-colors duration-200">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.5 0 .16 5.33.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 005.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zm-8.46 18.3h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.83 9.83 0 01-1.51-5.24c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.87-9.88 9.87z" />
                    </svg>
                    <span id="lightbox-promo-text">Tanya Promo</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    window.COWAY_PAGE_I18N = {
        id: Object.assign(@js($sectionsId), {
            page_title: @js($pageTitleId),
            prod_btn_promo: 'Tanya Promo',
            prod_open_aria: 'Lihat gambar produk lebih besar',
            prod_empty: 'Belum ada produk di kategori ini.',
            cta_selected_label: 'Produk yang Diminati',
            cta_label_name: 'Nama Lengkap',
            cta_placeholder_name: 'Masukkan nama Anda',
            cta_label_wa: 'No. WhatsApp',
            cta_placeholder_wa: '08xxxxxxxxxx',
            cta_btn_submit: 'Chat to WhatsApp',
            cta_privacy_note: 'Data Anda hanya digunakan untuk konsultasi promo oleh Health Planner resmi Coway.',
            cta_warning_general: 'Mohon lengkapi Nama dan No. WhatsApp Anda terlebih dahulu sebelum chat ke WhatsApp.',
            cta_err_name_empty: 'Nama lengkap wajib diisi.',
            cta_err_wa_empty: 'Nomor WhatsApp wajib diisi.',
            cta_err_wa_short: 'Masukkan nomor WhatsApp yang valid (minimal 9 digit angka).',
            cta_success_msg: 'Terima kasih! Data Anda sudah tersimpan dan jendela WhatsApp sedang dibuka.',
        }),
        en: Object.assign(@js($sectionsEn), {
            page_title: @js($pageTitleEn),
            prod_btn_promo: 'Ask Promo',
            prod_open_aria: 'View full-size product image',
            prod_empty: 'No products available in this category yet.',
            cta_selected_label: 'Selected Product',
            cta_label_name: 'Full Name',
            cta_placeholder_name: 'Enter your full name',
            cta_label_wa: 'WhatsApp Number',
            cta_placeholder_wa: '08xxxxxxxxxx',
            cta_btn_submit: 'Chat to WhatsApp',
            cta_privacy_note: 'Your information is only used for promo consultation by an Official Coway Health Planner.',
            cta_warning_general: 'Please fill in your Name and WhatsApp Number first before chatting on WhatsApp.',
            cta_err_name_empty: 'Please enter your name.',
            cta_err_wa_empty: 'Please enter your WhatsApp number.',
            cta_err_wa_short: 'Please enter a valid WhatsApp number (at least 9 digits).',
            cta_success_msg: 'Thank you! Your details have been saved and WhatsApp is opening now.',
        }),
    };

    (function () {
        'use strict';

        const WHATSAPP_TARGET = @js($siteSettings->whatsappNumber());
        const productCatalog = @js($productCatalog);
        const faqItems = @js($faqs);
        const promoGalleryImages = @js($galleryPromos->values()->map(fn ($promo, $i) => ['src' => $promo->imageUrl(), 'alt' => 'Promo Coway '.($i + 1)])->all());

        const STORAGE_KEY_PRODUCT = 'coway_selected_product';
        const STORAGE_KEY_LEAD = 'coway_last_lead';

        let currentLang = window.cowayCurrentLang || 'id';
        let activeCategory = 'water';
        let lightboxIndex = 0;
        let selectedProduct = null;
        let openFaqIndex = 0;
        let ctaFormHasValidationError = false;

        function safeStorageGet(key) {
            try { const raw = window.localStorage.getItem(key); return raw ? JSON.parse(raw) : null; } catch (e) { return null; }
        }
        function safeStorageSet(key, val) {
            try { window.localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
        }
        function safeStorageRemove(key) {
            try { window.localStorage.removeItem(key); } catch (e) {}
        }
        function getDict() {
            return Object.assign({}, window.COWAY_SHARED_I18N[currentLang] || {}, window.COWAY_PAGE_I18N[currentLang] || {});
        }
        function getCategoryLabel(categoryKey) {
            const d = getDict();
            if (categoryKey === 'water') return d.tab_water || 'Water Purifier';
            if (categoryKey === 'air') return d.tab_air || 'Air Purifier';
            return d.tab_others || 'Others';
        }
        function getProductLocalizedName(item) {
            if (!item) return '';
            return currentLang === 'en' ? item.name_en : item.name_id;
        }
        function getCategoryItems(categoryKey) {
            return productCatalog.filter(function (item) { return item.category === categoryKey; });
        }

        // CTA Elements
        const ctaSection = document.getElementById('cta');
        const ctaFormCard = document.getElementById('cta-form-card');
        const ctaForm = document.getElementById('cta-form');
        const ctaNameInput = document.getElementById('cta-name');
        const ctaWaInput = document.getElementById('cta-whatsapp');
        const ctaNameError = document.getElementById('cta-name-error');
        const ctaWaError = document.getElementById('cta-whatsapp-error');
        const ctaWarningAlert = document.getElementById('cta-warning-alert');
        const ctaWarningText = document.getElementById('cta-warning-text');
        const ctaSuccessBanner = document.getElementById('cta-success-banner');
        const ctaSuccessText = document.getElementById('cta-success-text');
        const selectedBanner = document.getElementById('selected-product-banner');
        const selectedThumb = document.getElementById('selected-product-thumb');
        const selectedNameEl = document.getElementById('selected-product-name');
        const selectedCatEl = document.getElementById('selected-product-category');
        const clearSelectedBtn = document.getElementById('clear-selected-product');

        function renderSelectedProductBanner() {
            if (!selectedBanner) return;
            if (!selectedProduct) {
                selectedBanner.classList.add('hidden');
                return;
            }
            const localizedName = getProductLocalizedName(selectedProduct);
            if (selectedThumb) {
                selectedThumb.src = selectedProduct.image;
                selectedThumb.alt = localizedName;
            }
            if (selectedNameEl) selectedNameEl.textContent = localizedName;
            if (selectedCatEl) selectedCatEl.textContent = getCategoryLabel(selectedProduct.category);
            selectedBanner.classList.remove('hidden');
        }

        function setFieldErrorState(inputEl, errorEl, message) {
            if (!inputEl || !errorEl) return;
            if (message) {
                inputEl.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                inputEl.classList.remove('border-slate-200');
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            } else {
                inputEl.classList.remove('border-rose-500', 'ring-2', 'ring-rose-500/20', 'bg-rose-50/30');
                inputEl.classList.add('border-slate-200');
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }
        }

        function validateCtaForm(showErrors) {
            const d = getDict();
            const nameVal = ctaNameInput ? ctaNameInput.value.trim() : '';
            const waRaw = ctaWaInput ? ctaWaInput.value.trim() : '';
            const waDigits = waRaw.replace(/\D/g, '');
            let nameErr = '';
            let waErr = '';

            if (!nameVal) nameErr = d.cta_err_name_empty;
            if (!waRaw) waErr = d.cta_err_wa_empty;
            else if (waDigits.length < 9) waErr = d.cta_err_wa_short;

            const isValid = !nameErr && !waErr;
            if (showErrors) {
                setFieldErrorState(ctaNameInput, ctaNameError, nameErr);
                setFieldErrorState(ctaWaInput, ctaWaError, waErr);
                if (!isValid && ctaWarningAlert && ctaWarningText) {
                    ctaWarningText.textContent = d.cta_warning_general;
                    ctaWarningAlert.classList.remove('hidden');
                } else if (isValid && ctaWarningAlert) {
                    ctaWarningAlert.classList.add('hidden');
                }
            }
            return { isValid, name: nameVal, whatsapp: waRaw, firstInvalidEl: nameErr ? ctaNameInput : (waErr ? ctaWaInput : null) };
        }

        [ctaNameInput, ctaWaInput].forEach(function (el) {
            el?.addEventListener('input', function () {
                if (ctaFormHasValidationError && validateCtaForm(true).isValid) {
                    ctaFormHasValidationError = false;
                }
            });
        });

        clearSelectedBtn?.addEventListener('click', function () {
            selectedProduct = null;
            safeStorageRemove(STORAGE_KEY_PRODUCT);
            renderSelectedProductBanner();
        });

        ctaForm?.addEventListener('submit', function (e) {
            e.preventDefault();
            const d = getDict();
            const result = validateCtaForm(true);
            if (!result.isValid) {
                ctaFormHasValidationError = true;
                ctaSuccessBanner?.classList.add('hidden');
                if (ctaFormCard) {
                    ctaFormCard.classList.remove('animate-form-shake');
                    void ctaFormCard.offsetWidth;
                    ctaFormCard.classList.add('animate-form-shake');
                }
                result.firstInvalidEl?.focus();
                return;
            }

            ctaFormHasValidationError = false;
            ctaWarningAlert?.classList.add('hidden');
            safeStorageSet(STORAGE_KEY_LEAD, { name: result.name, whatsapp: result.whatsapp, selectedProduct, timestamp: new Date().toISOString() });

            if (ctaSuccessBanner && ctaSuccessText) {
                ctaSuccessText.textContent = d.cta_success_msg;
                ctaSuccessBanner.classList.remove('hidden');
            }

            let waMessage = '';
            if (selectedProduct) {
                const prodLabel = getProductLocalizedName(selectedProduct);
                waMessage = currentLang === 'en'
                    ? 'Hello Coway Health Planner,\nMy Name: ' + result.name + '\nWhatsApp Number: ' + result.whatsapp + '\nI would like to ask about current promotions & installments for:\n- ' + prodLabel + '\nCatalog reference: ' + selectedProduct.image + '\n\nPlease share the details, thank you!'
                    : 'Halo Health Planner Coway,\nNama saya: ' + result.name + '\nNo. WhatsApp: ' + result.whatsapp + '\nSaya tertarik menanyakan promo & cicilan untuk produk:\n- ' + prodLabel + '\nReferensi katalog: ' + selectedProduct.image + '\n\nMohon infonya ya, terima kasih.';
            } else {
                waMessage = currentLang === 'en'
                    ? 'Hello Coway Health Planner,\nMy Name: ' + result.name + '\nWhatsApp Number: ' + result.whatsapp + '\nI would like a free consultation and details on the latest Coway product promotions.\n\nThank you!'
                    : 'Halo Health Planner Coway,\nNama saya: ' + result.name + '\nNo. WhatsApp: ' + result.whatsapp + '\nSaya ingin berkonsultasi dan menanyakan info promo terbaru produk Coway.\n\nMohon infonya ya, terima kasih.';
            }

            window.open('https://wa.me/' + WHATSAPP_TARGET + '?text=' + encodeURIComponent(waMessage), '_blank', 'noopener,noreferrer');
        });

        // Lightbox & Products
        const productGrid = document.getElementById('product-grid');
        const categoryTabs = document.querySelectorAll('.product-tab');
        const lightbox = document.getElementById('product-lightbox');
        const lightboxPanel = document.getElementById('lightbox-panel');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxPromoBtn = document.getElementById('lightbox-promo-btn');
        const lightboxPromoText = document.getElementById('lightbox-promo-text');
        const lightboxCloseBtn = document.getElementById('lightbox-close');
        const lightboxPrevBtn = document.getElementById('lightbox-prev');
        const lightboxNextBtn = document.getElementById('lightbox-next');

        function getCurrentLightboxItem() {
            const items = getCategoryItems(activeCategory);
            if (!items.length) return null;
            lightboxIndex = (lightboxIndex + items.length) % items.length;
            return items[lightboxIndex];
        }

        function updateLightboxContent() {
            const items = getCategoryItems(activeCategory);
            const item = getCurrentLightboxItem();
            if (!item || !lightboxImg) return;
            const d = getDict();
            lightboxImg.src = item.image;
            lightboxImg.alt = getProductLocalizedName(item);
            if (lightboxCounter) lightboxCounter.textContent = (lightboxIndex + 1) + ' / ' + items.length;
            if (lightboxPromoText) lightboxPromoText.textContent = d.prod_btn_promo;
        }

        function openLightbox(index) {
            if (!lightbox || !lightboxPanel) return;
            lightboxIndex = index;
            updateLightboxContent();
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () {
                lightbox.classList.remove('opacity-0');
                lightbox.classList.add('opacity-100');
                lightboxPanel.classList.remove('scale-95');
                lightboxPanel.classList.add('scale-100');
            });
        }

        function closeLightbox() {
            if (!lightbox || !lightboxPanel || lightbox.classList.contains('hidden')) return;
            lightbox.classList.remove('opacity-100');
            lightbox.classList.add('opacity-0');
            lightboxPanel.classList.remove('scale-100');
            lightboxPanel.classList.add('scale-95');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            setTimeout(function () {
                lightbox.classList.remove('flex');
                lightbox.classList.add('hidden');
            }, 200);
        }

        function selectProductAndGoToCta(item) {
            selectedProduct = item;
            safeStorageSet(STORAGE_KEY_PRODUCT, selectedProduct);
            renderSelectedProductBanner();
            closeLightbox();
            ctaSuccessBanner?.classList.add('hidden');
            ctaSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (ctaFormCard) {
                ctaFormCard.classList.remove('animate-cta-pulse');
                void ctaFormCard.offsetWidth;
                ctaFormCard.classList.add('animate-cta-pulse');
            }
            setTimeout(function () { ctaNameInput?.focus({ preventScroll: true }); }, 500);
        }

        function renderProducts(categoryKey, animate) {
            if (!productGrid) return;
            const items = getCategoryItems(categoryKey);
            const d = getDict();

            if (!items.length) {
                productGrid.className = 'mt-10 sm:mt-12 text-center py-10 text-sm text-slate-500';
                productGrid.textContent = d.prod_empty;
                return;
            }

            productGrid.className = items.length === 2
                ? 'mt-10 sm:mt-12 grid grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto gap-5'
                : 'mt-10 sm:mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5';

            productGrid.innerHTML = '';
            items.forEach(function (item, idx) {
                const localizedName = getProductLocalizedName(item);
                const card = document.createElement('article');
                card.className = 'group flex flex-col overflow-hidden rounded-2xl bg-white border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.10)] hover:-translate-y-1 hover:border-[#00A8E1]/50 hover:shadow-[0_20px_42px_-16px_rgba(0,104,181,0.18)] transition-all duration-300' + (animate ? ' animate-tab-enter' : '');
                if (animate) card.style.animationDelay = (idx * 60) + 'ms';

                card.innerHTML =
                    '<button type="button" data-zoom-index="' + idx + '" aria-label="' + d.prod_open_aria + '" class="zoom-trigger block w-full p-0 bg-white rounded-t-2xl overflow-hidden cursor-pointer focus:outline-none">' +
                        '<img src="' + item.image + '" alt="' + localizedName + '" loading="lazy" decoding="async" class="product-card-img w-full h-auto block object-contain transition-transform duration-500 ease-out group-hover:scale-[1.02]" />' +
                    '</button>' +
                    '<div class="p-3 pt-2 mt-auto bg-white">' +
                        '<button type="button" data-promo-id="' + item.id + '" class="promo-trigger w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-[0_6px_16px_-6px_rgba(0,168,225,0.65)] transition-all duration-200">' +
                            '<svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.5 0 .16 5.33.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.86 11.86 0 005.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zm-8.46 18.3h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.83 9.83 0 01-1.51-5.24c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.87-9.88 9.87z" /></svg>' +
                            '<span>' + d.prod_btn_promo + '</span>' +
                        '</button>' +
                    '</div>';

                const imgEl = card.querySelector('.product-card-img');
                imgEl?.addEventListener('error', function () {
                    if (this.dataset.fallbackApplied) return;
                    this.dataset.fallbackApplied = 'true';
                    this.src = 'https://placehold.co/640x760/FFFFFF/0068B5?text=' + encodeURIComponent(localizedName);
                });

                productGrid.appendChild(card);
            });

            productGrid.querySelectorAll('.zoom-trigger').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    const idx = parseInt(this.getAttribute('data-zoom-index'), 10);
                    if (!isNaN(idx)) openLightbox(idx);
                });
            });

            productGrid.querySelectorAll('.promo-trigger').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-promo-id');
                    const matched = productCatalog.find(function (p) { return p.id === targetId; });
                    if (matched) selectProductAndGoToCta(matched);
                });
            });
        }

        function setActiveCategoryTab(categoryKey) {
            activeCategory = categoryKey;
            categoryTabs.forEach(function (tab) {
                const isSelected = tab.getAttribute('data-category-tab') === categoryKey;
                const badge = tab.querySelector('.tab-count');
                tab.setAttribute('aria-selected', String(isSelected));
                if (isSelected) {
                    tab.classList.add('bg-[#00A8E1]', 'text-white', 'shadow-[0_6px_18px_-6px_rgba(0,168,225,0.65)]');
                    tab.classList.remove('text-slate-600', 'hover:text-[#00A8E1]', 'hover:bg-white/60');
                    badge?.classList.add('bg-white/25', 'text-white');
                    badge?.classList.remove('bg-slate-200/80', 'text-slate-600');
                } else {
                    tab.classList.remove('bg-[#00A8E1]', 'text-white', 'shadow-[0_6px_18px_-6px_rgba(0,168,225,0.65)]');
                    tab.classList.add('text-slate-600', 'hover:text-[#00A8E1]', 'hover:bg-white/60');
                    badge?.classList.remove('bg-white/25', 'text-white');
                    badge?.classList.add('bg-slate-200/80', 'text-slate-600');
                }
            });
            renderProducts(categoryKey, true);
        }

        categoryTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const next = this.getAttribute('data-category-tab');
                if (next && next !== activeCategory) setActiveCategoryTab(next);
            });
        });

        document.querySelectorAll('.footer-cat-link').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const cat = this.getAttribute('data-footer-category');
                if (cat) {
                    setActiveCategoryTab(cat);
                    document.getElementById('product')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        lightboxPromoBtn?.addEventListener('click', function () {
            const item = getCurrentLightboxItem();
            if (item) selectProductAndGoToCta(item);
        });
        lightboxCloseBtn?.addEventListener('click', closeLightbox);
        lightboxPrevBtn?.addEventListener('click', function () { lightboxIndex -= 1; updateLightboxContent(); });
        lightboxNextBtn?.addEventListener('click', function () { lightboxIndex += 1; updateLightboxContent(); });
        lightbox?.addEventListener('click', function (e) { if (e.target === lightbox) closeLightbox(); });
        document.addEventListener('keydown', function (e) {
            if (!lightbox || lightbox.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            else if (e.key === 'ArrowLeft') { lightboxIndex -= 1; updateLightboxContent(); }
            else if (e.key === 'ArrowRight') { lightboxIndex += 1; updateLightboxContent(); }
        });

        // FAQ Accordion
        const faqAccordion = document.getElementById('faq-accordion');
        function renderFaqAccordion() {
            if (!faqAccordion) return;
            faqAccordion.innerHTML = '';
            faqItems.forEach(function (item, idx) {
                const isOpen = idx === openFaqIndex;
                const q = currentLang === 'en' ? (item.q_en || item.q_id) : item.q_id;
                const a = currentLang === 'en' ? (item.a_en || item.a_id) : item.a_id;
                const el = document.createElement('div');
                el.className = 'faq-item rounded-2xl bg-white border transition-all duration-200 ' + (isOpen ? 'border-[#00A8E1]/50 shadow-[0_12px_30px_-14px_rgba(0,104,181,0.16)]' : 'border-slate-200/80 hover:border-[#00A8E1]/35');
                el.setAttribute('data-open', String(isOpen));
                el.innerHTML =
                    '<button type="button" aria-expanded="' + String(isOpen) + '" class="w-full flex items-center justify-between gap-4 px-5 sm:px-6 py-4 sm:py-5 text-left">' +
                        '<span class="text-sm sm:text-base font-bold text-slate-900 leading-snug">' + q + '</span>' +
                        '<span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 ' + (isOpen ? 'bg-[#00A8E1] text-white' : 'bg-[#E6F7FD] text-[#00A8E1]') + '">' +
                            '<svg class="faq-chevron w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>' +
                        '</span>' +
                    '</button>' +
                    '<div class="faq-content"><div><p class="px-5 sm:px-6 pb-5 text-sm sm:text-[15px] text-slate-600 leading-relaxed">' + a + '</p></div></div>';

                el.querySelector('button')?.addEventListener('click', function () {
                    openFaqIndex = openFaqIndex === idx ? -1 : idx;
                    renderFaqAccordion();
                });
                faqAccordion.appendChild(el);
            });
        }

        // Section 3A: Banner Slider
        const sliderContainer = document.getElementById('banner-slider-container');
        const sliderTrack = document.getElementById('slider-track');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        const dots = document.querySelectorAll('.slider-dot');

        if (sliderContainer && sliderTrack && dots.length > 1) {
            const totalSlides = dots.length;
            let currentIndex = 0;
            let autoPlayTimer = null;
            let touchStartX = 0;

            function goToSlide(index) {
                currentIndex = (index + totalSlides) % totalSlides;
                sliderTrack.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
                dots.forEach(function (dot, i) {
                    const isActive = i === currentIndex;
                    dot.setAttribute('aria-selected', String(isActive));
                    dot.classList.toggle('w-8', isActive);
                    dot.classList.toggle('bg-[#00A8E1]', isActive);
                    dot.classList.toggle('w-2.5', !isActive);
                    dot.classList.toggle('bg-slate-300', !isActive);
                });
            }
            function startAutoPlay() {
                clearInterval(autoPlayTimer);
                autoPlayTimer = setInterval(function () { goToSlide(currentIndex + 1); }, 5000);
            }

            prevBtn?.addEventListener('click', function () { goToSlide(currentIndex - 1); startAutoPlay(); });
            nextBtn?.addEventListener('click', function () { goToSlide(currentIndex + 1); startAutoPlay(); });
            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    const target = parseInt(this.getAttribute('data-slide-to'), 10);
                    if (!isNaN(target)) { goToSlide(target); startAutoPlay(); }
                });
            });
            sliderContainer.addEventListener('mouseenter', function () { clearInterval(autoPlayTimer); });
            sliderContainer.addEventListener('mouseleave', startAutoPlay);
            sliderContainer.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].clientX; clearInterval(autoPlayTimer); }, { passive: true });
            sliderContainer.addEventListener('touchend', function (e) {
                const diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 45) goToSlide(diff > 0 ? currentIndex + 1 : currentIndex - 1);
                startAutoPlay();
            }, { passive: true });
            startAutoPlay();
        }

        // Section 3B: Promo Gallery Slider
        const promoGalleryContainer = document.getElementById('promo-gallery-container');
        const promoGalleryTrack = document.getElementById('promo-gallery-track');
        const promoGalleryPrev = document.getElementById('promo-gallery-prev');
        const promoGalleryNext = document.getElementById('promo-gallery-next');
        const promoGalleryDotsWrap = document.getElementById('promo-gallery-dots');

        if (promoGalleryContainer && promoGalleryTrack && promoGalleryDotsWrap && promoGalleryImages.length > 0) {
            const totalGalleryItems = promoGalleryImages.length;
            const galleryCloneCount = totalGalleryItems > 1 ? Math.min(3, totalGalleryItems) : 0;
            let galleryIndex = 0;
            let galleryAnimating = false;
            let galleryResetTimer = null;
            let galleryAutoTimer = null;
            let galleryTouchStartX = 0;

            for (let i = 0; i < totalGalleryItems + galleryCloneCount; i++) {
                const item = promoGalleryImages[i % totalGalleryItems];
                const slide = document.createElement('div');
                slide.className = 'w-full md:w-1/3 flex-shrink-0 px-2';
                const frame = document.createElement('div');
                frame.className = 'w-full aspect-square rounded-2xl overflow-hidden bg-white border border-slate-200/80 shadow-[0_8px_24px_-12px_rgba(15,23,42,0.12)] hover:border-[#00A8E1]/50 transition-all duration-300 flex items-center justify-center';
                const img = document.createElement('img');
                img.src = item.src;
                img.alt = item.alt;
                img.loading = 'lazy';
                img.draggable = false;
                img.className = 'w-full h-full object-contain block select-none';
                img.addEventListener('error', function () {
                    if (this.dataset.fallbackApplied) return;
                    this.dataset.fallbackApplied = 'true';
                    this.src = 'https://placehold.co/600x600/FFFFFF/0068B5?text=' + encodeURIComponent(item.alt);
                });
                frame.appendChild(img);
                slide.appendChild(frame);
                promoGalleryTrack.appendChild(slide);
            }

            const galleryDots = [];
            if (totalGalleryItems > 1) {
                for (let d = 0; d < totalGalleryItems; d++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('role', 'tab');
                    dot.setAttribute('aria-label', 'Promo ' + (d + 1));
                    dot.className = d === 0
                        ? 'h-2.5 w-8 rounded-full bg-[#00A8E1] transition-all duration-300'
                        : 'h-2.5 w-2.5 rounded-full bg-slate-300 hover:bg-[#00A8E1]/60 transition-all duration-300';
                    dot.addEventListener('click', function () {
                        clearTimeout(galleryResetTimer);
                        galleryAnimating = false;
                        galleryIndex = d;
                        applyGalleryTransform(true);
                        updateGalleryDots();
                        startGalleryAutoPlay();
                    });
                    promoGalleryDotsWrap.appendChild(dot);
                    galleryDots.push(dot);
                }
            }

            function getGalleryStepPercent() { return window.innerWidth >= 768 ? 100 / 3 : 100; }
            function applyGalleryTransform(withTransition) {
                promoGalleryTrack.style.transition = withTransition ? 'transform 550ms cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
                promoGalleryTrack.style.transform = 'translateX(-' + (galleryIndex * getGalleryStepPercent()) + '%)';
            }
            function updateGalleryDots() {
                const activeReal = ((galleryIndex % totalGalleryItems) + totalGalleryItems) % totalGalleryItems;
                galleryDots.forEach(function (dot, idx) {
                    const isActive = idx === activeReal;
                    dot.classList.toggle('w-8', isActive);
                    dot.classList.toggle('bg-[#00A8E1]', isActive);
                    dot.classList.toggle('w-2.5', !isActive);
                    dot.classList.toggle('bg-slate-300', !isActive);
                });
            }
            function slideGalleryNext() {
                if (galleryAnimating || totalGalleryItems <= 1) return;
                galleryAnimating = true;
                galleryIndex += 1;
                applyGalleryTransform(true);
                updateGalleryDots();
                clearTimeout(galleryResetTimer);
                galleryResetTimer = setTimeout(function () {
                    if (galleryIndex >= totalGalleryItems) {
                        galleryIndex = 0;
                        applyGalleryTransform(false);
                        void promoGalleryTrack.offsetWidth;
                    }
                    galleryAnimating = false;
                }, 570);
            }
            function slideGalleryPrev() {
                if (galleryAnimating || totalGalleryItems <= 1) return;
                galleryAnimating = true;
                if (galleryIndex <= 0) {
                    galleryIndex = totalGalleryItems;
                    applyGalleryTransform(false);
                    void promoGalleryTrack.offsetWidth;
                }
                galleryIndex -= 1;
                applyGalleryTransform(true);
                updateGalleryDots();
                clearTimeout(galleryResetTimer);
                galleryResetTimer = setTimeout(function () { galleryAnimating = false; }, 570);
            }
            function startGalleryAutoPlay() {
                clearInterval(galleryAutoTimer);
                if (totalGalleryItems > 1) galleryAutoTimer = setInterval(slideGalleryNext, 3500);
            }

            promoGalleryPrev?.addEventListener('click', function () { slideGalleryPrev(); startGalleryAutoPlay(); });
            promoGalleryNext?.addEventListener('click', function () { slideGalleryNext(); startGalleryAutoPlay(); });
            promoGalleryContainer.addEventListener('mouseenter', function () { clearInterval(galleryAutoTimer); });
            promoGalleryContainer.addEventListener('mouseleave', startGalleryAutoPlay);
            promoGalleryContainer.addEventListener('touchstart', function (e) { galleryTouchStartX = e.changedTouches[0].clientX; clearInterval(galleryAutoTimer); }, { passive: true });
            promoGalleryContainer.addEventListener('touchend', function (e) {
                const diff = galleryTouchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 45) diff > 0 ? slideGalleryNext() : slideGalleryPrev();
                startGalleryAutoPlay();
            }, { passive: true });
            window.addEventListener('resize', function () {
                galleryIndex = ((galleryIndex % totalGalleryItems) + totalGalleryItems) % totalGalleryItems;
                applyGalleryTransform(false);
            });
            applyGalleryTransform(false);
            startGalleryAutoPlay();
        }

        // Sync with global language switch
        window.addEventListener('coway:lang-change', function (e) {
            currentLang = e.detail.lang;
            renderProducts(activeCategory, false);
            renderSelectedProductBanner();
            renderFaqAccordion();
            if (ctaFormHasValidationError) validateCtaForm(true);
            if (lightbox && !lightbox.classList.contains('hidden')) updateLightboxContent();
        });

        // Init
        const savedProduct = safeStorageGet(STORAGE_KEY_PRODUCT);
        if (savedProduct && savedProduct.id && savedProduct.image) selectedProduct = savedProduct;
        renderProducts(activeCategory, false);
        renderSelectedProductBanner();
        renderFaqAccordion();
    })();
</script>
@endpush
