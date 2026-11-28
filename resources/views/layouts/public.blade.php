<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @php
        $ga4Id = trim((string) $siteSettings->get('ga4_measurement_id', ''));
        $metaPixelId = trim((string) $siteSettings->get('meta_pixel_id', ''));
        $gtmId = trim((string) $siteSettings->get('gtm_container_id', ''));
        $customHeadScript = (string) $siteSettings->get('custom_head_script', '');
        $customBodyScript = (string) $siteSettings->get('custom_body_script', '');
        $socialLinks = $siteSettings->socialLinks();
        $hpName = (string) $siteSettings->get('health_planner_name', 'Health Planner Resmi Coway');
        $hpId = (string) $siteSettings->get('health_planner_id', 'HP-202601');
        $hoursId = (string) $siteSettings->get('consultation_hours_id', '');
        $hoursEn = (string) $siteSettings->get('consultation_hours_en', '');
        $isHome = request()->routeIs('home');
        $isMitra = request()->routeIs('mitra');
        $isArticles = request()->routeIs('articles.*');
    @endphp

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Coway Indonesia — Mitra Anda untuk Hidup Sehat')</title>
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')" />
    @endif

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        coway: {
                            blue: '#00A8E1',
                            mid: '#0068B5',
                            deep: '#004785',
                            bento: '#005596',
                            light: '#E6F7FD',
                            ice: '#F3FAFE',
                        },
                    },
                },
            },
        };
    </script>

    <style>
        @keyframes tabFadeSlide {
            from { opacity: 0; transform: translateY(10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-tab-enter { animation: tabFadeSlide 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes formShake {
            0%, 100% { transform: translateX(0); }
            18% { transform: translateX(-7px); }
            36% { transform: translateX(7px); }
            54% { transform: translateX(-5px); }
            72% { transform: translateX(5px); }
            88% { transform: translateX(-2px); }
        }
        .animate-form-shake { animation: formShake 0.42s cubic-bezier(0.36, 0.07, 0.19, 0.97) both; }
        @keyframes ctaCardPulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 168, 225, 0.55), 0 24px 50px -15px rgba(0, 71, 133, 0.35); }
            60% { box-shadow: 0 0 0 12px rgba(0, 168, 225, 0), 0 24px 50px -15px rgba(0, 71, 133, 0.35); }
            100% { box-shadow: 0 0 0 0 rgba(0, 168, 225, 0), 0 24px 50px -15px rgba(0, 71, 133, 0.25); }
        }
        .animate-cta-pulse { animation: ctaCardPulse 0.95s ease-out; }
        .faq-content {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.3s cubic-bezier(0.25, 0.8, 0.25, 1), opacity 0.25s ease;
            opacity: 0;
        }
        .faq-item[data-open="true"] .faq-content { grid-template-rows: 1fr; opacity: 1; }
        .faq-content > div { overflow: hidden; }
        .faq-chevron { transition: transform 0.28s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .faq-item[data-open="true"] .faq-chevron { transform: rotate(180deg); }
    </style>

    @if ($gtmId !== '')
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@js($gtmId));</script>
    @endif

    @if ($ga4Id !== '')
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4Id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($ga4Id));
        </script>
    @endif

    @if ($metaPixelId !== '')
        <!-- Meta Pixel -->
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @js($metaPixelId));
            fbq('track', 'PageView');
        </script>
    @endif

    @if (trim($customHeadScript) !== '')
        {!! $customHeadScript !!}
    @endif
</head>
<body class="bg-white text-slate-800 font-sans antialiased selection:bg-[#00A8E1]/20 selection:text-[#004785]">
    @if ($gtmId !== '')
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    @if ($metaPixelId !== '')
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ urlencode($metaPixelId) }}&ev=PageView&noscript=1" alt="" /></noscript>
    @endif

    <!-- ======================================================================= -->
    <!-- SECTION 1: HEADER MENU (STICKY, WHITE, BILINGUAL ID|EN, MOBILE DRAWER)  -->
    <!-- ======================================================================= -->
    <header id="site-header" class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-100 transition-shadow duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Coway SVG Logo -->
                <a href="{{ route('home') }}" aria-label="Coway Indonesia Home"
                   class="flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#00A8E1] rounded-lg py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 46" class="h-8 sm:h-9 w-auto" role="img" aria-label="Coway Logo">
                        <g fill="none" stroke="#00A8E1" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M 26 13 A 11 11 0 1 0 26 25" />
                            <circle cx="49" cy="19" r="11" />
                            <path d="M 73 9.5 L 79 29.5 L 86.5 13 L 94 29.5 L 100 9.5" />
                            <circle cx="122" cy="19" r="11" />
                            <path d="M 133 9 L 133 29.5" />
                            <path d="M 147 9.5 L 158.4 27.5" />
                            <path d="M 168 9.5 L 152 39.5" />
                        </g>
                    </svg>
                </a>

                <!-- Desktop Nav + Language Switcher -->
                <div class="hidden md:flex items-center gap-8">
                    <nav aria-label="Main Navigation" class="flex items-center space-x-7 lg:space-x-8">
                        <a href="{{ $isHome ? '#home' : route('home') }}" data-i18n="nav_home"
                           class="nav-link relative py-2 text-[15px] transition-colors duration-200 {{ $isHome ? "font-semibold text-[#00A8E1] after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2.5px] after:w-full after:rounded-full after:bg-[#00A8E1]" : 'font-medium text-slate-700 hover:text-[#00A8E1]' }}">
                            Beranda
                        </a>
                        <a href="{{ $isHome ? '#product' : route('home').'#product' }}" data-i18n="nav_product"
                           class="nav-link relative py-2 text-[15px] font-medium text-slate-700 hover:text-[#00A8E1] transition-colors duration-200">
                            Produk
                        </a>
                        <a href="{{ route('mitra') }}" data-i18n="nav_partner"
                           class="nav-link relative py-2 text-[15px] transition-colors duration-200 {{ $isMitra ? "font-semibold text-[#00A8E1] after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2.5px] after:w-full after:rounded-full after:bg-[#00A8E1]" : 'font-medium text-slate-700 hover:text-[#00A8E1]' }}">
                            Mitra
                        </a>
                        <a href="{{ route('articles.index') }}" data-i18n="nav_article"
                           class="nav-link relative py-2 text-[15px] transition-colors duration-200 {{ $isArticles ? "font-semibold text-[#00A8E1] after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2.5px] after:w-full after:rounded-full after:bg-[#00A8E1]" : 'font-medium text-slate-700 hover:text-[#00A8E1]' }}">
                            Artikel
                        </a>
                        <a href="{{ $isHome ? '#cta' : route('home').'#cta' }}" data-i18n="nav_contact"
                           class="nav-link relative py-2 text-[15px] font-medium text-slate-700 hover:text-[#00A8E1] transition-colors duration-200">
                            Kontak
                        </a>
                    </nav>

                    <div role="group" aria-label="Pilih Bahasa" class="inline-flex items-center p-1 rounded-full bg-slate-100 border border-slate-200/80">
                        <button type="button" data-lang-btn="id" aria-pressed="true"
                                class="lang-btn px-3 py-1 rounded-full text-xs font-bold tracking-wide transition-all duration-200 bg-[#00A8E1] text-white shadow-sm">
                            ID
                        </button>
                        <button type="button" data-lang-btn="en" aria-pressed="false"
                                class="lang-btn px-3 py-1 rounded-full text-xs font-bold tracking-wide transition-all duration-200 text-slate-500 hover:text-[#00A8E1]">
                            EN
                        </button>
                    </div>
                </div>

                <!-- Mobile Controls -->
                <div class="flex md:hidden items-center gap-2.5">
                    <div role="group" aria-label="Pilih Bahasa Mobile" class="inline-flex items-center p-0.5 rounded-full bg-slate-100 border border-slate-200/80">
                        <button type="button" data-lang-btn="id" aria-pressed="true"
                                class="lang-btn px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wide transition-all duration-200 bg-[#00A8E1] text-white shadow-sm">
                            ID
                        </button>
                        <button type="button" data-lang-btn="en" aria-pressed="false"
                                class="lang-btn px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wide transition-all duration-200 text-slate-500 hover:text-[#00A8E1]">
                            EN
                        </button>
                    </div>

                    <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl hover:bg-[#00A8E1]/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#00A8E1] transition-colors duration-200">
                        <span class="sr-only">Toggle Navigation</span>
                        <div class="w-6 h-5 flex flex-col justify-between items-center relative">
                            <span id="bar-1" class="block w-6 h-[2.75px] bg-[#00A8E1] rounded-full transition-all duration-300 ease-in-out origin-center"></span>
                            <span id="bar-2" class="block w-6 h-[2.75px] bg-[#00A8E1] rounded-full transition-all duration-300 ease-in-out"></span>
                            <span id="bar-3" class="block w-6 h-[2.75px] bg-[#00A8E1] rounded-full transition-all duration-300 ease-in-out origin-center"></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="md:hidden overflow-hidden max-h-0 opacity-0 transition-all duration-300 ease-in-out bg-white border-t border-slate-100">
            <nav aria-label="Mobile Navigation" class="max-w-6xl mx-auto px-4 pt-3 pb-5 space-y-1.5">
                <a href="{{ $isHome ? '#home' : route('home') }}" data-i18n="nav_home"
                   class="mobile-nav-link block px-4 py-3 rounded-xl text-[15px] transition-colors duration-200 {{ $isHome ? 'font-semibold text-[#00A8E1] bg-[#00A8E1]/10' : 'font-medium text-slate-700 hover:text-[#00A8E1] hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ $isHome ? '#product' : route('home').'#product' }}" data-i18n="nav_product"
                   class="mobile-nav-link block px-4 py-3 rounded-xl text-[15px] font-medium text-slate-700 hover:text-[#00A8E1] hover:bg-slate-50 transition-colors duration-200">
                    Produk
                </a>
                <a href="{{ route('mitra') }}" data-i18n="nav_partner"
                   class="mobile-nav-link block px-4 py-3 rounded-xl text-[15px] transition-colors duration-200 {{ $isMitra ? 'font-semibold text-[#00A8E1] bg-[#00A8E1]/10' : 'font-medium text-slate-700 hover:text-[#00A8E1] hover:bg-slate-50' }}">
                    Mitra
                </a>
                <a href="{{ route('articles.index') }}" data-i18n="nav_article"
                   class="mobile-nav-link block px-4 py-3 rounded-xl text-[15px] transition-colors duration-200 {{ $isArticles ? 'font-semibold text-[#00A8E1] bg-[#00A8E1]/10' : 'font-medium text-slate-700 hover:text-[#00A8E1] hover:bg-slate-50' }}">
                    Artikel
                </a>
                <a href="{{ $isHome ? '#cta' : route('home').'#cta' }}" data-i18n="nav_contact"
                   class="mobile-nav-link block px-4 py-3 rounded-xl text-[15px] font-medium text-slate-700 hover:text-[#00A8E1] hover:bg-slate-50 transition-colors duration-200">
                    Kontak
                </a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- ======================================================================= -->
    <!-- SECTION 9: FOOTER (DEEP NAVY-SLATE, 4 COLUMNS, DYNAMIC SOCIAL MEDIA)    -->
    <!-- ======================================================================= -->
    <footer id="footer" class="w-full bg-[#0B1E33] text-slate-300 border-t-4 border-[#00A8E1]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
                <!-- Column 1: Brand, Health Planner Identity & Dynamic Social Media -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" aria-label="Coway Indonesia Home" class="inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#00A8E1] rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 46" class="h-8 w-auto" role="img" aria-label="Coway Logo">
                            <g fill="none" stroke="#00A8E1" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M 26 13 A 11 11 0 1 0 26 25" />
                                <circle cx="49" cy="19" r="11" />
                                <path d="M 73 9.5 L 79 29.5 L 86.5 13 L 94 29.5 L 100 9.5" />
                                <circle cx="122" cy="19" r="11" />
                                <path d="M 133 9 L 133 29.5" />
                                <path d="M 147 9.5 L 158.4 27.5" />
                                <path d="M 168 9.5 L 152 39.5" />
                            </g>
                        </svg>
                    </a>

                    <p class="text-xs sm:text-sm font-semibold tracking-wide text-[#7DD3FC]">
                        Clean Air &bull; Pure Water &bull; Better Life
                    </p>

                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-[#00A8E1]"></span>
                        <span data-i18n="footer_hp_badge" class="text-xs font-semibold text-white">
                            {{ $hpName }} &bull; ID: {{ $hpId }}
                        </span>
                    </div>

                    <p data-i18n="footer_hours" class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        {{ $hoursId }}
                    </p>

                    @if (count($socialLinks) > 0)
                        <div class="pt-1">
                            <p data-i18n="footer_social_title" class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">
                                Ikuti Kami
                            </p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                @foreach ($socialLinks as $platform => $social)
                                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                       aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"
                                       class="w-9 h-9 rounded-full bg-white/10 border border-white/10 text-slate-200 hover:bg-[#00A8E1] hover:border-[#00A8E1] hover:text-white flex items-center justify-center transition-all duration-200">
                                        @if ($platform === 'instagram')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                        @elseif ($platform === 'facebook')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35C.597 0 0 .597 0 1.326v21.348C0 23.403.597 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.597 1.323-1.326V1.326C24 .597 23.403 0 22.675 0z"/></svg>
                                        @elseif ($platform === 'tiktok')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                                        @elseif ($platform === 'youtube')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        @elseif ($platform === 'linkedin')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Column 2: Quick Navigation -->
                <div class="lg:col-span-2">
                    <h3 data-i18n="footer_nav_title" class="text-sm font-bold uppercase tracking-wider text-white mb-4">Navigasi</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" data-i18n="footer_nav_home" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">Beranda</a></li>
                        <li><a href="{{ route('home') }}#product" data-i18n="footer_nav_product" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">Produk Kami</a></li>
                        <li><a href="{{ route('mitra') }}" data-i18n="nav_partner" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">Mitra</a></li>
                        <li><a href="{{ route('articles.index') }}" data-i18n="nav_article" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">Artikel</a></li>
                        <li><a href="{{ route('home') }}#cta" data-i18n="footer_nav_cta" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">Konsultasi Promo</a></li>
                        <li><a href="{{ route('home') }}#faq" data-i18n="footer_nav_faq" class="text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">FAQ</a></li>
                    </ul>
                </div>

                <!-- Column 3: Product Categories -->
                <div class="lg:col-span-3">
                    <h3 data-i18n="footer_cat_title" class="text-sm font-bold uppercase tracking-wider text-white mb-4">Kategori Produk</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            @if ($isHome)
                                <button type="button" data-footer-category="water" class="footer-cat-link inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200 focus:outline-none">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_water">Water Purifier</span>
                                </button>
                            @else
                                <a href="{{ route('home') }}#product" class="inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_water">Water Purifier</span>
                                </a>
                            @endif
                        </li>
                        <li>
                            @if ($isHome)
                                <button type="button" data-footer-category="air" class="footer-cat-link inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200 focus:outline-none">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_air">Air Purifier</span>
                                </button>
                            @else
                                <a href="{{ route('home') }}#product" class="inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_air">Air Purifier</span>
                                </a>
                            @endif
                        </li>
                        <li>
                            @if ($isHome)
                                <button type="button" data-footer-category="others" class="footer-cat-link inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200 focus:outline-none">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_others">Lainnya</span>
                                </button>
                            @else
                                <a href="{{ route('home') }}#product" class="inline-flex items-center gap-2 text-slate-300 hover:text-[#00A8E1] transition-colors duration-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00A8E1]"></span>
                                    <span data-i18n="tab_others">Lainnya</span>
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>

                <!-- Column 4: Coverage & CTA -->
                <div class="lg:col-span-3 space-y-4">
                    <h3 data-i18n="footer_service_title" class="text-sm font-bold uppercase tracking-wider text-white">Layanan &amp; Area Cakupan</h3>
                    <p data-i18n="footer_coverage" class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Area layanan pengiriman &amp; instalasi gratis: Jabodetabek, Bandung, Surabaya, Medan, Semarang, Bali, dan kota besar lainnya.
                    </p>
                    <p data-i18n="footer_heart_note" class="text-xs text-slate-400 leading-relaxed">
                        Didukung layanan berkala CODY Heart Service setiap 2 bulan untuk sanitasi &amp; ganti filter.
                    </p>
                    <a href="{{ $isHome ? '#cta' : route('home').'#cta' }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-md transition-colors duration-200">
                        <span data-i18n="footer_cta_btn">Konsultasi Promo Gratis</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Compliance Disclaimer Box -->
            <div class="mt-12 rounded-2xl bg-white/[0.04] border border-white/10 p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#00A8E1] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <div>
                        <p data-i18n="footer_disclaimer_title" class="text-xs font-bold uppercase tracking-wider text-white mb-1">
                            Pemberitahuan Kepatuhan Health Planner Resmi
                        </p>
                        <p data-i18n="footer_disclaimer_body" class="text-xs text-slate-400 leading-relaxed">
                            Website ini dikelola oleh Mitra / Health Planner Resmi Coway Indonesia sebagai media informasi produk dan konsultasi pelanggan, serta bukan merupakan situs resmi korporat PT Coway International Indonesia. Situs ini tidak melayani proses pembayaran atau checkout secara langsung; seluruh pendaftaran, verifikasi, dan transaksi pembayaran resmi diproses langsung melalui kanal resmi PT Coway International Indonesia.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p data-i18n="footer_copyright">
                    &copy; {{ date('Y') }} {{ $siteSettings->get('site_name', 'Coway Indonesia') }}. All rights reserved.
                </p>
                <p class="text-slate-500">
                    Clean Air &bull; Pure Water &bull; Better Life
                </p>
            </div>
        </div>
    </footer>

    <!-- Shared Header, Mobile Drawer & Global Bilingual Engine -->
    <script>
        window.COWAY_SHARED_I18N = {
            id: {
                nav_home: 'Beranda',
                nav_product: 'Produk',
                nav_partner: 'Mitra',
                nav_article: 'Artikel',
                nav_contact: 'Kontak',
                tab_water: 'Water Purifier',
                tab_air: 'Air Purifier',
                tab_others: 'Lainnya',
                footer_hp_badge: @js($hpName.' • ID: '.$hpId),
                footer_hours: @js($hoursId),
                footer_social_title: 'Ikuti Kami',
                footer_nav_title: 'Navigasi',
                footer_nav_home: 'Beranda',
                footer_nav_product: 'Produk Kami',
                footer_nav_cta: 'Konsultasi Promo',
                footer_nav_faq: 'FAQ',
                footer_cat_title: 'Kategori Produk',
                footer_service_title: 'Layanan & Area Cakupan',
                footer_coverage: 'Area layanan pengiriman & instalasi gratis: Jabodetabek, Bandung, Surabaya, Medan, Semarang, Bali, dan kota besar lainnya.',
                footer_heart_note: 'Didukung layanan berkala CODY Heart Service setiap 2 bulan untuk sanitasi & ganti filter.',
                footer_cta_btn: 'Konsultasi Promo Gratis',
                footer_disclaimer_title: 'Pemberitahuan Kepatuhan Health Planner Resmi',
                footer_disclaimer_body: 'Website ini dikelola oleh Mitra / Health Planner Resmi Coway Indonesia sebagai media informasi produk dan konsultasi pelanggan, serta bukan merupakan situs resmi korporat PT Coway International Indonesia. Situs ini tidak melayani proses pembayaran atau checkout secara langsung; seluruh pendaftaran, verifikasi, dan transaksi pembayaran resmi diproses langsung melalui kanal resmi PT Coway International Indonesia.',
                footer_copyright: @js('© '.date('Y').' '.$siteSettings->get('site_name', 'Coway Indonesia').'. All rights reserved.'),
            },
            en: {
                nav_home: 'Home',
                nav_product: 'Product',
                nav_partner: 'Partner',
                nav_article: 'Article',
                nav_contact: 'Contact',
                tab_water: 'Water Purifier',
                tab_air: 'Air Purifier',
                tab_others: 'Others',
                footer_hp_badge: @js($hpName.' • ID: '.$hpId),
                footer_hours: @js($hoursEn ?: $hoursId),
                footer_social_title: 'Follow Us',
                footer_nav_title: 'Navigation',
                footer_nav_home: 'Home',
                footer_nav_product: 'Our Products',
                footer_nav_cta: 'Promo Consultation',
                footer_nav_faq: 'FAQ',
                footer_cat_title: 'Product Categories',
                footer_service_title: 'Service & Coverage Areas',
                footer_coverage: 'Free delivery & installation coverage: Greater Jakarta (Jabodetabek), Bandung, Surabaya, Medan, Semarang, Bali, and other major cities.',
                footer_heart_note: 'Backed by scheduled CODY Heart Service every 2 months for sanitization & filter replacement.',
                footer_cta_btn: 'Free Promo Consultation',
                footer_disclaimer_title: 'Official Health Planner Compliance Notice',
                footer_disclaimer_body: 'This website is managed by an Official Coway Indonesia Health Planner / Partner for product information and customer consultation, and is not the official corporate website of PT Coway International Indonesia. This site does not process direct checkout payments; all official registrations, verifications, and payments are processed directly through PT Coway International Indonesia official channels.',
                footer_copyright: @js('© '.date('Y').' '.$siteSettings->get('site_name', 'Coway Indonesia').'. All rights reserved.'),
            },
        };

        (function () {
            const header = document.getElementById('site-header');
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const bar1 = document.getElementById('bar-1');
            const bar2 = document.getElementById('bar-2');
            const bar3 = document.getElementById('bar-3');
            let isMenuOpen = false;

            function toggleMobileMenu(forceState) {
                isMenuOpen = typeof forceState === 'boolean' ? forceState : !isMenuOpen;
                if (!menuBtn || !mobileMenu) return;
                menuBtn.setAttribute('aria-expanded', String(isMenuOpen));
                if (isMenuOpen) {
                    mobileMenu.classList.remove('max-h-0', 'opacity-0');
                    mobileMenu.classList.add('max-h-96', 'opacity-100');
                    bar1?.classList.add('translate-y-[8.5px]', 'rotate-45');
                    bar2?.classList.add('opacity-0', 'scale-x-0');
                    bar3?.classList.add('-translate-y-[8.5px]', '-rotate-45');
                } else {
                    mobileMenu.classList.add('max-h-0', 'opacity-0');
                    mobileMenu.classList.remove('max-h-96', 'opacity-100');
                    bar1?.classList.remove('translate-y-[8.5px]', 'rotate-45');
                    bar2?.classList.remove('opacity-0', 'scale-x-0');
                    bar3?.classList.remove('-translate-y-[8.5px]', '-rotate-45');
                }
            }

            menuBtn?.addEventListener('click', function () { toggleMobileMenu(); });
            document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                link.addEventListener('click', function () { if (isMenuOpen) toggleMobileMenu(false); });
            });
            window.addEventListener('scroll', function () {
                if (!header) return;
                header.classList.toggle('shadow-[0_6px_24px_-12px_rgba(15,23,42,0.14)]', window.scrollY > 10);
            }, { passive: true });
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 768 && isMenuOpen) toggleMobileMenu(false);
            });

            // Shared language state & switcher
            function getSavedLang() {
                try {
                    const saved = window.localStorage.getItem('coway_lang');
                    return saved === 'en' ? 'en' : 'id';
                } catch (e) {
                    return 'id';
                }
            }

            window.cowayCurrentLang = getSavedLang();

            window.applyCowayLanguage = function (lang) {
                const nextLang = lang === 'en' ? 'en' : 'id';
                window.cowayCurrentLang = nextLang;
                try { window.localStorage.setItem('coway_lang', nextLang); } catch (e) {}

                document.documentElement.lang = nextLang;
                const sharedDict = window.COWAY_SHARED_I18N[nextLang] || window.COWAY_SHARED_I18N.id;
                const pageDict = (window.COWAY_PAGE_I18N && window.COWAY_PAGE_I18N[nextLang]) ? window.COWAY_PAGE_I18N[nextLang] : {};
                const dict = Object.assign({}, sharedDict, pageDict);

                if (dict.page_title) {
                    document.title = dict.page_title;
                }

                document.querySelectorAll('[data-i18n]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n');
                    if (!dict[key] || typeof dict[key] !== 'string') return;

                    const firstChild = el.firstElementChild;
                    if (firstChild && (firstChild.tagName === 'SPAN' || firstChild.tagName === 'SVG' || firstChild.tagName === 'svg')) {
                        Array.from(el.childNodes).forEach(function (node) {
                            if (node.nodeType === Node.TEXT_NODE) node.remove();
                        });
                        el.appendChild(document.createTextNode(' ' + dict[key]));
                    } else {
                        el.textContent = dict[key];
                    }
                });

                document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
                    const key = el.getAttribute('data-i18n-placeholder');
                    if (dict[key] && typeof dict[key] === 'string') {
                        el.setAttribute('placeholder', dict[key]);
                    }
                });

                document.querySelectorAll('.lang-btn').forEach(function (btn) {
                    const isSelected = btn.getAttribute('data-lang-btn') === nextLang;
                    btn.setAttribute('aria-pressed', String(isSelected));
                    if (isSelected) {
                        btn.classList.add('bg-[#00A8E1]', 'text-white', 'shadow-sm');
                        btn.classList.remove('text-slate-500', 'hover:text-[#00A8E1]');
                    } else {
                        btn.classList.remove('bg-[#00A8E1]', 'text-white', 'shadow-sm');
                        btn.classList.add('text-slate-500', 'hover:text-[#00A8E1]');
                    }
                });

                window.dispatchEvent(new CustomEvent('coway:lang-change', { detail: { lang: nextLang, dict: dict } }));
            };

            document.querySelectorAll('.lang-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    window.applyCowayLanguage(this.getAttribute('data-lang-btn'));
                });
            });

            document.addEventListener('DOMContentLoaded', function () {
                window.applyCowayLanguage(window.cowayCurrentLang);
            });
        })();
    </script>

    @stack('scripts')

    @if (trim($customBodyScript) !== '')
        {!! $customBodyScript !!}
    @endif
</body>
</html>
