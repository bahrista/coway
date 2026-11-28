@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-extrabold text-slate-900">Manajemen Konten Halaman</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Edit teks halaman Home dan Mitra secara bilingual (Bahasa Indonesia &amp; English).</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Halaman</th>
                        <th class="px-6 py-3.5">Judul (ID)</th>
                        <th class="px-6 py-3.5">URL Publik</th>
                        <th class="px-6 py-3.5">Terakhir Diperbarui</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pages as $page)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-bold text-slate-900 capitalize">{{ $page->slug }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $page->title_id }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ $page->slug === 'home' ? route('home') : route('mitra') }}" target="_blank" class="text-xs font-semibold text-[#0068B5] hover:underline">
                                    {{ $page->slug === 'home' ? '/' : '/mitra' }} ↗
                                </a>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $page->updated_at?->format('d M Y, H:i') }}
                                @if ($page->editor)
                                    <span class="block text-slate-400">oleh {{ $page->editor->name }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.pages.edit', $page) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] transition-colors">
                                    Edit Konten
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
