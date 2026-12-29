<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f7f2;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#538311;padding:22px 28px;color:#ffffff;">
                            <h1 style="margin:0;font-size:20px;font-weight:700;">{{ \App\Models\Setting::get('site_name', 'Itrink') }}</h1>
                            <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Thank you for your order!</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="margin:0 0 12px;font-size:15px;">Hi <strong>{{ $order->customer_name }}</strong>,</p>
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.5;color:#4b5563;">
                                We have received your order <strong>#{{ $order->order_number }}</strong>.
                                Current status: <strong style="color:#538311;">{{ ucfirst((string) $order->status) }}</strong>.
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;margin-bottom:18px;font-size:13px;">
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
                                            <td>
                                                <strong>{{ $item->product_name }}</strong>
                                                @if($item->variant_name)
                                                    <div style="color:#6b7280;font-size:12px;">{{ $item->variant_name }}</div>
                                                @endif
                                            </td>
                                            <td align="center">{{ $item->quantity }}</td>
                                            <td align="right">₹{{ number_format((float) $item->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;margin-bottom:18px;">
                                <tr>
                                    <td style="color:#6b7280;">Subtotal</td>
                                    <td align="right">₹{{ number_format((float) $order->subtotal, 2) }}</td>
                                </tr>
                                @if((float) $order->discount_amount > 0)
                                    <tr>
                                        <td style="color:#538311;">Discount {{ $order->discount_code ? '(' . $order->discount_code . ')' : '' }}</td>
                                        <td align="right" style="color:#538311;">-₹{{ number_format((float) $order->discount_amount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="color:#6b7280;">Delivery Charges</td>
                                    <td align="right">{{ (float) $order->shipping_fee == 0.0 ? 'FREE' : '₹' . number_format((float) $order->shipping_fee, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding-top:8px;border-top:1px solid #e5e7eb;font-size:15px;"><strong>Total Payable</strong></td>
                                    <td align="right" style="padding-top:8px;border-top:1px solid #e5e7eb;font-size:15px;"><strong>₹{{ number_format((float) $order->total_amount, 2) }}</strong></td>
                                </tr>
                            </table>

                            @if($order->address)
                                <div style="background:#f9fafb;border-radius:10px;padding:12px 14px;font-size:13px;color:#374151;margin-bottom:16px;">
                                    <strong>Delivery Address:</strong><br>
                                    {{ $order->address->street_address }}@if($order->address->apartment_suite), {{ $order->address->apartment_suite }}@endif<br>
                                    {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}
                                </div>
                            @endif

                            <p style="margin:0;font-size:12px;color:#6b7280;">
                                Payment: {{ strtoupper((string) $order->payment_method) }} ({{ ucfirst((string) $order->payment_status) }})
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
