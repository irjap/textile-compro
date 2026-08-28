<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_public_user_can_submit_quotation_inquiry(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi@corp.com',
            'phone' => '081234567890',
            'company_name' => 'PT Mega Korpora',
            'order_category' => 'Corporate & Office Uniforms',
            'message' => 'Kami membutuhkan 500 pcs kemeja seragam kantor bahan drill.',
        ];

        $response = $this->post(route('public.contact.submit'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Budi Santoso',
            'email' => 'budi@corp.com',
            'company_name' => 'PT Mega Korpora',
            'order_category' => 'Corporate & Office Uniforms',
            'status' => 'pending',
        ]);
    }

    public function test_public_inquiry_requires_mandatory_fields(): void
    {
        $response = $this->post(route('public.contact.submit'), [
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
            'order_category' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'order_category', 'message']);
        $this->assertEquals(0, Inquiry::count());
    }

    public function test_guest_is_redirected_to_login_from_admin_inquiries(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Test User',
            'email' => 'test@test.com',
            'phone' => '123456',
            'order_category' => 'Brand Maklon',
            'message' => 'Inquiry detail message',
            'status' => 'pending',
        ]);

        $this->get(route('admin.inquiries.index'))->assertRedirect(route('login'));
        $this->get(route('admin.inquiries.show', $inquiry))->assertRedirect(route('login'));
        $this->patch(route('admin.inquiries.update-status', $inquiry), ['status' => 'reviewed'])->assertRedirect(route('login'));
        $this->delete(route('admin.inquiries.destroy', $inquiry))->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_can_view_inquiries_and_filter_by_status(): void
    {
        Inquiry::create([
            'name' => 'Pending Inquiry',
            'email' => 'pending@test.com',
            'phone' => '123456',
            'order_category' => 'Corporate Uniform',
            'message' => 'Pending message',
            'status' => 'pending',
        ]);

        Inquiry::create([
            'name' => 'Completed Inquiry',
            'email' => 'completed@test.com',
            'phone' => '789012',
            'order_category' => 'Brand Maklon',
            'message' => 'Completed message',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.inquiries.index'));
        $response->assertOk();
        $response->assertSee('Pending Inquiry');
        $response->assertSee('Completed Inquiry');

        // Filter status = pending
        $pendingFilterResponse = $this->actingAs($this->user)->get(route('admin.inquiries.index', ['status' => 'pending']));
        $pendingFilterResponse->assertOk();
        $pendingFilterResponse->assertSee('Pending Inquiry');
        $pendingFilterResponse->assertDontSee('Completed Inquiry');
    }

    public function test_authenticated_admin_can_view_inquiry_detail_and_update_status(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Agus Pratama',
            'email' => 'agus@brand.id',
            'phone' => '081299887766',
            'company_name' => 'Agus Brand Studio',
            'order_category' => 'Brand Maklon (Oversized Tees & Hoodies)',
            'message' => 'Spesifikasi: Cotton Combed 24s 200 GSM sablon plastisol 1000 pcs.',
            'status' => 'pending',
        ]);

        $showResponse = $this->actingAs($this->user)->get(route('admin.inquiries.show', $inquiry));
        $showResponse->assertOk();
        $showResponse->assertSee('Agus Pratama');
        $showResponse->assertSee('Cotton Combed 24s');

        // Update status to contacted
        $updateResponse = $this->actingAs($this->user)->patch(route('admin.inquiries.update-status', $inquiry), [
            'status' => 'contacted',
        ]);

        $updateResponse->assertRedirect(route('admin.inquiries.show', $inquiry));
        $updateResponse->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
        ]);
    }

    public function test_authenticated_admin_can_delete_inquiry(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Spam Sender',
            'email' => 'spam@test.com',
            'phone' => '000000',
            'order_category' => 'Other',
            'message' => 'Spam content',
            'status' => 'pending',
        ]);

        $deleteResponse = $this->actingAs($this->user)->delete(route('admin.inquiries.destroy', $inquiry));
        $deleteResponse->assertRedirect(route('admin.inquiries.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('inquiries', [
            'id' => $inquiry->id,
        ]);
    }
}
