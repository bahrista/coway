@extends('layouts.public')

@section('title', $article->title.' — Coway Indonesia')
@section('meta_description', $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 160))

@section('content')
    <article class="w-full bg-white py-10 sm:py-14">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#00A8E1]">Beranda</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-[#00A8E1]">Artikel</a>
                <span>/</span>
                <span class="text-slate-600 truncate">{{ $article->title }}</span>
            </nav>

            <!-- Article Header -->
            <header>
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold text-[#0068B5]">
                    <span class="px-3 py-1 rounded-full bg-[#E6F7FD]">Artikel Coway</span>
                    <span class="text-slate-400">{{ ($article->published_at ?? $article->created_at)?->format('d F Y') }}</span>
                    @if ($article->author)
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500">{{ $article->author->name }}</span>
                    @endif
                </div>
                <h1 class="mt-4 text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $article->title }}
                </h1>
                @if ($article->excerpt)
                    <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">{{ $article->excerpt }}</p>
                @endif
            </header>

            <!-- Featured Thumbnail -->
            <div class="mt-8 rounded-3xl overflow-hidden border border-slate-200/80 bg-slate-50 shadow-sm">
                <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" class="w-full h-auto max-h-[460px] object-cover" />
            </div>

            <!-- Article Content -->
            <div class="mt-8 space-y-5 text-base sm:text-[17px] text-slate-700 leading-relaxed">
                @foreach (preg_split("/\r\n\r\n|\n\n|\r\r/", trim($article->content)) ?: [] as $paragraph)
                    <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                @endforeach
            </div>

            <!-- Consultation CTA Box -->
            <div class="mt-12 rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] p-6 sm:p-8 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 shadow-lg">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold">Ingin Konsultasi Produk Coway untuk Rumah Anda?</h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#E0F5FF]">Hubungi Health Planner resmi kami untuk info promo cicilan &amp; pemasangan gratis.</p>
                </div>
                <a href="https://wa.me/{{ $siteSettings->whatsappNumber() }}?text={{ urlencode('Halo Health Planner Coway, saya baru membaca artikel "'.$article->title.'" dan ingin berkonsultasi mengenai produk Coway.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-full text-xs sm:text-sm font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] shadow-md transition-colors">
                    Chat via WhatsApp
                </a>
            </div>
        </div>
    </article>

    @if ($relatedArticles->isNotEmpty())
        <section class="w-full bg-slate-50/70 border-t border-slate-100 py-14">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Artikel Lainnya</h2>
                    <a href="{{ route('articles.index') }}" class="text-xs sm:text-sm font-bold text-[#0068B5] hover:text-[#00A8E1]">Lihat Semua →</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedArticles as $related)
                        <article class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-sm hover:border-[#00A8E1]/50 transition-colors flex flex-col">
                            <a href="{{ route('articles.show', $related->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $related->thumbnailUrl() }}" alt="{{ $related->title }}" loading="lazy" class="w-full h-full object-cover" />
                            </a>
                            <div class="p-5 flex-1 flex flex-col">
                                <span class="text-xs font-semibold text-slate-400">{{ ($related->published_at ?? $related->created_at)?->format('d M Y') }}</span>
                                <h3 class="mt-2 text-base font-bold text-slate-900 leading-snug hover:text-[#00A8E1]">
                                    <a href="{{ route('articles.show', $related->slug) }}">{{ $related->title }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
