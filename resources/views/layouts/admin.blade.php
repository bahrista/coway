<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard') — Coway Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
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
                        },
                        wp: {
                            dark: '#1D2327',
                            darker: '#14191C',
                            hover: '#2C3338',
                        },
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-[#F0F2F5] text-slate-800 font-sans antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdministrator();
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="admin-backdrop" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden"></div>

        <!-- WordPress-Style Left Vertical Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#1D2327] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between bg-[#14191C] border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 46" class="h-6 w-auto" aria-label="Coway">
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
                    <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-[#00A8E1]/20 text-[#7DD3FC]">Admin</span>
                </a>
                <button id="close-sidebar-btn" type="button" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Vertical Navigation Menu -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-6 text-[13.5px]">
                <!-- Dashboard -->
                <div>
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#00A8E1] text-white shadow-sm' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </div>

                <!-- A. CONTENT -->
                <div>
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">Content</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('admin.pages.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.pages.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Pages</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.articles.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.articles.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                                <span>Article</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span>Product</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.promos.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.promos.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Promo (Section 3)</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- B. USER -->
                <div>
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">User</p>
                    <ul class="space-y-1">
                        @if ($isAdmin)
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span>Manajemen User</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('admin.profile.edit') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- C. SETTING (Administrator Only) -->
                @if ($isAdmin)
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">Setting</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.settings.general') }}"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.settings.general*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>General &amp; Social Media</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.smtp') }}"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.settings.smtp*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>SMTP Email</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.tracking') }}"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.settings.tracking*') ? 'bg-[#00A8E1] text-white' : 'text-slate-300 hover:bg-[#2C3338] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                    </svg>
                                    <span>Tracking &amp; Scripts</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10 bg-[#14191C]">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold text-slate-200 bg-white/5 hover:bg-[#00A8E1] hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Lihat Website Publik</span>
                </a>
            </div>
        </aside>

        <!-- Right Content Column -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Top Admin Bar -->
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="open-sidebar-btn" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-xs font-bold text-slate-800">{{ $user?->name }}</span>
                        <span class="text-[11px] font-semibold text-[#0068B5]">{{ $user?->role?->label() }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-sm font-semibold text-emerald-800 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm font-semibold text-rose-800 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-800">
                        <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function openSidebar() {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            }
            function closeSidebar() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
    @stack('scripts')
</body>
</html>
