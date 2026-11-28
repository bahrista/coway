@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-6">
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-[#0068B5] hover:underline">← Kembali ke Daftar Artikel</a>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Edit Artikel</h2>
        </div>

        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Artikel</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Slug URL</label>
                <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan (Excerpt)</label>
                <textarea name="excerpt" rows="2"
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Thumbnail Saat Ini</label>
                <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}"
                     class="w-56 h-32 object-cover rounded-xl border border-slate-200 mb-3 bg-slate-50" />
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#E6F7FD] file:text-[#0068B5] hover:file:bg-[#00A8E1] hover:file:text-white" />
                <p class="mt-1 text-[11px] text-slate-400">Unggah gambar baru jika ingin mengganti thumbnail.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Konten Artikel</label>
                <textarea name="content" rows="12" required
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm leading-relaxed focus:border-[#00A8E1] focus:outline-none">{{ old('content', $article->content) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))
                           class="w-4 h-4 rounded border-slate-300 text-[#00A8E1] focus:ring-[#00A8E1]" />
                    <span class="text-sm font-bold text-slate-700">Published</span>
                </label>

                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                    Perbarui Artikel
                </button>
            </div>
        </form>
    </div>
@endsection
