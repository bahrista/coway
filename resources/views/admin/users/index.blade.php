@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Manajemen User</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola akun <strong>Administrator</strong> (akses penuh) dan <strong>Health Planner</strong> (konten &amp; profil sendiri).</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm transition-colors">
            + Tambah User
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Nama &amp; Email</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">ID Health Planner</th>
                        <th class="px-6 py-3.5">No. WhatsApp</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $user->isAdministrator() ? 'bg-[#004785] text-white' : 'bg-[#E6F7FD] text-[#0068B5]' }}">
                                    {{ $user->role->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-600">{{ $user->health_planner_id ?: '-' }}</td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-600">{{ $user->whatsapp_number ?: '-' }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-[#0068B5] bg-[#E6F7FD] hover:bg-[#00A8E1] hover:text-white transition-colors">
                                    Edit
                                </a>
                                @if (auth()->id() !== $user->id)
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                          onsubmit="return confirm('Hapus user {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
