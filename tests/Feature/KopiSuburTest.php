<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KopiSuburTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_kopisubur_content_and_products(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Coffee Waste to Green Innovation');
        $response->assertSee('KopiSubur Spray 250 ml');
        $response->assertSee('KopiSubur vs Pupuk Pabrik');
    }

    public function test_about_page_displays_design_thinking_lean_canvas_and_team(): void
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        $response->assertSee('5 Tahap Design Thinking');
        $response->assertSee('Lean Canvas KopiSubur');
        $response->assertSee('Anggias Jonathan');
        $response->assertSee('Luviana Kallisha');
        $response->assertSee('Amanda Salsabila');
    }

    public function test_customer_can_submit_order_and_team_can_update_status(): void
    {
        $this->seed();
        $product = Product::where('slug', 'kopisubur-spray-250ml')->firstOrFail();

        $postResponse = $this->post('/pesanan', [
            'product_id' => $product->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '0812-3456-7890',
            'customer_type' => 'Rumah Tangga / Penghobi',
            'quantity' => 3,
            'delivery_address' => 'Bintaro Sektor 9, Tangerang Selatan',
            'notes' => 'Tolong kirim sore hari.',
        ]);

        $postResponse->assertRedirect('/#pesan');
        $postResponse->assertSessionHas('order_success');

        $order = Order::where('customer_name', 'Budi Santoso')->firstOrFail();
        $this->assertSame(45000, $order->total_price);
        $this->assertSame('baru', $order->status);

        $ordersPage = $this->get('/pesanan');
        $ordersPage->assertStatus(200);
        $ordersPage->assertSee('Budi Santoso');

        $patchResponse = $this->patch("/pesanan/{$order->id}/status", [
            'status' => 'diproses',
        ]);
        $patchResponse->assertRedirect(route('orders.index', ['status' => 'semua']));
        $this->assertSame('diproses', $order->fresh()->status);
    }
}
