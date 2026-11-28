@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">Selamat datang, {{ auth()->user()->name }}!</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola konten halaman, artikel, katalog produk, promo Section 3, dan konfigurasi website Coway Indonesia dari satu tempat.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Katalog Produk</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['products_total'] }}</p>
            <p class="mt-2 text-xs text-slate-500">
                Water: {{ $stats['products_water'] }} &bull; Air: {{ $stats['products_air'] }} &bull; Others: {{ $stats['products_others'] }}
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Promo Section 3</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['promos_total'] }}</p>
            <p class="mt-2 text-xs text-slate-500">Banner slider &amp; galeri promo aktif</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Artikel / Blog</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['articles_published'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $stats['articles_total'] }}</span></p>
            <p class="mt-2 text-xs text-slate-500">Artikel berstatus Publish</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Halaman &amp; User</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pages'] }} <span class="text-sm font-semibold text-slate-400">Pages</span></p>
            <p class="mt-2 text-xs text-slate-500">{{ $stats['users_total'] }} akun terdaftar</p>
        </div>
    </div>

    <!-- Quick Actions & Recent Articles -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('admin.pages.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-[#00A8E1] hover:bg-[#F3FAFE] transition-colors">
                    <p class="text-sm font-bold text-slate-900">Edit Pages</p>
                    <p class="text-xs text-slate-500 mt-0.5">Home &amp; Mitra</p>
                </a>
                <a href="{{ route('admin.articles.create') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-[#00A8E1] hover:bg-[#F3FAFE] transition-colors">
                    <p class="text-sm font-bold text-slate-900">+ Tulis Artikel</p>
                    <p class="text-xs text-slate-500 mt-0.5">Konten blog baru</p>
                </a>
                <a href="{{ route('admin.products.create') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-[#00A8E1] hover:bg-[#F3FAFE] transition-colors">
                    <p class="text-sm font-bold text-slate-900">+ Upload Produk</p>
                    <p class="text-xs text-slate-500 mt-0.5">Gambar &amp; urutan</p>
                </a>
                <a href="{{ route('admin.promos.create') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-[#00A8E1] hover:bg-[#F3FAFE] transition-colors">
                    <p class="text-sm font-bold text-slate-900">+ Upload Promo</p>
                    <p class="text-xs text-slate-500 mt-0.5">Banner / Galeri</p>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Artikel Terbaru</h3>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-[#0068B5] hover:underline">Lihat Semua →</a>
            </div>
            @if ($recentArticles->isEmpty())
                <p class="text-sm text-slate-500">Belum ada artikel.</p>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentArticles as $article)
                        <li class="py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-sm font-bold text-slate-900 hover:text-[#00A8E1] truncate block">
                                    {{ $article->title }}
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $article->author?->name ?? 'Admin' }} &bull; {{ $article->created_at->format('d M Y') }}
                                </p>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $article->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $article->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
