@extends('layouts.public')

@section('title', 'Artikel & Edukasi Hidup Sehat — Coway Indonesia')
@section('meta_description', 'Kumpulan artikel seputar kualitas air minum, udara bersih dalam ruangan, dan gaya hidup sehat bersama Coway Indonesia.')

@section('content')
    <!-- Hero Banner -->
    <section class="w-full bg-white pt-6 sm:pt-8 pb-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] py-12 sm:py-16 px-6 sm:px-12 text-center shadow-[0_22px_50px_-16px_rgba(0,104,181,0.38)]">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-white/15 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -right-20 w-80 h-80 rounded-full bg-[#38BDF8]/20 blur-3xl"></div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <span data-i18n="art_eyebrow" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-wide text-white bg-white/15 border border-white/25">
                        Edukasi &amp; Inspirasi
                    </span>
                    <h1 data-i18n="art_headline" class="mt-4 text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        Artikel Hidup Sehat Coway
                    </h1>
                    <p data-i18n="art_desc" class="mt-3 text-sm sm:text-base text-[#E0F5FF]">
                        Temukan tips air murni, udara bersih, dan panduan perawatan rumah sehat untuk keluarga Indonesia.
                    </p>

                    <form method="GET" action="{{ route('articles.index') }}" class="mt-6 max-w-md mx-auto flex gap-2">
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari artikel..." data-i18n-placeholder="art_search_ph"
                               class="flex-1 rounded-full bg-white/95 px-5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-white" />
                        <button type="submit" data-i18n="art_search_btn"
                                class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-[#004785] bg-white hover:bg-[#E6F7FD] transition-colors">
                            Cari
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Grid -->
    <section class="w-full bg-white py-10 sm:py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($articles->isEmpty())
                <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-12 text-center">
                    <p class="text-base font-bold text-slate-700">Belum ada artikel yang ditemukan.</p>
                    @if ($search !== '')
                        <a href="{{ route('articles.index') }}" class="mt-4 inline-block text-sm font-bold text-[#00A8E1] hover:underline">Reset pencarian</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                    @foreach ($articles as $article)
                        <article class="group flex flex-col overflow-hidden rounded-3xl bg-white border border-slate-200/80 shadow-[0_6px_24px_-12px_rgba(15,23,42,0.08)] hover:-translate-y-1 hover:border-[#00A8E1]/50 hover:shadow-[0_20px_40px_-16px_rgba(0,104,181,0.18)] transition-all duration-300">
                            <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                                <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                                    <span>{{ ($article->published_at ?? $article->created_at)?->format('d M Y') }}</span>
                                    @if ($article->author)
                                        <span>&bull;</span>
                                        <span>{{ $article->author->name }}</span>
                                    @endif
                                </div>
                                <h2 class="mt-2.5 text-lg font-extrabold text-slate-900 leading-snug group-hover:text-[#00A8E1] transition-colors">
                                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                                </h2>
                                <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                    {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 150) }}
                                </p>
                                <div class="mt-5 pt-4 border-t border-slate-100">
                                    <a href="{{ route('articles.show', $article->slug) }}" data-i18n="art_read_more"
                                       class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#0068B5] hover:text-[#00A8E1]">
                                        Baca Selengkapnya →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="mt-10">{{ $articles->links() }}</div>
                @endif
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    window.COWAY_PAGE_I18N = {
        id: {
            page_title: 'Artikel & Edukasi Hidup Sehat — Coway Indonesia',
            art_eyebrow: 'Edukasi & Inspirasi',
            art_headline: 'Artikel Hidup Sehat Coway',
            art_desc: 'Temukan tips air murni, udara bersih, dan panduan perawatan rumah sehat untuk keluarga Indonesia.',
            art_search_ph: 'Cari artikel...',
            art_search_btn: 'Cari',
            art_read_more: 'Baca Selengkapnya →',
        },
        en: {
            page_title: 'Healthy Living Articles — Coway Indonesia',
            art_eyebrow: 'Education & Insights',
            art_headline: 'Coway Healthy Living Articles',
            art_desc: 'Discover pure water tips, clean indoor air guides, and healthy home inspiration for your family.',
            art_search_ph: 'Search articles...',
            art_search_btn: 'Search',
            art_read_more: 'Read More →',
        },
    };
</script>
@endpush
