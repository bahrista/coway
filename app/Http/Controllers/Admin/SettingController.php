<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class SettingController extends Controller
{
    public function __construct(public SiteSettings $settings) {}

    public function general(): View
    {
        return view('admin.settings.general', [
            'values' => $this->settings->all(),
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'health_planner_name' => ['required', 'string', 'max:150'],
            'health_planner_id' => ['required', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'consultation_hours_id' => ['nullable', 'string', 'max:500'],
            'consultation_hours_en' => ['nullable', 'string', 'max:500'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_x' => ['nullable', 'url', 'max:255'],
        ]);

        $this->settings->setMany('general', [
            'site_name' => $validated['site_name'],
            'health_planner_name' => $validated['health_planner_name'],
            'health_planner_id' => $validated['health_planner_id'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'consultation_hours_id' => $validated['consultation_hours_id'] ?? '',
            'consultation_hours_en' => $validated['consultation_hours_en'] ?? '',
        ]);

        $this->settings->setMany('social', [
            'social_instagram' => $validated['social_instagram'] ?? '',
            'social_facebook' => $validated['social_facebook'] ?? '',
            'social_tiktok' => $validated['social_tiktok'] ?? '',
            'social_youtube' => $validated['social_youtube'] ?? '',
            'social_linkedin' => $validated['social_linkedin'] ?? '',
            'social_x' => $validated['social_x'] ?? '',
        ]);

        return redirect()
            ->route('admin.settings.general')
            ->with('success', 'Pengaturan General & Social Media berhasil disimpan.');
    }

    public function smtp(): View
    {
        $values = $this->settings->all();

        return view('admin.settings.smtp', [
            'values' => $values,
            'hasPassword' => trim((string) ($values['mail_password'] ?? '')) !== '',
        ]);
    }

    public function updateSmtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_mailer' => ['required', 'in:smtp,log'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:tls,ssl,none'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:150'],
        ]);

        $pairs = [
            'mail_mailer' => $validated['mail_mailer'],
            'mail_host' => $validated['mail_host'] ?? '',
            'mail_port' => (string) ($validated['mail_port'] ?? 587),
            'mail_username' => $validated['mail_username'] ?? '',
            'mail_encryption' => $validated['mail_encryption'] ?? 'tls',
            'mail_from_address' => $validated['mail_from_address'] ?? '',
            'mail_from_name' => $validated['mail_from_name'] ?? '',
        ];

        if ($request->filled('mail_password')) {
            $pairs['mail_password'] = $this->settings->encryptSecret((string) $validated['mail_password']);
        } elseif ($request->boolean('clear_password')) {
            $pairs['mail_password'] = '';
        }

        $this->settings->setMany('smtp', $pairs);
        $this->settings->applyMailConfiguration();

        return redirect()
            ->route('admin.settings.smtp')
            ->with('success', 'Pengaturan SMTP Email berhasil disimpan dan diterapkan.');
    }

    public function sendTestEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        $this->settings->applyMailConfiguration();

        try {
            Mail::raw(
                'Ini adalah email pengujian dari dashboard Admin Coway Indonesia untuk memastikan konfigurasi SMTP berjalan dengan baik.',
                function ($message) use ($validated): void {
                    $message->to($validated['test_email'])
                        ->subject('Test Konfigurasi SMTP — Coway Indonesia');
                },
            );

            return redirect()
                ->route('admin.settings.smtp')
                ->with('success', 'Email pengujian berhasil dikirim ke '.$validated['test_email'].'.');
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.settings.smtp')
                ->with('error', 'Gagal mengirim email pengujian: '.$e->getMessage());
        }
    }

    public function tracking(): View
    {
        return view('admin.settings.tracking', [
            'values' => $this->settings->all(),
        ]);
    }

    public function updateTracking(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ga4_measurement_id' => ['nullable', 'string', 'max:100'],
            'meta_pixel_id' => ['nullable', 'string', 'max:100'],
            'gtm_container_id' => ['nullable', 'string', 'max:100'],
            'custom_head_script' => ['nullable', 'string', 'max:20000'],
            'custom_body_script' => ['nullable', 'string', 'max:20000'],
        ]);

        $this->settings->setMany('tracking', [
            'ga4_measurement_id' => trim((string) ($validated['ga4_measurement_id'] ?? '')),
            'meta_pixel_id' => trim((string) ($validated['meta_pixel_id'] ?? '')),
            'gtm_container_id' => trim((string) ($validated['gtm_container_id'] ?? '')),
            'custom_head_script' => $validated['custom_head_script'] ?? '',
            'custom_body_script' => $validated['custom_body_script'] ?? '',
        ]);

        return redirect()
            ->route('admin.settings.tracking')
            ->with('success', 'Pengaturan Tracking & Scripts berhasil disimpan.');
    }
}
