<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::first();
        if (! $product) {
            return;
        }

        $variant = $product->variants()->first();
        $customer = User::where('email', 'customer@example.com')->first();

        // Order 1: Paid Razorpay Order (Confirmed)
        $order1 = Order::updateOrCreate(
            ['order_number' => 'ITK/26-27/001'],
            [
                'user_id' => $customer?->id,
                'customer_name' => 'Priya Sharma',
                'customer_email' => 'customer@example.com',
                'customer_phone' => '+91 98123 45678',
                'subtotal' => 698.00,
                'discount_amount' => 69.80,
                'discount_code' => 'HEALTH10',
                'shipping_fee' => 0.00,
                'tax_amount' => 0.00,
                'total_amount' => 628.20,
                'currency' => 'INR',
                'status' => 'confirmed',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'payment_transaction_id' => 'pay_PzX92kL8mN4qR1',
                'customer_notes' => 'Please pack in eco-friendly box and deliver before 6 PM.',
                'traffic_source' => 'Meta Ads',
                'session_count' => 2,
                'first_visit_at' => now()->subDays(2),
                'utm_source' => 'instagram',
                'utm_medium' => 'paid_social',
                'utm_campaign' => 'winter_sprouted_health_mix',
                'referrer_url' => 'https://l.instagram.com/',
                'landing_page' => 'http://127.0.0.1:8000/?utm_source=instagram&utm_medium=paid_social&utm_campaign=winter_sprouted_health_mix',
                'placed_at' => now()->subHours(3),
            ]
        );

        if ($order1->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name' => $product->name,
                'variant_name' => $variant?->name,
                'unit_price' => 349.00,
                'quantity' => 2,
                'subtotal' => 698.00,
            ]);
        }

        OrderAddress::updateOrCreate(
            ['order_id' => $order1->id],
            [
                'recipient_name' => 'Priya Sharma',
                'phone' => '+91 98123 45678',
                'street_address' => 'No. 24, 2nd Main Road, Velachery',
                'apartment_suite' => '3rd Floor, Near Vijaya Nagar Bus Stand',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'postal_code' => '600042',
                'country' => 'India',
            ]
        );

        // Order 2: COD Order (Shipped with tracking)
        $order2 = Order::updateOrCreate(
            ['order_number' => 'ITK/26-27/002'],
            [
                'user_id' => null,
                'customer_name' => 'Arjun Nair',
                'customer_email' => 'arjun.nair@example.com',
                'customer_phone' => '+91 98450 11223',
                'subtotal' => 349.00,
                'discount_amount' => 0.00,
                'discount_code' => null,
                'shipping_fee' => 50.00,
                'tax_amount' => 0.00,
                'total_amount' => 399.00,
                'currency' => 'INR',
                'status' => 'shipped',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'payment_transaction_id' => null,
                'shipping_courier' => 'DTDC Express',
                'tracking_number' => 'DTDC99482104IN',
                'customer_notes' => 'Call on arrival at main gate.',
                'admin_notes' => 'Dispatched from Chennai hub.',
                'traffic_source' => 'Google Ads',
                'session_count' => 1,
                'first_visit_at' => now()->subDay(),
                'utm_source' => 'google',
                'utm_medium' => 'cpc',
                'utm_campaign' => 'sprouted_grains_search',
                'referrer_url' => 'https://www.google.com/',
                'landing_page' => 'http://127.0.0.1:8000/products/traditional-sprouted-health-mix?utm_source=google&utm_medium=cpc&utm_campaign=sprouted_grains_search',
                'placed_at' => now()->subDay(),
            ]
        );

        if ($order2->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name' => $product->name,
                'variant_name' => $variant?->name,
                'unit_price' => 349.00,
                'quantity' => 1,
                'subtotal' => 349.00,
            ]);
        }

        OrderAddress::updateOrCreate(
            ['order_id' => $order2->id],
            [
                'recipient_name' => 'Arjun Nair',
                'phone' => '+91 98450 11223',
                'street_address' => '42, 12th Cross, Indiranagar',
                'apartment_suite' => 'Flat 2B, Green View Residency',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'postal_code' => '560038',
                'country' => 'India',
            ]
        );
    }
}
