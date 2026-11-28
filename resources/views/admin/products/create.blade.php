@extends('layouts.admin')

@section('title', 'Upload Produk')

@section('content')
    <div class="max-w-xl">
        <div class="mb-6">
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#0068B5] hover:underline">← Kembali ke Katalog Produk</a>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Tambah Gambar Produk</h2>
        </div>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Gambar Produk</label>
                <input type="file" name="image" required accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#E6F7FD] file:text-[#0068B5] hover:file:bg-[#00A8E1] hover:file:text-white" />
                <p class="mt-1.5 text-[11px] text-slate-400">Khusus upload gambar katalog produk (JPG, PNG, WebP — maks. 5 MB).</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk</label>
                <select name="category" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Tampilan (<code>sort_order</code>)</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $nextOrder) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                <p class="mt-1 text-[11px] text-slate-400">Angka lebih kecil akan tampil lebih dahulu.</p>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                    Upload Produk
                </button>
            </div>
        </form>
    </div>
@endsection
