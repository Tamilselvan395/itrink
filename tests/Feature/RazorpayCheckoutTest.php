<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RazorpayCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.razorpay.key_id' => 'rzp_test_1234567890',
            'services.razorpay.key_secret' => 'test_secret_abcdef',
        ]);
    }

    public function test_razorpay_checkout_creates_order_and_verifies_signature(): void
    {
        $product = Product::create([
            'name' => 'Test Health Mix',
            'slug' => 'test-health-mix',
            'sku' => 'THM-1',
            'price' => 349.00,
            'stock_quantity' => 10,
            'track_stock' => true,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_rzp_test_999',
                'amount' => 39900,
                'currency' => 'INR',
            ], 200),
        ]);

        $this->postJson(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertOk();

        $checkoutRes = $this->postJson(route('checkout.process'), [
            'customer_name' => 'Ramesh Kumar',
            'customer_email' => 'ramesh@example.com',
            'customer_phone' => '9876543210',
            'street_address' => '12 Anna Salai',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'postal_code' => '600001',
            'payment_method' => 'razorpay',
        ]);

        $checkoutRes->assertOk()
            ->assertJson([
                'success' => true,
                'key_id' => 'rzp_test_1234567890',
                'razorpay_order_id' => 'order_rzp_test_999',
                'amount' => 39900,
            ]);

        $orderNumber = $checkoutRes->json('order_number');
        $this->assertDatabaseHas('orders', [
            'order_number' => $orderNumber,
            'payment_method' => 'razorpay',
            'payment_status' => 'pending',
            'payment_transaction_id' => 'order_rzp_test_999',
        ]);

        // Cart should still exist until payment is verified
        $this->assertSame(1, CartItem::count());

        $paymentId = 'pay_rzp_test_777';
        $signature = hash_hmac('sha256', 'order_rzp_test_999|' . $paymentId, 'test_secret_abcdef');

        $verifyRes = $this->postJson(route('checkout.razorpay.verify'), [
            'order_number' => $orderNumber,
            'razorpay_order_id' => 'order_rzp_test_999',
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        $verifyRes->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', [
            'order_number' => $orderNumber,
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'payment_transaction_id' => $paymentId,
        ]);

        $this->assertSame(0, CartItem::count());
        $this->assertSame(9, $product->fresh()->stock_quantity);
    }

    public function test_razorpay_verification_rejects_invalid_signature(): void
    {
        $product = Product::create([
            'name' => 'Test Health Mix 2',
            'slug' => 'test-health-mix-2',
            'sku' => 'THM-2',
            'price' => 500.00,
            'stock_quantity' => 5,
            'track_stock' => true,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response([
                'id' => 'order_rzp_bad_1',
                'amount' => 50000,
                'currency' => 'INR',
            ], 200),
        ]);

        $this->postJson(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertOk();

        $checkoutRes = $this->postJson(route('checkout.process'), [
            'customer_name' => 'Priya',
            'customer_email' => 'priya@example.com',
            'customer_phone' => '9876543210',
            'street_address' => '10 MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'postal_code' => '560001',
            'payment_method' => 'razorpay',
        ])->assertOk();

        $orderNumber = $checkoutRes->json('order_number');

        $this->postJson(route('checkout.razorpay.verify'), [
            'order_number' => $orderNumber,
            'razorpay_order_id' => 'order_rzp_bad_1',
            'razorpay_payment_id' => 'pay_bad_1',
            'razorpay_signature' => 'invalid_signature',
        ])->assertStatus(422)
            ->assertJson(['success' => false]);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $this->assertSame('failed', $order->payment_status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
    }
}
