<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSettings
{
    public const CACHE_KEY = 'coway_site_settings_all';

    /**
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            // General
            'site_name' => 'Coway Indonesia',
            'health_planner_name' => 'Health Planner Resmi Coway',
            'health_planner_id' => 'HP-202601',
            'whatsapp_number' => '6281234567890',
            'consultation_hours_id' => 'Jam Layanan Konsultasi: Senin – Minggu, 08.00 – 21.00 WIB. Siap membantu rekomendasi unit & jadwal pemasangan.',
            'consultation_hours_en' => 'Consultation Hours: Monday – Sunday, 08:00 – 21:00 WIB. Ready to assist with unit recommendations & installation scheduling.',
            // Social Media
            'social_instagram' => 'https://instagram.com/coway_id',
            'social_facebook' => 'https://facebook.com/cowayindonesia',
            'social_tiktok' => '',
            'social_youtube' => 'https://youtube.com/@cowayindonesia',
            'social_linkedin' => '',
            'social_x' => '',
            // SMTP Email
            'mail_mailer' => 'log',
            'mail_host' => '',
            'mail_port' => '587',
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'noreply@coway.test',
            'mail_from_name' => 'Coway Indonesia',
            // Tracking & Scripts
            'ga4_measurement_id' => '',
            'meta_pixel_id' => '',
            'gtm_container_id' => '',
            'custom_head_script' => '',
            'custom_body_script' => '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $defaults = $this->defaults();

        try {
            if (! Schema::hasTable('settings')) {
                return $defaults;
            }

            /** @var array<string, string|null> $stored */
            $stored = Cache::remember(self::CACHE_KEY, 3600, function (): array {
                return Setting::query()->pluck('value', 'key')->all();
            });

            return array_merge($defaults, $stored);
        } catch (Throwable) {
            return $defaults;
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        if (array_key_exists($key, $all) && $all[$key] !== null) {
            return $all[$key];
        }

        return $default ?? ($this->defaults()[$key] ?? null);
    }

    /**
     * @param  array<string, mixed>  $pairs
     */
    public function setMany(string $group, array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $value === null ? null : (string) $value,
                ],
            );
        }

        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function encryptSecret(?string $plain): string
    {
        if ($plain === null || $plain === '') {
            return '';
        }

        return Crypt::encryptString($plain);
    }

    public function decryptSecret(?string $stored): string
    {
        if ($stored === null || $stored === '') {
            return '';
        }

        try {
            return Crypt::decryptString($stored);
        } catch (DecryptException) {
            return $stored;
        }
    }

    public function whatsappNumber(): string
    {
        $raw = (string) $this->get('whatsapp_number', '6281234567890');
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            return '6281234567890';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    /**
     * @return array<string, array{label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $platforms = [
            'instagram' => ['key' => 'social_instagram', 'label' => 'Instagram'],
            'facebook' => ['key' => 'social_facebook', 'label' => 'Facebook'],
            'tiktok' => ['key' => 'social_tiktok', 'label' => 'TikTok'],
            'youtube' => ['key' => 'social_youtube', 'label' => 'YouTube'],
            'linkedin' => ['key' => 'social_linkedin', 'label' => 'LinkedIn'],
            'x' => ['key' => 'social_x', 'label' => 'X (Twitter)'],
        ];

        $active = [];

        foreach ($platforms as $slug => $meta) {
            $url = trim((string) $this->get($meta['key'], ''));

            if ($url !== '') {
                $active[$slug] = [
                    'label' => $meta['label'],
                    'url' => $url,
                ];
            }
        }

        return $active;
    }

    public function applyMailConfiguration(): void
    {
        $settings = $this->all();
        $mailer = trim((string) ($settings['mail_mailer'] ?? ''));
        $host = trim((string) ($settings['mail_host'] ?? ''));
        $port = (int) ($settings['mail_port'] ?? 587);
        $username = trim((string) ($settings['mail_username'] ?? ''));
        $password = $this->decryptSecret((string) ($settings['mail_password'] ?? ''));
        $encryption = strtolower(trim((string) ($settings['mail_encryption'] ?? 'tls')));
        $fromAddress = trim((string) ($settings['mail_from_address'] ?? ''));
        $fromName = trim((string) ($settings['mail_from_name'] ?? ''));

        if ($fromAddress !== '') {
            Config::set('mail.from.address', $fromAddress);
        }

        if ($fromName !== '') {
            Config::set('mail.from.name', $fromName);
        }

        if ($mailer === 'smtp' && $host !== '') {
            $scheme = match ($encryption) {
                'ssl', 'smtps' => 'smtps',
                'tls', 'starttls' => 'smtp',
                default => null,
            };

            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.host', $host);
            Config::set('mail.mailers.smtp.port', $port > 0 ? $port : 587);
            Config::set('mail.mailers.smtp.username', $username !== '' ? $username : null);
            Config::set('mail.mailers.smtp.password', $password !== '' ? $password : null);
            Config::set('mail.mailers.smtp.scheme', $scheme);
        }
    }
}
