<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\SiteSettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_mitra_and_articles_pages_render_successfully_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mitra Anda untuk Hidup Sehat')
            ->assertSee('Produk Unggulan Coway')
            ->assertSee('https://instagram.com/coway_id', false)
            ->assertDontSee('tiktok.com', false);

        $this->get(route('mitra'))
            ->assertOk()
            ->assertSee('Jadilah Mitra Health Planner Coway Indonesia');

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Artikel Hidup Sehat Coway')
            ->assertSee('Mengapa Air Jernih Belum Tentu Murni untuk Keluarga Anda?');

        $article = Article::query()->published()->firstOrFail();

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee($article->title);
    }

    public function test_draft_article_is_not_accessible_publicly(): void
    {
        $draft = Article::query()->create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'content' => 'Konten draft',
            'is_published' => false,
        ]);

        $this->get(route('articles.show', $draft->slug))
            ->assertNotFound();
    }

    public function test_tracking_scripts_and_dynamic_social_links_render_when_configured(): void
    {
        $this->seed(DatabaseSeeder::class);

        /** @var SiteSettings $settings */
        $settings = app(SiteSettings::class);
        $settings->setMany('tracking', [
            'ga4_measurement_id' => 'G-TEST123456',
            'meta_pixel_id' => '9876543210',
            'gtm_container_id' => 'GTM-ABC1234',
            'custom_head_script' => '<meta name="coway-verify" content="ok" />',
            'custom_body_script' => '<!-- coway-custom-body-marker -->',
        ]);
        $settings->setMany('social', [
            'social_instagram' => 'https://instagram.com/customcoway',
            'social_tiktok' => 'https://tiktok.com/@customcoway',
            'social_facebook' => '',
            'social_youtube' => '',
            'social_linkedin' => '',
            'social_x' => '',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('G-TEST123456', false)
            ->assertSee('9876543210', false)
            ->assertSee('GTM-ABC1234', false)
            ->assertSee('coway-verify', false)
            ->assertSee('coway-custom-body-marker', false)
            ->assertSee('https://instagram.com/customcoway', false)
            ->assertSee('https://tiktok.com/@customcoway', false)
            ->assertDontSee('https://facebook.com/cowayindonesia', false)
            ->assertDontSee('aria-label="Facebook"', false);
    }
}
