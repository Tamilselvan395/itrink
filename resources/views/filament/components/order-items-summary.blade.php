@php
    $order = $getRecord();
    $items = $order ? $order->items()->with('product.images')->get() : collect();
    $itemCount = (int) $items->sum('quantity');

    $paymentLabel = match ($order?->payment_status) {
        'paid' => 'Paid',
        'failed' => 'Payment failed',
        'refunded' => 'Refunded',
        default => 'Payment pending',
    };

    [$payBg, $payFg] = match ($order?->payment_status) {
        'paid' => ['rgba(34, 197, 94, 0.16)', '#4ade80'],
        'failed', 'refunded' => ['rgba(239, 68, 68, 0.16)', '#f87171'],
        default => ['rgba(245, 158, 11, 0.16)', '#fbbf24'],
    };

    $fulfillmentLabel = match ($order?->status) {
        'pending' => 'Unfulfilled',
        'confirmed' => 'Confirmed',
        'processing' => 'In progress',
        'shipped' => 'Shipped',
        'delivered' => 'Fulfilled',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
        default => ucfirst((string) $order?->status),
    };

    [$fulBg, $fulFg] = match ($order?->status) {
        'delivered' => ['rgba(34, 197, 94, 0.16)', '#4ade80'],
        'shipped', 'confirmed' => ['rgba(59, 130, 246, 0.16)', '#60a5fa'],
        'cancelled', 'refunded' => ['rgba(239, 68, 68, 0.16)', '#f87171'],
        default => ['rgba(250, 204, 21, 0.16)', '#facc15'],
    };

    $paidAmount = $order?->payment_status === 'paid' ? (float) $order->total_amount : 0.0;
    $balanceDue = max(0.0, (float) ($order?->total_amount ?? 0) - $paidAmount);
@endphp

@if($order)
    <div style="display: flex; flex-direction: column; gap: 16px;">
        {{-- Shopify-style Order Header --}}
        <div style="display: flex; flex-direction: column; gap: 4px;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                <span style="font-size: 18px; font-weight: 700; letter-spacing: -0.01em;">
                    #{{ $order->order_number }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; background: {{ $payBg }}; color: {{ $payFg }};">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background: currentColor;"></span>
                    {{ $paymentLabel }}
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; background: {{ $fulBg }}; color: {{ $fulFg }};">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background: currentColor;"></span>
                    {{ $fulfillmentLabel }}
                </span>
            </div>
            <div style="font-size: 12px; color: #a1a1aa;">
                {{ ($order->placed_at ?? $order->created_at)?->format('j F Y \a\t g:i a') }} from Online Store
            </div>
        </div>

        {{-- Fulfillment & Line Items Card --}}
        <div style="border: 1px solid rgba(161,161,170,0.2); border-radius: 12px; overflow: hidden;">
            <div style="padding: 10px 16px; border-bottom: 1px solid rgba(161,161,170,0.18); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; background: rgba(161,161,170,0.06);">
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background: {{ $fulFg }};"></span>
                    {{ $fulfillmentLabel }} ({{ $itemCount }})
                </span>
                @if($order->shipping_courier || $order->tracking_number)
                    <span style="font-size: 12px; color: #a1a1aa;">
                        {{ $order->shipping_courier ?: 'Courier' }}@if($order->tracking_number) &middot; <strong style="color: inherit;">{{ $order->tracking_number }}</strong>@endif
                    </span>
                @endif
            </div>

            <div>
                @forelse($items as $item)
                    @php
                        $thumb = $item->product?->images?->first()?->image_url;
                    @endphp
                    <div style="padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border-bottom: 1px solid rgba(161,161,170,0.12);">
                        <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                            <div style="width: 44px; height: 44px; border-radius: 8px; overflow: hidden; background: rgba(161,161,170,0.15); flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $item->product_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span style="font-size: 11px; color: #a1a1aa;">IMG</span>
                                @endif
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-size: 13px; font-weight: 600;">{{ $item->product_name }}</div>
                                @if($item->variant_name)
                                    <div style="font-size: 11px; color: #a1a1aa;">{{ $item->variant_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 20px; white-space: nowrap; font-size: 13px;">
                            <span style="color: #a1a1aa;">₹{{ number_format((float) $item->unit_price, 2) }} &times; {{ $item->quantity }}</span>
                            <span style="font-weight: 700; min-width: 72px; text-align: right;">₹{{ number_format((float) $item->subtotal, 2) }}</span>
                        </div>
                    </div>
                @empty
                    <div style="padding: 16px; font-size: 13px; color: #a1a1aa;">No line items found for this order.</div>
                @endforelse
            </div>
        </div>

        {{-- Payment Summary Card --}}
        <div style="border: 1px solid rgba(161,161,170,0.2); border-radius: 12px; overflow: hidden;">
            <div style="padding: 10px 16px; border-bottom: 1px solid rgba(161,161,170,0.18); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; background: rgba(161,161,170,0.06);">
                <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background: {{ $payFg }};"></span>
                    {{ $paymentLabel }}
                </span>
                <span style="font-size: 12px; color: #a1a1aa;">
                    {{ $order->payment_method === 'razorpay' ? 'Razorpay (Online)' : 'Cash on Delivery (COD)' }}
                    @if($order->payment_transaction_id)
                        &middot; <span style="font-family: ui-monospace, monospace;">{{ $order->payment_transaction_id }}</span>
                    @endif
                </span>
            </div>

            <div style="padding: 14px 16px; display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                <div style="display: flex; justify-content: space-between; color: #a1a1aa;">
                    <span>Subtotal ({{ $itemCount }} {{ str('item')->plural($itemCount) }})</span>
                    <span>₹{{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                @if((float) $order->discount_amount > 0)
                    <div style="display: flex; justify-content: space-between; color: #84cc16;">
                        <span>Discount @if($order->discount_code)({{ $order->discount_code }})@endif</span>
                        <span>-₹{{ number_format((float) $order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; color: #a1a1aa;">
                    <span>Shipping</span>
                    <span>{{ (float) $order->shipping_fee === 0.0 ? 'FREE' : '₹' . number_format((float) $order->shipping_fee, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 8px; margin-top: 2px; border-top: 1px solid rgba(161,161,170,0.18); font-size: 14px; font-weight: 700;">
                    <span>Total ({{ strtoupper($order->currency ?? 'INR') }})</span>
                    <span>₹{{ number_format((float) $order->total_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 8px; margin-top: 2px; border-top: 1px solid rgba(161,161,170,0.12); color: #a1a1aa;">
                    <span>Paid</span>
                    <span>₹{{ number_format($paidAmount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 600;">
                    <span>Balance</span>
                    <span>₹{{ number_format($balanceDue, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
@endif
