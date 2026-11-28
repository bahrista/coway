@extends('layouts.admin')

@section('title', 'Article')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Artikel &amp; Blog</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola artikel edukasi yang tampil di halaman publik <code>/artikel</code>.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm transition-colors">
            + Tambah Artikel
        </a>
    </div>

    <!-- Search & Status Filter -->
    <form method="GET" action="{{ route('admin.articles.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau slug..."
               class="w-full sm:w-64 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-[#00A8E1] focus:outline-none" />
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-[#00A8E1] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Published</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:border-[#00A8E1]">
            Filter
        </button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Artikel</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Penulis</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}"
                                         class="w-16 h-11 rounded-lg object-cover border border-slate-200 shrink-0 bg-slate-50" />
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate max-w-xs sm:max-w-md">{{ $article->title }}</p>
                                        <p class="text-xs text-slate-400 truncate max-w-xs">/artikel/{{ $article->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $article->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $article->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $article->author?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-xs text-slate-500">{{ ($article->published_at ?? $article->created_at)?->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @if ($article->is_published)
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
                                       class="text-xs font-semibold text-slate-500 hover:text-[#00A8E1]">Lihat ↗</a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-[#0068B5] bg-[#E6F7FD] hover:bg-[#00A8E1] hover:text-white transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline"
                                      onsubmit="return confirm('Hapus artikel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $articles->links() }}</div>
        @endif
    </div>
@endsection
