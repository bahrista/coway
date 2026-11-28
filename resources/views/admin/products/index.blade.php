@extends('layouts.admin')

@section('title', 'Product')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Katalog Produk (Upload Gambar Saja)</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola gambar produk berdasarkan kategori dan urutan tampilan (<code>sort_order</code>).</p>
        </div>
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm transition-colors">
            + Upload Produk
        </a>
    </div>

    <!-- Category Filter Pills -->
    <div class="mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.products.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ $activeCategory === '' ? 'bg-[#00A8E1] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#00A8E1]' }}">
            Semua Kategori
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('admin.products.index', ['category' => $cat->value]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ $activeCategory === $cat->value ? 'bg-[#00A8E1] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#00A8E1]' }}">
                {{ $cat->label() }}
            </a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="bg-white rounded-2xl p-10 text-center border border-slate-200/80 text-sm text-slate-500">
            Belum ada produk pada kategori ini.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach ($products as $product)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                    <div class="aspect-[4/5] bg-slate-50 flex items-center justify-center p-2 border-b border-slate-100">
                        <img src="{{ $product->imageUrl() }}" alt="Product #{{ $product->id }}"
                             class="w-full h-full object-contain" />
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#E6F7FD] text-[#0068B5]">
                                {{ $product->category->label() }}
                            </span>
                            <span class="text-xs font-bold text-slate-500">Urutan: #{{ $product->sort_order }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="flex-1 text-center py-1.5 rounded-lg text-xs font-bold text-[#0068B5] bg-[#E6F7FD] hover:bg-[#00A8E1] hover:text-white transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="flex-1"
                                  onsubmit="return confirm('Hapus gambar produk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-1.5 rounded-lg text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    @endif
@endsection
