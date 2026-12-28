<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Discount;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    /** @var array<int, array<string, mixed>> */
    protected array $pendingItems = [];

    /** @var array<string, mixed> */
    protected array $pendingAddress = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $rawItems = is_array($data['pos_items'] ?? null) ? $data['pos_items'] : [];
        $this->pendingItems = [];
        $subtotal = 0.0;

        foreach ($rawItems as $row) {
            if (! is_array($row) || empty($row['product_id'])) {
                continue;
            }

            $qty = max(1, (int) ($row['quantity'] ?? 1));
            $unitPrice = max(0.0, (float) ($row['unit_price'] ?? 0));
            $lineSubtotal = round($qty * $unitPrice, 2);
            $subtotal += $lineSubtotal;

            $this->pendingItems[] = [
                'product_id' => (int) $row['product_id'],
                'product_variant_id' => ! empty($row['product_variant_id']) ? (int) $row['product_variant_id'] : null,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $lineSubtotal,
            ];
        }

        $discount = max(0.0, (float) ($data['discount_amount'] ?? 0));
        $shipping = max(0.0, (float) ($data['shipping_fee'] ?? 0));
        $totalAmount = max(0.0, round($subtotal - $discount + $shipping, 2));

        $this->pendingAddress = [
            'street_address' => trim((string) ($data['shipping_street'] ?? '')),
            'apartment_suite' => trim((string) ($data['shipping_apartment'] ?? '')) ?: null,
            'city' => trim((string) ($data['shipping_city'] ?? '')),
            'state' => trim((string) ($data['shipping_state'] ?? 'Tamil Nadu')),
            'postal_code' => trim((string) ($data['shipping_postal_code'] ?? '')),
            'country' => 'India',
        ];

        unset(
            $data['pos_items'],
            $data['shipping_street'],
            $data['shipping_apartment'],
            $data['shipping_city'],
            $data['shipping_state'],
            $data['shipping_postal_code']
        );

        $data['order_number'] = trim((string) ($data['order_number'] ?? '')) ?: \App\Models\Order::generateOrderNumber();
        $data['subtotal'] = round($subtotal, 2);
        $data['discount_amount'] = round($discount, 2);
        $data['shipping_fee'] = round($shipping, 2);
        $data['tax_amount'] = 0.00;
        $data['total_amount'] = $totalAmount;
        $data['currency'] = 'INR';
        $data['traffic_source'] = $data['traffic_source'] ?? 'Phone / Call Order';
        $data['session_count'] = 1;
        $data['first_visit_at'] = $data['placed_at'] ?? now();
        $data['placed_at'] = $data['placed_at'] ?? now();

        return $data;
    }

    protected function afterCreate(): void
    {
        $order = $this->record;

        foreach ($this->pendingItems as $item) {
            $product = Product::find($item['product_id']);
            if (! $product) {
                continue;
            }

            $variant = $item['product_variant_id']
                ? ProductVariant::find($item['product_variant_id'])
                : null;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name' => $product->name,
                'variant_name' => $variant?->name,
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);

            if ($variant) {
                $variant->decrement('stock_quantity', min($variant->stock_quantity, $item['quantity']));
            } elseif ($product->track_stock) {
                $product->decrement('stock_quantity', min($product->stock_quantity, $item['quantity']));
            }
        }

        if ($this->pendingAddress['street_address'] !== '') {
            OrderAddress::create([
                'order_id' => $order->id,
                'recipient_name' => $order->customer_name,
                'phone' => $order->customer_phone,
                'street_address' => $this->pendingAddress['street_address'],
                'apartment_suite' => $this->pendingAddress['apartment_suite'],
                'city' => $this->pendingAddress['city'],
                'state' => $this->pendingAddress['state'],
                'postal_code' => $this->pendingAddress['postal_code'],
                'country' => $this->pendingAddress['country'],
            ]);
        }

        if (! empty($order->discount_code)) {
            Discount::where('code', $order->discount_code)->increment('times_used');
        }
    }
}
