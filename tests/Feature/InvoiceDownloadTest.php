<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class InvoiceDownloadTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderFor(?User $user, string $orderNumber): Order
    {
        $product = Product::create([
            'name' => 'Health Mix',
            'slug' => 'health-mix-' . strtolower($orderNumber),
            'description' => 'Sprouted grains blend',
            'price' => 299.00,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user?->id,
            'customer_name' => $user?->name ?? 'Guest Buyer',
            'customer_email' => $user?->email ?? 'guest@example.com',
            'customer_phone' => '9876543210',
            'subtotal' => 299.00,
            'discount_amount' => 0.00,
            'shipping_fee' => 50.00,
            'tax_amount' => 0.00,
            'total_amount' => 349.00,
            'currency' => 'INR',
            'status' => 'confirmed',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'placed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Health Mix',
            'variant_name' => '500g',
            'unit_price' => 299.00,
            'quantity' => 1,
            'subtotal' => 299.00,
        ]);

        OrderAddress::create([
            'order_id' => $order->id,
            'recipient_name' => $order->customer_name,
            'phone' => '9876543210',
            'street_address' => '12 MG Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'postal_code' => '600001',
            'country' => 'India',
        ]);

        return $order;
    }

    public function test_customer_can_view_and_download_own_invoice_but_not_others(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($owner, 'HM-INV-1001');

        $this->actingAs($owner)
            ->get(route('account.orders.invoice', $order))
            ->assertOk()
            ->assertSee('HM-INV-1001')
            ->assertSee('INR Three Hundred Forty Nine Only')
            ->assertSee('This is a Computer Generated Invoice')
            ->assertDontSee('Reference No. & Date.')
            ->assertDontSee('Other References')
            ->assertDontSee('Dispatch Doc No.')
            ->assertDontSee('Dispatched through')
            ->assertDontSee('Delivery Note Date')
            ->assertDontSee('Destination')
            ->assertDontSee('Pick list');

        $this->actingAs($owner)
            ->get(route('account.orders.invoice', ['order' => $order, 'download' => 1]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="Invoice-HM-INV-1001.html"');

        $this->actingAs($other)
            ->get(route('account.orders.invoice', $order))
            ->assertForbidden();
    }

    public function test_guest_can_download_invoice_with_valid_signed_url_only(): void
    {
        $order = $this->createOrderFor(null, 'HM-INV-1002');

        $this->get('/checkout/success/' . $order->order_number . '/invoice')
            ->assertForbidden();

        $signedUrl = URL::signedRoute('checkout.invoice', ['orderNumber' => $order->order_number]);

        $this->get($signedUrl)
            ->assertOk()
            ->assertSee('HM-INV-1002');
    }

    public function test_admin_can_view_and_download_any_invoice_while_customer_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $order = $this->createOrderFor($customer, 'HM-INV-1003');

        $this->actingAs($admin)
            ->get(route('admin.orders.invoice', $order))
            ->assertOk()
            ->assertSee('HM-INV-1003')
            ->assertSee('Pick list')
            ->assertSee('Packing slip');

        $this->actingAs($admin)
            ->get(route('admin.orders.invoice', ['order' => $order, 'download' => 1]))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="Invoice-HM-INV-1003.html"');

        $this->actingAs($customer)
            ->get(route('admin.orders.invoice', $order))
            ->assertForbidden();
    }

    public function test_order_and_invoice_number_follows_tax_calendar_year_automatically(): void
    {
        $dec2026 = Carbon::create(2026, 12, 23);
        $mar2027 = Carbon::create(2027, 3, 31);
        $apr2027 = Carbon::create(2027, 4, 1);

        $this->assertSame('26-27', Order::financialYearCode($dec2026));
        $this->assertSame('26-27', Order::financialYearCode($mar2027));
        $this->assertSame('27-28', Order::financialYearCode($apr2027));

        $first = Order::generateOrderNumber($dec2026);
        $this->assertSame('ITK/26-27/001', $first);

        $this->createOrderFor(null, $first);
        $this->assertSame('ITK/26-27/002', Order::generateOrderNumber($mar2027));

        // Automatically rolls over to 27-28 and restarts at 001 on April 1, 2027
        $this->assertSame('ITK/27-28/001', Order::generateOrderNumber($apr2027));
    }
}
