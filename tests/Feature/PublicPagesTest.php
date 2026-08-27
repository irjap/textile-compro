<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure baseline settings exist for tests
        Setting::updateOrCreate(
            ['key' => 'company_name'],
            ['value' => 'PT TEXFORGE INDUSTRI TEKSTIL']
        );
        Setting::updateOrCreate(
            ['key' => 'brand_name'],
            ['value' => 'TEXFORGE']
        );
        Setting::updateOrCreate(
            ['key' => 'vision'],
            ['value' => 'Menjadi pusat manufaktur tekstil terdepan di Asia Tenggara']
        );
        Setting::updateOrCreate(
            ['key' => 'mission'],
            ['value' => 'Menyediakan solusi seragam kerja & wearpack']
        );
    }

    public function test_home_page_loads_with_default_indonesian_locale(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TEXFORGE');
        $response->assertSee('Solusi Tekstil Terintegrasi');
        $response->assertSee('Solusi Seragam Korporat');
        $response->assertSee('Manufaktur Brand &amp; Clothing Line', false);
        $response->assertSee('Lihat Solusi');
        $response->assertSee('PETRO ENERGI');
    }

    public function test_language_switcher_route_switches_session_locale(): void
    {
        $response = $this->get('/lang/en');
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');

        $responseId = $this->get('/lang/id');
        $responseId->assertRedirect();
        $responseId->assertSessionHas('locale', 'id');
    }

    public function test_home_page_renders_english_when_locale_is_en(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/');

        $response->assertStatus(200);
        $response->assertSee('TEXFORGE');
        $response->assertSee('Integrated Textile Solutions');
        $response->assertSee('Corporate Uniform Solutions');
        $response->assertSee('Brand &amp; Clothing Line Manufacturing', false);
        $response->assertSee('Discover Solutions');
    }

    public function test_about_page_loads_successfully_with_bilingual_support(): void
    {
        $responseId = $this->get('/about');
        $responseId->assertStatus(200);
        $responseId->assertSee('Visi');
        $responseId->assertSee('Misi');
        $responseId->assertSee('Konsultasi Bahan');

        $responseEn = $this->withSession(['locale' => 'en'])->get('/about');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Vision');
        $responseEn->assertSee('Mission');
        $responseEn->assertSee('Fabric Consultation');
    }

    public function test_portfolio_page_loads_successfully(): void
    {
        Portfolio::create([
            'title' => 'Heavy-Duty Mining Coverall',
            'category' => 'Corporate & Workwear',
            'client' => 'PT Petro Energi',
            'description' => 'Flame retardant wearpack description',
        ]);

        $response = $this->get('/portfolio');

        $response->assertStatus(200);
        $response->assertSee('Portofolio &amp; Rekam Jejak', false);
        $response->assertSee('Corporate &amp; Workwear', false);
    }

    public function test_articles_and_detail_page_load_successfully(): void
    {
        $article = Article::create([
            'title' => 'Panduan Tekstil Industri 2026',
            'slug' => 'panduan-tekstil-industri-2026',
            'content' => '<p>Konten panduan standar tekstil.</p>',
        ]);

        $response = $this->get('/articles');
        $response->assertStatus(200);
        $response->assertSee('Panduan Tekstil Industri 2026');

        $detailResponse = $this->get('/articles/'.$article->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Panduan Tekstil Industri 2026');
        $detailResponse->assertSee('Konten panduan standar tekstil.', false);
    }

    public function test_contact_page_loads_successfully(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Formulir Permintaan Penawaran');
        $response->assertSee('Lokasi Pabrik Cikarang Plant 01');
    }

    public function test_contact_form_submission_succeeds_with_valid_data(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Pratama',
            'company' => 'PT Makmur Sejahtera',
            'email' => 'budi@makmur.co.id',
            'phone' => '081234567890',
            'service_type' => 'Corporate & Office Uniforms',
            'quantity' => '500 - 2,000 Pcs',
            'message' => 'Mohon dikirimkan katalog dan penawaran harga untuk 1.000 pcs seragam.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');
    }

    public function test_contact_form_validation_fails_with_missing_required_fields(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'invalid-email',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'service_type', 'message']);
    }
}
