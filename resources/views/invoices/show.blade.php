<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->order_number }} — {{ \App\Models\Setting::get('site_name', 'ITRINK PVT LTD') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if(empty($isDownloadedFile))
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f4f6f0;
            color: #1f241e;
            padding: 24px 16px 48px;
            font-size: 13px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        .toolbar-top {
            max-width: {{ !empty($isAdmin) && empty($isDownloadedFile) ? '1140px' : '840px' }};
            margin: 0 auto 18px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 12px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }
        .btn-primary { background: #111827; color: #ffffff; }
        .btn-primary:hover { background: #000000; }
        .btn-secondary { background: #ffffff; color: #374151; border-color: #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; border-color: #9ca3af; }
        .btn-ghost { background: #f3f4f6; color: #374151; }
        .btn-ghost:hover { background: #e5e7eb; }

        .printer-shell {
            max-width: {{ !empty($isAdmin) && empty($isDownloadedFile) ? '1140px' : '840px' }};
            margin: 0 auto;
            display: grid;
            grid-template-columns: {{ !empty($isAdmin) && empty($isDownloadedFile) ? '1fr 280px' : '1fr' }};
            gap: 22px;
            align-items: start;
        }
        .docs-stack {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }
        .sidebar-panel {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            position: sticky;
            top: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }
        .sidebar-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #111827;
        }
        .sidebar-sub {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 14px;
        }
        .doc-check {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            transition: all 0.15s ease;
        }
        .doc-check:hover { border-color: #111827; background: #f9fafb; }
        .doc-check input { width: 16px; height: 16px; accent-color: #111827; cursor: pointer; }

        .sheet {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #d1d5db;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .sheet-accent {
            height: 4px;
            background: #111827;
        }
        .sheet-body {
            padding: 36px 40px;
        }

        /* Header */
        .inv-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 26px;
            border-bottom: 1px solid #e5e7eb;
        }
        .brand-wrap {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            max-width: 440px;
        }
        .brand-logo {
            height: 52px;
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 18px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.01em;
        }
        .brand-details {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
            line-height: 1.55;
        }
        .inv-meta {
            text-align: right;
        }
        .inv-kicker {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #4b5563;
        }
        .inv-number {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin-top: 2px;
            letter-spacing: -0.02em;
        }
        .inv-date {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: currentColor;
        }
        .status-paid { background: #111827; color: #ffffff; border: 1px solid #111827; }
        .status-pending { background: #ffffff; color: #111827; border: 1px solid #111827; }

        /* 3-Card Info Row */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 26px 0;
        }
        .info-card {
            background: #fafafa;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px 16px;
            font-size: 12.5px;
        }
        .info-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #111827;
            margin-bottom: 6px;
        }
        .info-title {
            font-weight: 700;
            color: #111827;
            font-size: 13px;
            margin-bottom: 3px;
        }
        .info-text {
            color: #4b5563;
            line-height: 1.5;
        }

        /* Items Table */
        .items-wrap {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
        }
        .items-table th {
            background: #f3f4f6;
            color: #111827;
            padding: 11px 14px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-align: left;
            border-bottom: 1px solid #d1d5db;
        }
        .items-table td {
            padding: 13px 14px;
            font-size: 13px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .variant-chip {
            display: inline-block;
            margin-top: 3px;
            padding: 1px 8px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            background: #f3f4f6;
            color: #374151;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }

        /* Bottom Summary Split */
        .summary-split {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 28px;
            margin-top: 24px;
            align-items: start;
        }
        .words-box {
            background: #fafafa;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 16px;
        }
        .totals-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            color: #4b5563;
        }
        .total-grand {
            display: flex;
            justify-content: space-between;
            padding-top: 10px;
            margin-top: 4px;
            border-top: 2px solid #111827;
            font-size: 17px;
            font-weight: 800;
            color: #111827;
        }
        .total-sub-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            color: #6b7280;
        }

        /* Signature & Footer */
        .inv-sign-row {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
        }
        .declaration {
            max-width: 440px;
            font-size: 11.5px;
            color: #6b7280;
        }
        .sign-box {
            text-align: right;
            font-size: 12px;
        }
        .inv-bottom-bar {
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            padding: 12px 40px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            color: #6b7280;
        }

        /* Order Printer Slips */
        .slip-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .slip-title { font-size: 18px; font-weight: 800; color: #111827; }

        @media (max-width: 820px) {
            .printer-shell { grid-template-columns: 1fr; }
            .sidebar-panel { position: static; order: -1; }
            .info-grid { grid-template-columns: 1fr; }
            .summary-split { grid-template-columns: 1fr; }
            .sheet-body { padding: 24px 20px; }
            .inv-meta { text-align: left; }
            .inv-bottom-bar { padding: 12px 20px; }
        }
        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                font-size: 11.5px !important;
            }
            .no-print, .toolbar-top, .sidebar-panel { display: none !important; }
            .printer-shell { display: block !important; max-width: 100% !important; }
            .docs-stack { gap: 0 !important; }
            .sheet {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                break-inside: avoid-page;
                page-break-after: always;
            }
            .sheet:last-child { page-break-after: auto; }
            .sheet-body { padding: 12px 14px !important; }
            .inv-header {
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                justify-content: space-between !important;
                padding-bottom: 14px !important;
            }
            .inv-meta { text-align: right !important; }
            .info-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
                gap: 10px !important;
                margin: 14px 0 !important;
            }
            .info-card { padding: 10px 12px !important; font-size: 11px !important; }
            .items-table th { padding: 8px 10px !important; font-size: 10px !important; }
            .items-table td { padding: 8px 10px !important; font-size: 11.5px !important; }
            .summary-split {
                grid-template-columns: 1.2fr 0.8fr !important;
                gap: 16px !important;
                margin-top: 14px !important;
                break-inside: avoid;
            }
            .inv-sign-row {
                margin-top: 16px !important;
                padding-top: 12px !important;
                break-inside: avoid;
            }
            .inv-bottom-bar { padding: 8px 14px !important; }
        }
    </style>
</head>
<body x-data="{ showPickList: false, showPackingSlip: false, showInvoice: true }">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'ITRINK PVT LTD');
        $siteAddress = \App\Models\Setting::get('contact_address', 'Plot 42, Organic Agro Valley, Coimbatore, Tamil Nadu, 641001, India');
        $sitePhone = \App\Models\Setting::get('contact_phone', '+91 98765 43210');
        $siteEmail = \App\Models\Setting::get('contact_email', 'care@healthmix.com');
        $websiteUrl = \App\Models\Setting::get('website_url', 'www.itrink.com');
        $gstin = \App\Models\Setting::get('gstin', '');
        $panNumber = \App\Models\Setting::get('pan_number', '');
        $fssai = \App\Models\Setting::get('fssai_license', '12423999000123');
        $totalQty = (int) $order->items->sum('quantity');
        $amountInWords = \App\Support\IndianCurrencyWords::format((float) $order->total_amount);
        $paymentLabel = $order->payment_method === 'razorpay' ? 'Razorpay (Online)' : 'Cash on Delivery (COD)';
        $paidAmount = $order->payment_status === 'paid' ? (float) $order->total_amount : 0.0;
        $balanceDue = max(0.0, (float) $order->total_amount - $paidAmount);
        $buyerState = $order->address?->state ?? 'Tamil Nadu';
    @endphp

    @if(empty($isDownloadedFile))
        <div class="toolbar-top no-print">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button type="button" onclick="window.history.back()" class="btn btn-ghost" style="padding: 7px 12px; font-size: 12px;">
                    &larr; Back
                </button>
                <div>
                    <div style="font-size: 13.5px; font-weight: 700; color: #111827;">Invoice {{ $order->order_number }}</div>
                    <div style="font-size: 11.5px; color: #6b7280;">Placed {{ ($order->placed_at ?? $order->created_at)?->format('d M Y, h:i A') }}</div>
                </div>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <a href="{{ $downloadUrl }}" class="btn btn-secondary">Download Invoice</a>
                <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
            </div>
        </div>
    @endif

    <div class="printer-shell">
        <div class="docs-stack">
            {{-- 1. PICK LIST (Admin only) --}}
            @if(!empty($isAdmin) && empty($isDownloadedFile))
                <div class="sheet" x-show="showPickList" x-cloak>
                    <div class="sheet-accent"></div>
                    <div class="sheet-body">
                        <div class="slip-header">
                            <div class="slip-title">Pick List</div>
                            <div style="text-align: right; font-size: 12px; color: #6b7280;">
                                <div style="font-weight: 700; color: #111827;">{{ $siteName }}</div>
                                <div>{{ ($order->placed_at ?? $order->created_at)?->format('F j, Y') }}</div>
                            </div>
                        </div>
                        <div class="items-wrap">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Product Title</th>
                                        <th>Variant</th>
                                        <th>Order</th>
                                        <th>SKU</th>
                                        <th class="text-right">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td><strong>{{ $item->product_name }}</strong></td>
                                            <td>{{ $item->variant_name ?: 'Default' }}</td>
                                            <td>#{{ $order->order_number }}</td>
                                            <td>{{ $item->variant?->sku ?: ($item->product?->sku ?: '—') }}</td>
                                            <td class="text-right"><strong>{{ $item->quantity }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div style="text-align: right; font-weight: 700; margin-top: 12px;">Total Items: {{ $totalQty }}</div>
                    </div>
                </div>

                {{-- 2. PACKING SLIP (Admin only) --}}
                <div class="sheet" x-show="showPackingSlip" x-cloak>
                    <div class="sheet-accent"></div>
                    <div class="sheet-body">
                        <div class="slip-header">
                            <div class="slip-title">Packing Slip</div>
                            <div style="text-align: right; font-size: 12px; color: #6b7280;">
                                <div style="font-weight: 700; color: #111827;">Order #{{ $order->order_number }}</div>
                                <div>{{ ($order->placed_at ?? $order->created_at)?->format('F j, Y') }}</div>
                            </div>
                        </div>
                        <div class="info-grid" style="grid-template-columns: 1fr 1fr; margin-top: 0;">
                            <div class="info-card">
                                <div class="info-label">From</div>
                                <div class="info-title">{{ $siteName }}</div>
                                <div class="info-text">{{ $siteAddress }}<br>{{ $sitePhone }}</div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Ship To</div>
                                <div class="info-title">{{ $order->address?->recipient_name ?? $order->customer_name }}</div>
                                <div class="info-text">
                                    @if($order->address)
                                        {{ $order->address->street_address }}@if($order->address->apartment_suite), {{ $order->address->apartment_suite }}@endif<br>
                                        {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}<br>
                                    @endif
                                    {{ $order->address?->phone ?? $order->customer_phone }}
                                </div>
                            </div>
                        </div>
                        <div class="items-wrap">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">Qty</th>
                                        <th>Item</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td><strong>{{ $item->quantity }}</strong></td>
                                            <td>{{ $item->product_name }} @if($item->variant_name)<span class="variant-chip">{{ $item->variant_name }}</span>@endif</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 3. MODERN TAX INVOICE --}}
            <div class="sheet" @if(!empty($isAdmin) && empty($isDownloadedFile)) x-show="showInvoice" @endif>
                <div class="sheet-accent"></div>
                <div class="sheet-body">
                    {{-- Header --}}
                    <div class="inv-header">
                        <div class="brand-wrap">
                            <img src="{{ \App\Models\Setting::logoUrl() }}" alt="{{ $siteName }}" class="brand-logo">
                            <div>
                                <div class="brand-name">{{ $siteName }}</div>
                                <div class="brand-details">
                                    <div>{{ $siteAddress }}</div>
                                    <div>{{ $sitePhone }} &bull; {{ $siteEmail }}@if($websiteUrl) &bull; {{ $websiteUrl }}@endif</div>
                                    @if($gstin || $fssai)
                                        <div style="margin-top: 2px;">
                                            @if($gstin)<span>GSTIN: <strong>{{ $gstin }}</strong></span>@endif
                                            @if($gstin && $fssai) &bull; @endif
                                            @if($fssai)<span>FSSAI: <strong>{{ $fssai }}</strong></span>@endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="inv-meta">
                            <div class="inv-kicker">Tax Invoice</div>
                            <div class="inv-number">{{ $order->order_number }}</div>
                            <div class="inv-date">Dated: <strong>{{ ($order->placed_at ?? $order->created_at)?->format('d M Y') }}</strong></div>
                            <span class="status-pill {{ $order->payment_status === 'paid' ? 'status-paid' : 'status-pending' }}">
                                {{ $order->payment_status === 'paid' ? 'Paid' : 'Payment ' . ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    {{-- 3-Card Buyer / Shipping / Order Info --}}
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="info-label">Buyer (Bill To)</div>
                            <div class="info-title">{{ $order->customer_name }}</div>
                            <div class="info-text">
                                <div>{{ $order->customer_phone }}</div>
                                <div>{{ $order->customer_email }}</div>
                                <div>State: <strong>{{ $buyerState }}</strong></div>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-label">Delivery Address</div>
                            <div class="info-title">{{ $order->address?->recipient_name ?? $order->customer_name }}</div>
                            <div class="info-text">
                                @if($order->address)
                                    {{ $order->address->street_address }}@if($order->address->apartment_suite), {{ $order->address->apartment_suite }}@endif<br>
                                    {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}
                                @else
                                    Same as billing
                                @endif
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-label">Order &amp; Payment</div>
                            <div class="info-text">
                                <div><strong>Order #:</strong> {{ $order->order_number }}</div>
                                <div><strong>Payment:</strong> {{ $paymentLabel }}</div>
                                @if($order->payment_transaction_id)
                                    <div><strong>Txn ID:</strong> <span style="font-family: monospace;">{{ $order->payment_transaction_id }}</span></div>
                                @endif
                                <div><strong>Delivery:</strong> {{ $order->shipping_courier ?: 'Standard Pan-India' }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Items Table --}}
                    <div class="items-wrap">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 44px;">#</th>
                                    <th>Description of Goods</th>
                                    <th class="text-center" style="width: 85px;">HSN/SAC</th>
                                    <th class="text-right" style="width: 70px;">Qty</th>
                                    <th class="text-right" style="width: 100px;">Rate</th>
                                    <th class="text-right" style="width: 110px;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $idx => $item)
                                    <tr>
                                        <td class="text-center" style="color: #6b7280;">{{ $idx + 1 }}</td>
                                        <td>
                                            <div style="font-weight: 600; color: #111827;">{{ $item->product_name }}</div>
                                            @if($item->variant_name)
                                                <span class="variant-chip">{{ $item->variant_name }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center" style="color: #6b7280;">1904</td>
                                        <td class="text-right"><strong>{{ $item->quantity }}</strong></td>
                                        <td class="text-right">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="text-right"><strong>₹{{ number_format((float) $item->subtotal, 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Amount in Words & Totals --}}
                    <div class="summary-split">
                        <div class="words-box">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                <span style="font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #111827;">
                                    Amount Chargeable (in words)
                                </span>
                                <span style="font-size: 10.5px; color: #6b7280; font-style: italic;">E. &amp; O.E</span>
                            </div>
                            <div style="font-size: 13px; font-weight: 700; color: #111827;">{{ $amountInWords }}</div>
                            @if($panNumber)
                                <div style="margin-top: 10px; font-size: 12px; color: #4b5563;">
                                    Company's PAN: <strong style="color: #111827;">{{ $panNumber }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="totals-box">
                            <div class="total-row">
                                <span>Subtotal ({{ $totalQty }} {{ str('item')->plural($totalQty) }})</span>
                                <span>₹{{ number_format((float) $order->subtotal, 2) }}</span>
                            </div>
                            @if((float) $order->discount_amount > 0)
                                <div class="total-row" style="color: #111827; font-weight: 600;">
                                    <span>Discount @if($order->discount_code)({{ $order->discount_code }})@endif</span>
                                    <span>-₹{{ number_format((float) $order->discount_amount, 2) }}</span>
                                </div>
                            @endif
                            <div class="total-row">
                                <span>Shipping</span>
                                <span>{{ (float) $order->shipping_fee === 0.0 ? 'FREE' : '₹' . number_format((float) $order->shipping_fee, 2) }}</span>
                            </div>
                            <div class="total-grand">
                                <span>Total ({{ strtoupper($order->currency ?? 'INR') }})</span>
                                <span>₹{{ number_format((float) $order->total_amount, 2) }}</span>
                            </div>
                            <div class="total-sub-row">
                                <span>Paid</span>
                                <span>₹{{ number_format($paidAmount, 2) }}</span>
                            </div>
                            <div class="total-sub-row" style="font-weight: 700; color: #111827;">
                                <span>Balance Due</span>
                                <span>₹{{ number_format($balanceDue, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Declaration & Signatory --}}
                    <div class="inv-sign-row">
                        <div class="declaration">
                            <div style="font-weight: 700; color: #374151; margin-bottom: 2px;">Declaration</div>
                            <div>We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</div>
                        </div>
                        <div class="sign-box">
                            <div style="font-weight: 700; color: #111827; margin-bottom: 24px;">for {{ $siteName }}</div>
                            <div style="font-size: 11px; color: #6b7280; border-top: 1px solid #d1d5db; padding-top: 4px; min-width: 150px;">Authorised Signatory</div>
                        </div>
                    </div>
                </div>

                <div class="inv-bottom-bar">
                    <span>Thank you for choosing {{ $siteName }}!</span>
                    <span>This is a Computer Generated Invoice</span>
                </div>
            </div>
        </div>

        {{-- Right Document Selector (Admin only) --}}
        @if(!empty($isAdmin) && empty($isDownloadedFile))
            <aside class="sidebar-panel no-print">
                <div class="sidebar-title">Documents</div>
                <div class="sidebar-sub">Select documents to preview and print.</div>
                <label class="doc-check">
                    <span>Pick list</span>
                    <input type="checkbox" x-model="showPickList">
                </label>
                <label class="doc-check">
                    <span>Packing slip</span>
                    <input type="checkbox" x-model="showPackingSlip">
                </label>
                <label class="doc-check">
                    <span>Invoice</span>
                    <input type="checkbox" x-model="showInvoice">
                </label>

                <div style="margin-top: 16px; display: flex; flex-direction: column; gap: 8px;">
                    <button type="button" onclick="window.print()" class="btn btn-primary" style="width: 100%;">
                        Print / Save as PDF
                    </button>
                    <a href="{{ $downloadUrl }}" class="btn btn-secondary" style="width: 100%;">
                        Download Invoice
                    </a>
                </div>
            </aside>
        @endif
    </div>

    @if(request()->boolean('print') && empty($isDownloadedFile))
        <script>window.addEventListener('load', function () { window.print(); });</script>
    @endif
</body>
</html>
