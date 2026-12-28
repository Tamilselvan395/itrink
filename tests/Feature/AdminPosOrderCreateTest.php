<?php

namespace Tests\Feature;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPosOrderCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_pos_order_create_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/orders/create')
            ->assertOk()
            ->assertSee('POS Order Items')
            ->assertSee('Delivery Address');
    }

    public function test_admin_can_create_pos_call_order_with_variants_and_address(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix',
            'description' => 'Sprouted grains blend',
            'price' => 299.00,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);

        $variant500 = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '500g',
            'sku' => 'HM-500G',
            'price' => 299.00,
            'stock_quantity' => 20,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_name' => 'Suresh Kumar',
                'customer_email' => 'suresh@example.com',
                'customer_phone' => '9876500001',
                'shipping_street' => '45 Anna Salai',
                'shipping_city' => 'Chennai',
                'shipping_state' => 'Tamil Nadu',
                'shipping_postal_code' => '600002',
                'traffic_source' => 'Phone / Call Order',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'confirmed',
                'discount_amount' => 50,
                'shipping_fee' => 40,
                'pos_items' => [
                    [
                        'product_id' => $product->id,
                        'product_variant_id' => $variant500->id,
                        'quantity' => 2,
                        'unit_price' => 299.00,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $order = Order::with(['items', 'address'])->first();
        $this->assertNotNull($order);
        $this->assertSame('Suresh Kumar', $order->customer_name);
        $this->assertSame('Phone / Call Order', $order->traffic_source);
        $this->assertSame('598.00', (string) $order->subtotal);
        $this->assertSame('50.00', (string) $order->discount_amount);
        $this->assertSame('40.00', (string) $order->shipping_fee);
        $this->assertSame('588.00', (string) $order->total_amount);

        $this->assertCount(1, $order->items);
        $this->assertSame('500g', $order->items->first()->variant_name);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame('45 Anna Salai', $order->address?->street_address);
        $this->assertSame(18, $variant500->fresh()->stock_quantity);
    }

    public function test_admin_can_apply_active_discount_coupon_in_pos_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix-disc',
            'description' => 'Sprouted grains blend',
            'price' => 500.00,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);

        $discount = Discount::create([
            'code' => 'HEALTH10',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 200,
            'times_used' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_name' => 'Meena Devi',
                'customer_email' => 'meena@example.com',
                'customer_phone' => '9876500002',
                'shipping_street' => '10 Gandhi Road',
                'shipping_city' => 'Madurai',
                'shipping_state' => 'Tamil Nadu',
                'shipping_postal_code' => '625001',
                'traffic_source' => 'Phone / Call Order',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status' => 'confirmed',
                'discount_code' => 'HEALTH10',
                'discount_amount' => 50,
                'shipping_fee' => 0,
                'pos_items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'unit_price' => 500.00,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $order = Order::latest('id')->first();
        $this->assertSame('HEALTH10', $order->discount_code);
        $this->assertSame('50.00', (string) $order->discount_amount);
        $this->assertSame('450.00', (string) $order->total_amount);
        $this->assertSame(1, $discount->fresh()->times_used);
    }
}
