@extends('layouts.admin')

@section('title', 'Setting — SMTP Email')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Pengaturan SMTP Email</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Konfigurasi SMTP disimpan di database (password terenkripsi) dan diterapkan secara dinamis oleh aplikasi Laravel.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.smtp.update') }}" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Mail Driver</label>
                    <select name="mail_mailer" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">
                        <option value="smtp" @selected(old('mail_mailer', $values['mail_mailer']) === 'smtp')>SMTP</option>
                        <option value="log" @selected(old('mail_mailer', $values['mail_mailer']) === 'log')>Log (Development)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Encryption</label>
                    <select name="mail_encryption" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">
                        <option value="tls" @selected(old('mail_encryption', $values['mail_encryption']) === 'tls')>TLS (STARTTLS)</option>
                        <option value="ssl" @selected(old('mail_encryption', $values['mail_encryption']) === 'ssl')>SSL / SMTPS</option>
                        <option value="none" @selected(old('mail_encryption', $values['mail_encryption']) === 'none')>None</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Mail Host</label>
                    <input type="text" name="mail_host" value="{{ old('mail_host', $values['mail_host']) }}" placeholder="smtp.gmail.com"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Mail Port</label>
                    <input type="number" name="mail_port" value="{{ old('mail_port', $values['mail_port']) }}" placeholder="587"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">SMTP Username</label>
                    <input type="text" name="mail_username" value="{{ old('mail_username', $values['mail_username']) }}" placeholder="user@domain.com"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        SMTP Password
                        @if ($hasPassword)
                            <span class="font-normal text-emerald-600">(Tersimpan)</span>
                        @endif
                    </label>
                    <input type="password" name="mail_password" placeholder="{{ $hasPassword ? 'Biarkan kosong untuk mempertahankan password' : 'Masukkan password SMTP' }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    @if ($hasPassword)
                        <label class="inline-flex items-center gap-1.5 mt-1.5 text-[11px] text-slate-500 cursor-pointer">
                            <input type="checkbox" name="clear_password" value="1" class="rounded border-slate-300 text-rose-600" />
                            <span>Hapus password tersimpan</span>
                        </label>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">From Address</label>
                    <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $values['mail_from_address']) }}" placeholder="noreply@coway.test"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">From Name</label>
                    <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $values['mail_from_name']) }}" placeholder="Coway Indonesia"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5]">
                    Simpan Pengaturan SMTP
                </button>
            </div>
        </form>

        <!-- Test Email Box -->
        <form method="POST" action="{{ route('admin.settings.smtp.test') }}" class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            @csrf
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-1">Uji Pengiriman Email</h3>
            <p class="text-xs text-slate-500 mb-4">Kirim email percobaan menggunakan konfigurasi SMTP yang tersimpan saat ini.</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="email" name="test_email" required placeholder="tujuan@email.com"
                       class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-[#0068B5] bg-[#E6F7FD] hover:bg-[#00A8E1] hover:text-white transition-colors">
                    Kirim Test Email
                </button>
            </div>
        </form>
    </div>
@endsection
