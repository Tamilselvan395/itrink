@php
    $order = $getRecord();
    $placedAt = $order?->placed_at ?? $order?->created_at;

    $events = [];

    if ($order) {
        if ($order->tracking_number) {
            $events[] = [
                'text' => 'Order marked as ' . ucfirst((string) $order->status) . ' via ' . ($order->shipping_courier ?: 'Courier') . ' (' . $order->tracking_number . ').',
                'time' => $order->updated_at?->format('g:i a') ?? '',
            ];
        }

        if ($order->payment_status === 'paid') {
            $events[] = [
                'text' => '₹' . number_format((float) $order->total_amount, 2) . ' payment was processed via ' . ($order->payment_method === 'razorpay' ? 'Razorpay' : 'Cash on Delivery') . ($order->payment_transaction_id ? ' (' . $order->payment_transaction_id . ')' : '') . '.',
                'time' => $placedAt?->format('g:i a') ?? '',
            ];
        } else {
            $events[] = [
                'text' => 'A ₹' . number_format((float) $order->total_amount, 2) . ' payment is pending on ' . ($order->payment_method === 'razorpay' ? 'Razorpay (Online)' : 'Cash on Delivery (COD)') . '.',
                'time' => $placedAt?->format('g:i a') ?? '',
            ];
        }

        $events[] = [
            'text' => $order->customer_name . ' placed this order on Online Store (' . ($order->traffic_source ?: 'Direct') . ').',
            'time' => $placedAt?->format('g:i a') ?? '',
        ];
    }
@endphp

@if($order)
    <div style="padding-left: 12px; border-left: 2px solid rgba(161, 161, 170, 0.22); display: flex; flex-direction: column; gap: 14px; font-size: 13px;">
        <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #a1a1aa;">
            {{ $placedAt?->format('j F Y') }}
        </div>

        @foreach($events as $event)
            <div style="position: relative; display: flex; align-items: baseline; justify-content: space-between; gap: 12px;">
                <span style="position: absolute; left: -17px; top: 5px; width: 8px; height: 8px; border-radius: 9999px; background: #a1a1aa;"></span>
                <span style="color: inherit;">{{ $event['text'] }}</span>
                <span style="font-size: 12px; color: #a1a1aa; white-space: nowrap;">{{ $event['time'] }}</span>
            </div>
        @endforeach
    </div>
@endif
