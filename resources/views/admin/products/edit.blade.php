@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <div class="max-w-xl">
        <div class="mb-6">
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#0068B5] hover:underline">← Kembali ke Katalog Produk</a>
            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Edit Gambar Produk</h2>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Gambar Saat Ini</label>
                <div class="w-48 h-56 rounded-xl border border-slate-200 bg-slate-50 p-2 flex items-center justify-center mb-3">
                    <img src="{{ $product->imageUrl() }}" alt="Product" class="max-w-full max-h-full object-contain" />
                </div>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#E6F7FD] file:text-[#0068B5] hover:file:bg-[#00A8E1] hover:file:text-white" />
                <p class="mt-1 text-[11px] text-slate-400">Kosongkan jika tidak ingin mengganti gambar.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk</label>
                <select name="category" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $product->category->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Urutan Tampilan (<code>sort_order</code>)</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $product->sort_order) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
