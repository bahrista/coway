@extends('layouts.admin')

@section('title', 'Setting — General & Social Media')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">General &amp; Social Media</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Atur identitas Health Planner, nomor WhatsApp tujuan CTA, serta tautan Social Media di Footer (hanya ikon dengan link terisi yang akan tampil).</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.general.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- General Identity -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">Identitas Dasar &amp; WhatsApp CTA</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Website</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $values['site_name']) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp Tujuan CTA</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $values['whatsapp_number']) }}" required
                               placeholder="6281234567890"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                        <p class="mt-1 text-[11px] text-slate-400">Gunakan format internasional (contoh: 6281234567890) atau 08xxx.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama / Label Health Planner</label>
                        <input type="text" name="health_planner_name" value="{{ old('health_planner_name', $values['health_planner_name']) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ID Health Planner</label>
                        <input type="text" name="health_planner_id" value="{{ old('health_planner_id', $values['health_planner_id']) }}" required
                               placeholder="HP-202601"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Layanan Konsultasi (ID)</label>
                        <textarea name="consultation_hours_id" rows="2"
                                  class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">{{ old('consultation_hours_id', $values['consultation_hours_id']) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Consultation Hours (EN)</label>
                        <textarea name="consultation_hours_en" rows="2"
                                  class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none">{{ old('consultation_hours_en', $values['consultation_hours_en']) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Tautan Social Media (Footer)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kosongkan kolom jika tidak ingin menampilkan ikon media sosial tersebut di footer.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Instagram URL</label>
                        <input type="url" name="social_instagram" value="{{ old('social_instagram', $values['social_instagram']) }}"
                               placeholder="https://instagram.com/username"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Facebook URL</label>
                        <input type="url" name="social_facebook" value="{{ old('social_facebook', $values['social_facebook']) }}"
                               placeholder="https://facebook.com/pagename"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">TikTok URL</label>
                        <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $values['social_tiktok']) }}"
                               placeholder="https://tiktok.com/@username"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">YouTube URL</label>
                        <input type="url" name="social_youtube" value="{{ old('social_youtube', $values['social_youtube']) }}"
                               placeholder="https://youtube.com/@channel"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">LinkedIn URL</label>
                        <input type="url" name="social_linkedin" value="{{ old('social_linkedin', $values['social_linkedin']) }}"
                               placeholder="https://linkedin.com/in/username"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">X / Twitter URL</label>
                        <input type="url" name="social_x" value="{{ old('social_x', $values['social_x']) }}"
                               placeholder="https://x.com/username"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#00A8E1] focus:outline-none" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-sm">
                    Simpan Pengaturan General &amp; Social Media
                </button>
            </div>
        </form>
    </div>
@endsection
