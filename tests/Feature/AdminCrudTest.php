<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@texforge.co.id',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_all_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/articles')->assertRedirect('/login');
        $this->get('/admin/portfolios')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard_and_see_metrics(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
        $response->assertSee('Kapasitas Pcs / Bulan');
    }

    public function test_article_crud_operations_with_image_upload(): void
    {
        Storage::fake('public');

        // 1. Index
        $response = $this->actingAs($this->adminUser)->get(route('admin.articles.index'));
        $response->assertStatus(200);

        // 2. Create page
        $this->actingAs($this->adminUser)->get(route('admin.articles.create'))->assertStatus(200);

        // 3. Store
        $file = UploadedFile::fake()->image('cover.jpg', 600, 400);
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.articles.store'), [
            'title' => 'Inovasi Tekstil Anti Api 2026',
            'slug' => 'inovasi-tekstil-anti-api-2026',
            'content' => '<p>Konten pembahasan inovasi tekstil anti api.</p>',
            'image' => $file,
        ]);

        $storeResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', [
            'title' => 'Inovasi Tekstil Anti Api 2026',
            'slug' => 'inovasi-tekstil-anti-api-2026',
        ]);

        $article = Article::where('slug', 'inovasi-tekstil-anti-api-2026')->first();
        $this->assertNotNull($article->image);
        $savedPath = str_replace('/storage/', '', $article->image);
        Storage::disk('public')->assertExists($savedPath);

        // 4. Edit page
        $this->actingAs($this->adminUser)
            ->get(route('admin.articles.edit', $article))
            ->assertStatus(200)
            ->assertSee('Inovasi Tekstil Anti Api 2026');

        // 5. Update
        $newFile = UploadedFile::fake()->image('cover_updated.jpg', 800, 600);
        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.articles.update', $article), [
            'title' => 'Inovasi Tekstil Anti Api Terkini 2026',
            'slug' => 'inovasi-tekstil-anti-api-2026',
            'content' => '<p>Konten yang telah diperbarui.</p>',
            'image' => $newFile,
        ]);

        $updateResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Inovasi Tekstil Anti Api Terkini 2026',
        ]);

        // Old file removed, new file exists
        Storage::disk('public')->assertMissing($savedPath);
        $updatedArticle = $article->fresh();
        $newSavedPath = str_replace('/storage/', '', $updatedArticle->image);
        Storage::disk('public')->assertExists($newSavedPath);

        // 6. Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.articles.destroy', $updatedArticle));
        $deleteResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($newSavedPath);
    }

    public function test_portfolio_crud_operations_with_image_upload(): void
    {
        Storage::fake('public');

        // 1. Index
        $this->actingAs($this->adminUser)->get(route('admin.portfolios.index'))->assertStatus(200);

        // 2. Create page
        $this->actingAs($this->adminUser)->get(route('admin.portfolios.create'))->assertStatus(200);

        // 3. Store
        $file = UploadedFile::fake()->image('wearpack.jpg');
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.portfolios.store'), [
            'title' => 'Safety Wearpack Heavy Industry',
            'category' => 'Corporate & Workwear',
            'client' => 'PT Petro Mining Global',
            'description' => 'Wearpack K3 dengan standar EN ISO 11612.',
            'image' => $file,
        ]);

        $storeResponse->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseHas('portfolios', [
            'title' => 'Safety Wearpack Heavy Industry',
            'client' => 'PT Petro Mining Global',
        ]);

        $portfolio = Portfolio::where('title', 'Safety Wearpack Heavy Industry')->first();
        $this->assertNotNull($portfolio->image_path);
        $savedPath = str_replace('/storage/', '', $portfolio->image_path);
        Storage::disk('public')->assertExists($savedPath);

        // 4. Edit page
        $this->actingAs($this->adminUser)
            ->get(route('admin.portfolios.edit', $portfolio))
            ->assertStatus(200)
            ->assertSee('Safety Wearpack Heavy Industry');

        // 5. Update
        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.portfolios.update', $portfolio), [
            'title' => 'Safety Wearpack Pro Version',
            'category' => 'Corporate & Workwear',
            'client' => 'PT Petro Mining Global Indonesia',
            'description' => 'Deskripsi spesifikasi terupdate.',
            'image_path' => $portfolio->image_path,
        ]);

        $updateResponse->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseHas('portfolios', [
            'id' => $portfolio->id,
            'title' => 'Safety Wearpack Pro Version',
        ]);

        // 6. Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.portfolios.destroy', $portfolio));
        $deleteResponse->assertRedirect(route('admin.portfolios.index'));
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
        Storage::disk('public')->assertMissing($savedPath);
    }

    public function test_settings_update_operation(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Profil &amp; Teks Website', false);

        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.settings.update'), [
            'company_name' => 'PT TEXFORGE INDUSTRI MODERN',
            'brand_name' => 'TEXFORGE INDONESIA',
            'email' => 'contact@texforge.co.id',
            'phone' => '+62 21 8989 9999',
            'whatsapp' => '6281122334455',
            'address' => 'Kawasan Industri Jababeka V No. 99, Cikarang',
            'operational_hours' => 'Senin - Jumat: 08:00 - 17:00 WIB',
            'vision' => 'Visi baru manufaktur tekstil modern.',
            'mission' => 'Misi baru produksi berkelanjutan.',
            'about_company' => 'Profil perusahaan baru yang inovatif.',
            'experience_years' => '20+',
            'capacity_monthly' => '850.000',
        ]);

        $updateResponse->assertRedirect(route('admin.settings.index'));
        $this->assertEquals('PT TEXFORGE INDUSTRI MODERN', Setting::get('company_name'));
        $this->assertEquals('850.000', Setting::get('capacity_monthly'));
        $this->assertEquals('20+', Setting::get('experience_years'));
    }
}
