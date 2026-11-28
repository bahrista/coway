@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <h2 class="text-lg font-extrabold text-slate-900">Profil &amp; Identitas Health Planner</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Perbarui data akun, ID Health Planner, dan nomor WhatsApp Anda.</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-3 p-3.5 rounded-xl bg-[#F3FAFE] border border-[#00A8E1]/20">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#00A8E1] text-white">{{ $user->role->label() }}</span>
                <span class="text-xs text-slate-600">Role akun dikelola oleh Administrator.</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">ID Health Planner</label>
                    <input type="text" name="health_planner_id" value="{{ old('health_planner_id', $user->health_planner_id) }}"
                           placeholder="HP-202601"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}"
                           placeholder="6281234567890"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Ubah Kata Sandi (Opsional)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password" placeholder="Biarkan kosong jika tidak diubah"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>
@endsection
