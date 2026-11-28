@extends('layouts.admin')

@section('title', 'Promo (Section 3)')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Promo Section 3 (Upload Gambar Saja)</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola gambar untuk Banner Slider Utama dan Galeri Promo di Section 3 beserta urutan tampilan (<code>sort_order</code>).</p>
        </div>
        <a href="{{ route('admin.promos.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm transition-colors">
            + Upload Promo
        </a>
    </div>

    <!-- Placement Filter Pills -->
    <div class="mb-6 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.promos.index') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ $activePlacement === '' ? 'bg-[#00A8E1] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#00A8E1]' }}">
            Semua Posisi
        </a>
        @foreach ($placements as $item)
            <a href="{{ route('admin.promos.index', ['placement' => $item->value]) }}"
               class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ $activePlacement === $item->value ? 'bg-[#00A8E1] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#00A8E1]' }}">
                {{ $item->label() }}
            </a>
        @endforeach
    </div>

    @if ($promos->isEmpty())
        <div class="bg-white rounded-2xl p-10 text-center border border-slate-200/80 text-sm text-slate-500">
            Belum ada gambar promo.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($promos as $promo)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                    <div class="h-48 bg-slate-50 flex items-center justify-center p-2 border-b border-slate-100">
                        <img src="{{ $promo->imageUrl() }}" alt="Promo #{{ $promo->id }}"
                             class="max-w-full max-h-full object-contain rounded-lg" />
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $promo->placement->value === 'banner' ? 'bg-indigo-50 text-indigo-700' : 'bg-[#E6F7FD] text-[#0068B5]' }}">
                                {{ $promo->placement->label() }}
                            </span>
                            <span class="text-xs font-bold text-slate-500">Urutan: #{{ $promo->sort_order }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.promos.edit', $promo) }}"
                               class="flex-1 text-center py-1.5 rounded-lg text-xs font-bold text-[#0068B5] bg-[#E6F7FD] hover:bg-[#00A8E1] hover:text-white transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" class="flex-1"
                                  onsubmit="return confirm('Hapus gambar promo ini?');">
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

        @if ($promos->hasPages())
            <div class="mt-6">{{ $promos->links() }}</div>
        @endif
    @endif
@endsection
