<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f7f2;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#538311;padding:22px 28px;color:#ffffff;">
                            <h1 style="margin:0;font-size:20px;font-weight:700;">{{ \App\Models\Setting::get('site_name', 'Itrink') }}</h1>
                            <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">Order Status Update</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="margin:0 0 12px;font-size:15px;">Hi <strong>{{ $order->customer_name }}</strong>,</p>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#4b5563;">
                                Your order <strong>#{{ $order->order_number }}</strong> status has been updated
                                @if($previousStatus !== '')
                                    from <strong>{{ ucfirst($previousStatus) }}</strong>
                                @endif
                                to <strong style="color:#538311;">{{ ucfirst((string) $order->status) }}</strong>.
                            </p>

                            @if($order->shipping_courier || $order->tracking_number)
                                <div style="background:#f6faee;border:1px solid #d9e8bd;border-radius:10px;padding:12px 14px;font-size:13px;color:#374151;margin-bottom:16px;">
                                    <strong>Tracking Details:</strong><br>
                                    @if($order->shipping_courier)
                                        Courier: {{ $order->shipping_courier }}<br>
                                    @endif
                                    @if($order->tracking_number)
                                        Tracking Number: <strong>{{ $order->tracking_number }}</strong>
                                    @endif
                                </div>
                            @endif

                            <p style="margin:0;font-size:13px;color:#6b7280;">
                                Order Total: <strong>₹{{ number_format((float) $order->total_amount, 2) }}</strong> &bull;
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
