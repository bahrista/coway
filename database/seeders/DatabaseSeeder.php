<?php

namespace Database\Seeders;

use App\Enums\ProductCategory;
use App\Enums\PromoPlacement;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Setting;
use App\Models\User;
use App\Services\PageContentDefaults;
use App\Services\SiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@coway.test'],
            [
                'name' => 'Administrator Coway',
                'password' => Hash::make('password'),
                'role' => UserRole::Administrator,
                'health_planner_id' => 'HP-ADMIN01',
                'whatsapp_number' => '6281234567890',
                'email_verified_at' => now(),
            ],
        );

        $planner = User::query()->updateOrCreate(
            ['email' => 'planner@coway.test'],
            [
                'name' => 'Rina Health Planner',
                'password' => Hash::make('password'),
                'role' => UserRole::HealthPlanner,
                'health_planner_id' => 'HP-202601',
                'whatsapp_number' => '6281298765432',
                'email_verified_at' => now(),
            ],
        );

        // Seed Pages (Home & Mitra)
        $homeDefaults = PageContentDefaults::home();
        Page::query()->updateOrCreate(
            ['slug' => 'home'],
            [
                'title_id' => $homeDefaults['title_id'],
                'title_en' => $homeDefaults['title_en'],
                'meta_description_id' => $homeDefaults['meta_description_id'],
                'meta_description_en' => $homeDefaults['meta_description_en'],
                'sections' => $homeDefaults['sections'],
                'updated_by' => $admin->id,
            ],
        );

        $mitraDefaults = PageContentDefaults::mitra();
        Page::query()->updateOrCreate(
            ['slug' => 'mitra'],
            [
                'title_id' => $mitraDefaults['title_id'],
                'title_en' => $mitraDefaults['title_en'],
                'meta_description_id' => $mitraDefaults['meta_description_id'],
                'meta_description_en' => $mitraDefaults['meta_description_en'],
                'sections' => $mitraDefaults['sections'],
                'updated_by' => $admin->id,
            ],
        );

        // Seed Promos (Section 3: Banner Slider & Promo Gallery)
        $promos = [
            ['image' => 'https://coway.id/storage/banners/01KZWYWPAPF4M882YPEQZWCVWF.png', 'placement' => PromoPlacement::Banner, 'sort_order' => 1],
            ['image' => 'https://coway.id/storage/banners/01KZWZ1G7WZ2R74SSFFSW57DFX.png', 'placement' => PromoPlacement::Banner, 'sort_order' => 2],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/01M7MBXDWJHJK125GGVMDY1YYR.jpg', 'placement' => PromoPlacement::Gallery, 'sort_order' => 1],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1964.png', 'placement' => PromoPlacement::Gallery, 'sort_order' => 2],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1880.jpg', 'placement' => PromoPlacement::Gallery, 'sort_order' => 3],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1559.png', 'placement' => PromoPlacement::Gallery, 'sort_order' => 4],
        ];

        foreach ($promos as $promo) {
            Promo::query()->updateOrCreate(
                ['image' => $promo['image']],
                [
                    'placement' => $promo['placement'],
                    'sort_order' => $promo['sort_order'],
                ],
            );
        }

        // Seed Products (Water Purifier, Air Purifier, Others)
        $products = [
            ['image' => 'https://ecatalog.coway.id/storage/catalog/450.png', 'category' => ProductCategory::WaterPurifier, 'sort_order' => 1],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/138.png', 'category' => ProductCategory::WaterPurifier, 'sort_order' => 2],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/136.png', 'category' => ProductCategory::WaterPurifier, 'sort_order' => 3],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1797.png', 'category' => ProductCategory::AirPurifier, 'sort_order' => 1],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/132.png', 'category' => ProductCategory::AirPurifier, 'sort_order' => 2],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1615.png', 'category' => ProductCategory::AirPurifier, 'sort_order' => 3],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1415.png', 'category' => ProductCategory::Others, 'sort_order' => 1],
            ['image' => 'https://ecatalog.coway.id/storage/catalog/1998.png', 'category' => ProductCategory::Others, 'sort_order' => 2],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['image' => $product['image']],
                [
                    'category' => $product['category'],
                    'sort_order' => $product['sort_order'],
                ],
            );
        }

        // Seed Sample Articles
        $articles = [
            [
                'slug' => 'mengapa-air-jernih-belum-tentu-murni-untuk-keluarga',
                'title' => 'Mengapa Air Jernih Belum Tentu Murni untuk Keluarga Anda?',
                'excerpt' => 'Pelajari bagaimana sistem filtrasi Reverse Osmosis (RO) dan Nanotrap Coway menyaring residu mikro, klorin, dan kontaminan tak kasat mata setiap hari.',
                'thumbnail' => 'https://coway.id/storage/banners/01KZWYWPAPF4M882YPEQZWCVWF.png',
                'content' => "Banyak keluarga mengira air yang terlihat bening dan tidak berbau sudah otomatis aman untuk dikonsumsi jangka panjang. Faktanya, berbagai zat terlarut berukuran mikro seperti sisa klorin, logam berat, sedimen pipa, hingga mikroplastik tidak selalu terlihat oleh mata telanjang.\n\nCoway hadir sebagai pionir 1st Halal Water Purifier dari Korea dengan sistem filtrasi berlapis Reverse Osmosis (RO) dan Nanotrap. Setiap tetes air disaring secara presisi agar menghasilkan air murni siap minum yang segar dan aman untuk seluruh anggota keluarga, termasuk anak-anak dan pembuatan susu bayi.\n\nSelain lebih sehat, Anda juga tak perlu lagi repot mengangkat galon berat atau menunggu air mendidih di kompor. Cukup satu sentuhan untuk mendapatkan air panas, dingin, maupun suhu ruang secara instan.",
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'author_id' => $admin->id,
            ],
            [
                'slug' => 'bahaya-pm25-di-ruang-ber-ac-dan-solusi-hepa-filter',
                'title' => 'Bahaya Debu Halus PM2.5 di Ruang Ber-AC dan Solusi HEPA Filter',
                'excerpt' => 'Ruangan tertutup ber-AC kerap memerangkap debu halus, alergen, dan bau tak sedap. Simak cara menjaga kualitas udara rumah tetap segar 24 jam.',
                'thumbnail' => 'https://ecatalog.coway.id/storage/catalog/1797.png',
                'content' => "Menghabiskan sebagian besar waktu di dalam ruangan ber-AC membuat sirkulasi udara alami menjadi terbatas. Akibatnya, partikel debu halus berukuran PM2.5, tungau, bulu hewan peliharaan, hingga aroma masakan mudah terperangkap dan terhirup setiap hari.\n\nCoway Air Purifier dilengkapi sistem multi-filtrasi HEPA berstandar tinggi yang mampu menangkap partikel sangat halus sekaligus menetralkan bau tidak sedap. Sensor kualitas udara real-time dengan 4 indikator warna memudahkan Anda memantau kondisi udara ruangan kapan saja.\n\nDengan mode tidur senyap (Silent Sleep Mode), kualitas udara kamar tetap bersih tanpa mengganggu istirahat keluarga di malam hari.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'author_id' => $planner->id,
            ],
            [
                'slug' => 'mengenal-cody-heart-service-perawatan-rutin-tiap-2-bulan',
                'title' => 'Mengenal CODY Heart Service: Perawatan Rutin Mesin Setiap 2 Bulan',
                'excerpt' => 'Bukan sekadar membeli alat, Coway memastikan mesin Water & Air Purifier Anda selalu higienis lewat kunjungan terjadwal CODY setiap 2 bulan.',
                'thumbnail' => 'https://coway.id/storage/banners/01KZWZ1G7WZ2R74SSFFSW57DFX.png',
                'content' => "Kualitas alat pemurni air dan udara sangat bergantung pada kebersihan tangki serta ketepatan jadwal penggantian filter. Sayangnya, banyak pemilik perangkat elektronik rumah tangga lupa mengganti filter tepat waktu.\n\nMelalui layanan eksklusif CODY (Coway Lady) Heart Service, tim profesional Coway akan datang secara berkala setiap 2 bulan untuk melakukan sanitasi menyeluruh, pembersihan saluran internal, pengecekan performa, serta penggantian filter asli sesuai jadwal.\n\nSemua perawatan rutin tersebut sudah termasuk dalam paket layanan Coway sehingga Anda dapat menikmati air murni dan udara bersih tanpa rasa khawatir.",
                'is_published' => true,
                'published_at' => now()->subDay(),
                'author_id' => $admin->id,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }

        // Seed Default Settings
        $siteSettings = app(SiteSettings::class);
        $defaults = $siteSettings->defaults();
        $groups = [
            'site_name' => 'general',
            'health_planner_name' => 'general',
            'health_planner_id' => 'general',
            'whatsapp_number' => 'general',
            'consultation_hours_id' => 'general',
            'consultation_hours_en' => 'general',
            'social_instagram' => 'social',
            'social_facebook' => 'social',
            'social_tiktok' => 'social',
            'social_youtube' => 'social',
            'social_linkedin' => 'social',
            'social_x' => 'social',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp',
            'mail_port' => 'smtp',
            'mail_username' => 'smtp',
            'mail_password' => 'smtp',
            'mail_encryption' => 'smtp',
            'mail_from_address' => 'smtp',
            'mail_from_name' => 'smtp',
            'ga4_measurement_id' => 'tracking',
            'meta_pixel_id' => 'tracking',
            'gtm_container_id' => 'tracking',
            'custom_head_script' => 'tracking',
            'custom_body_script' => 'tracking',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $groups[$key] ?? 'general',
                    'value' => $value,
                ],
            );
        }

        $siteSettings->clearCache();
    }
}
