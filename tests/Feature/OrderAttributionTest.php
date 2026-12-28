<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderAttributionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderAttributionTest extends TestCase
{
    use RefreshDatabase;

    public function test_direct_visit_sets_direct_attribution_in_session(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $attribution = session(OrderAttributionService::SESSION_KEY);
        $this->assertIsArray($attribution);
        $this->assertSame('Direct', $attribution['traffic_source']);
    }

    public function test_google_ads_utm_and_gclid_are_captured(): void
    {
        $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=sprouted_mix&gclid=TestGclid123')
            ->assertOk();

        $attribution = session(OrderAttributionService::SESSION_KEY);
        $this->assertSame('Google Ads', $attribution['traffic_source']);
        $this->assertSame('google', $attribution['utm_source']);
        $this->assertSame('cpc', $attribution['utm_medium']);
        $this->assertSame('sprouted_mix', $attribution['utm_campaign']);
    }

    public function test_meta_ads_fbclid_and_instagram_referrer_are_captured(): void
    {
        $this->withHeaders(['Referer' => 'https://l.instagram.com/'])
            ->get('/?fbclid=TestFbclid456')
            ->assertOk();

        $attribution = session(OrderAttributionService::SESSION_KEY);
        $this->assertSame('Meta Ads', $attribution['traffic_source']);
        $this->assertSame('https://l.instagram.com/', $attribution['referrer_url']);
    }

    public function test_youtube_and_chatgpt_referrers_are_classified_correctly(): void
    {
        $this->withHeaders(['Referer' => 'https://www.youtube.com/watch?v=abc'])
            ->get('/')
            ->assertOk();

        $this->assertSame('YouTube', session(OrderAttributionService::SESSION_KEY)['traffic_source']);

        $this->withHeaders(['Referer' => 'https://chatgpt.com/'])
            ->get('/?utm_source=chatgpt.com')
            ->assertOk();

        $this->assertSame('ChatGPT', session(OrderAttributionService::SESSION_KEY)['traffic_source']);
    }

    public function test_checkout_saves_session_attribution_onto_order(): void
    {
        $product = Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix',
            'description' => 'Sprouted grains blend',
            'price' => 349.00,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);

        // Visit site from YouTube first to populate session attribution
        $this->withHeaders(['Referer' => 'https://www.youtube.com/'])
            ->get('/?utm_source=youtube&utm_medium=video&utm_campaign=recipe_reel')
            ->assertOk();

        $this->postJson(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertOk();

        $response = $this->post(route('checkout.process'), [
            'customer_name' => 'Kavya Menon',
            'customer_email' => 'kavya@example.com',
            'customer_phone' => '9876543210',
            'street_address' => '12 MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'postal_code' => '560001',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('YouTube', $order->traffic_source);
        $this->assertSame('youtube', $order->utm_source);
        $this->assertSame('video', $order->utm_medium);
        $this->assertSame('recipe_reel', $order->utm_campaign);
        $this->assertSame('https://www.youtube.com/', $order->referrer_url);
    }
}
