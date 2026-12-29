<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Order Notification</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f7f2;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#1f2937;padding:20px 28px;color:#ffffff;">
                            <h1 style="margin:0;font-size:18px;font-weight:700;">
                                {{ $eventType === 'status' ? 'Order Status Updated' : 'New Order Received' }}: #{{ $order->order_number }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;font-size:14px;">
                            <p style="margin:0 0 14px;">
                                <strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_email }} / {{ $order->customer_phone }})<br>
                                <strong>Status:</strong>
                                @if($eventType === 'status' && $previousStatus !== '')
                                    {{ ucfirst($previousStatus) }} &rarr;
                                @endif
                                <strong style="color:#538311;">{{ ucfirst((string) $order->status) }}</strong><br>
                                <strong>Payment:</strong> {{ strtoupper((string) $order->payment_method) }} ({{ ucfirst((string) $order->payment_status) }})<br>
                                <strong>Total:</strong> ₹{{ number_format((float) $order->total_amount, 2) }}
                            </p>

                            <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin-bottom:16px;font-size:13px;">
                                <thead>
                                    <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                                        <th align="left">Item</th>
                                        <th align="center">Qty</th>
                                        <th align="right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom:1px solid #f3f4f6;">
                                            <td>{{ $item->product_name }} {{ $item->variant_name ? '(' . $item->variant_name . ')' : '' }}</td>
                                            <td align="center">{{ $item->quantity }}</td>
                                            <td align="right">₹{{ number_format((float) $item->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if($order->address)
                                <div style="background:#f9fafb;border-radius:8px;padding:10px 12px;font-size:12px;color:#374151;">
                                    <strong>Shipping Address:</strong>
                                    {{ $order->address->street_address }}@if($order->address->apartment_suite), {{ $order->address->apartment_suite }}@endif,
                                    {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
