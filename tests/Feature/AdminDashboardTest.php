<?php

namespace Tests\Feature;

use App\Enums\ProductCategory;
use App\Enums\PromoPlacement;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use App\Services\SiteSettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_administrator_can_login_and_access_all_admin_modules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@coway.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.pages.index'))->assertOk();
        $this->get(route('admin.articles.index'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.promos.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.settings.general'))->assertOk();
        $this->get(route('admin.settings.smtp'))->assertOk();
        $this->get(route('admin.settings.tracking'))->assertOk();
    }

    public function test_health_planner_can_manage_content_and_own_profile_but_cannot_access_users_or_settings(): void
    {
        $this->seed(DatabaseSeeder::class);
        $planner = User::query()->where('email', 'planner@coway.test')->firstOrFail();

        $this->actingAs($planner)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($planner)->get(route('admin.pages.index'))->assertOk();
        $this->actingAs($planner)->get(route('admin.articles.index'))->assertOk();
        $this->actingAs($planner)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($planner)->get(route('admin.promos.index'))->assertOk();
        $this->actingAs($planner)->get(route('admin.profile.edit'))->assertOk();

        // Update own profile (Health Planner ID & WhatsApp)
        $this->actingAs($planner)->put(route('admin.profile.update'), [
            'name' => 'Rina Updated',
            'email' => 'planner@coway.test',
            'health_planner_id' => 'HP-999999',
            'whatsapp_number' => '6281111222333',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $planner->id,
            'name' => 'Rina Updated',
            'health_planner_id' => 'HP-999999',
            'whatsapp_number' => '6281111222333',
        ]);

        // Blocked from Administrator-only routes
        $this->actingAs($planner)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($planner)->get(route('admin.settings.general'))->assertForbidden();
        $this->actingAs($planner)->get(route('admin.settings.smtp'))->assertForbidden();
        $this->actingAs($planner)->get(route('admin.settings.tracking'))->assertForbidden();
    }

    public function test_admin_can_crud_product_promo_article_and_pages(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@coway.test')->firstOrFail();

        // Create Product (image only + category + sort_order)
        $productImage = UploadedFile::fake()->image('purifier.png', 600, 600);
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'image' => $productImage,
            'category' => ProductCategory::AirPurifier->value,
            'sort_order' => 10,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->latest('id')->firstOrFail();
        $this->assertSame(ProductCategory::AirPurifier, $product->category);
        $this->assertSame(10, $product->sort_order);
        Storage::disk('public')->assertExists($product->image);

        // Create Promo (image only + placement + sort_order)
        $promoImage = UploadedFile::fake()->image('promo-banner.png', 1200, 440);
        $this->actingAs($admin)->post(route('admin.promos.store'), [
            'image' => $promoImage,
            'placement' => PromoPlacement::Banner->value,
            'sort_order' => 5,
        ])->assertRedirect(route('admin.promos.index'));

        $promo = Promo::query()->latest('id')->firstOrFail();
        $this->assertSame(PromoPlacement::Banner, $promo->placement);
        $this->assertSame(5, $promo->sort_order);
        Storage::disk('public')->assertExists($promo->image);

        // Create Article
        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Panduan Air Murni Coway',
            'slug' => 'panduan-air-murni-coway',
            'excerpt' => 'Ringkasan panduan.',
            'content' => 'Isi lengkap panduan air murni Coway Indonesia.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'slug' => 'panduan-air-murni-coway',
            'is_published' => true,
        ]);

        // Edit Home Page
        $homePage = Page::query()->where('slug', 'home')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.pages.update', $homePage), [
            'title_id' => 'Coway Indonesia Terbaru',
            'title_en' => 'Coway Indonesia Updated',
            'sections_id' => ['hero_headline' => 'Headline Baru Coway'],
            'sections_en' => ['hero_headline' => 'New Coway Headline'],
            'faqs' => [
                ['q_id' => 'Pertanyaan 1?', 'a_id' => 'Jawaban 1.', 'q_en' => 'Question 1?', 'a_en' => 'Answer 1.'],
            ],
        ])->assertRedirect(route('admin.pages.edit', $homePage));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Headline Baru Coway');
    }

    public function test_administrator_can_update_smtp_and_apply_mail_config_dynamically(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@coway.test')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.settings.smtp.update'), [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.example.test',
            'mail_port' => 465,
            'mail_username' => 'mailer@coway.test',
            'mail_password' => 'secret-smtp-pass',
            'mail_encryption' => 'ssl',
            'mail_from_address' => 'no-reply@coway.test',
            'mail_from_name' => 'Coway Official',
        ])->assertRedirect(route('admin.settings.smtp'));

        /** @var SiteSettings $settings */
        $settings = app(SiteSettings::class);
        $settings->applyMailConfiguration();

        $this->assertSame('smtp', Config::get('mail.default'));
        $this->assertSame('smtp.example.test', Config::get('mail.mailers.smtp.host'));
        $this->assertSame(465, Config::get('mail.mailers.smtp.port'));
        $this->assertSame('mailer@coway.test', Config::get('mail.mailers.smtp.username'));
        $this->assertSame('secret-smtp-pass', Config::get('mail.mailers.smtp.password'));
        $this->assertSame('smtps', Config::get('mail.mailers.smtp.scheme'));
        $this->assertSame('no-reply@coway.test', Config::get('mail.from.address'));
        $this->assertSame('Coway Official', Config::get('mail.from.name'));
    }

    public function test_administrator_can_manage_users_with_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@coway.test')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Budi Planner',
            'email' => 'budi@coway.test',
            'role' => UserRole::HealthPlanner->value,
            'health_planner_id' => 'HP-77777',
            'whatsapp_number' => '6285555555555',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'budi@coway.test',
            'role' => UserRole::HealthPlanner->value,
            'health_planner_id' => 'HP-77777',
        ]);
    }
}
