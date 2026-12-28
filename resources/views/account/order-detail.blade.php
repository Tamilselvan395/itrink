@extends('layouts.storefront')

@section('title', 'Order ' . $order->order_number . ' — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}" class="hover:text-[#538311]">My Account</a>
            <span>/</span>
            <a href="{{ route('account.orders') }}" class="hover:text-[#538311]">Orders</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">{{ $order->order_number }}</span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            {{-- Order Top Bar --}}
            <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                    <p class="text-xs text-gray-500 mt-1">
                        Placed on {{ $order->placed_at ? $order->placed_at->format('F d, Y \a\t h:i A') : $order->created_at->format('F d, Y') }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($order->status === 'delivered') bg-green-100 text-green-800
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                        @elseif($order->status === 'shipped') bg-blue-100 text-blue-800
                        @else bg-amber-100 text-amber-800 @endif">
                        Status: {{ ucfirst($order->status) }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($order->payment_status === 'paid') bg-green-100 text-green-800
                        @else bg-amber-100 text-amber-800 @endif">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                    <a href="{{ route('account.orders.invoice', $order) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#538311] hover:bg-[#436b0d] text-white text-xs font-semibold shadow-sm transition">
                        <i class="fa-solid fa-file-arrow-down"></i>
                        <span>Download Invoice</span>
                    </a>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                {{-- Items Ordered --}}
                <div>
                    <h2 class="text-base font-bold text-gray-900 mb-4">Items in this Order</h2>
                    <div class="divide-y divide-gray-100 border border-gray-100 rounded-xl overflow-hidden">
                        @foreach($order->items as $item)
                            <div class="p-4 flex items-center justify-between gap-4 hover:bg-gray-50">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        @if($item->product && $item->product->images->isNotEmpty())
                                            <img src="{{ $item->product->images->first()->image_url }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-[#538311]/10 text-[#538311]">
                                                <i class="fa-solid fa-seedling text-lg"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-sm">{{ $item->product_name }}</h3>
                                        @if($item->variant_name)
                                            <p class="text-xs text-gray-500">Variant: {{ $item->variant_name }}</p>
                                        @endif
                                        <p class="text-xs text-gray-500 mt-0.5">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-gray-900 text-sm">₹{{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Delivery & Summary Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                    {{-- Shipping Address --}}
                    <div class="bg-gray-50 rounded-xl p-5">
                        <h3 class="font-bold text-gray-900 text-sm mb-3">Shipping Address</h3>
                        @if($order->address)
                            <p class="text-sm font-semibold text-gray-800">{{ $order->address->recipient_name }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $order->address->street_address }}</p>
                            @if($order->address->apartment_suite)
                                <p class="text-sm text-gray-600">{{ $order->address->apartment_suite }}</p>
                            @endif
                            <p class="text-sm text-gray-600">{{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}</p>
                            <p class="text-sm text-gray-600">{{ $order->address->country }}</p>
                            <p class="text-sm text-gray-600 mt-2"><strong>Phone:</strong> {{ $order->address->phone }}</p>
                        @else
                            <p class="text-sm text-gray-500">Address information unavailable.</p>
                        @endif

                        @if($order->tracking_number)
                            <div class="mt-4 pt-3 border-t border-gray-200">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Shipment Tracking</p>
                                <p class="text-sm text-gray-800 mt-1">Courier: <strong>{{ $order->shipping_courier }}</strong></p>
                                <p class="text-sm font-mono text-[#538311] font-semibold mt-0.5">{{ $order->tracking_number }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Price Breakdown --}}
                    <div class="bg-gray-50 rounded-xl p-5 space-y-2.5 text-sm">
                        <h3 class="font-bold text-gray-900 text-sm mb-3">Order Cost Summary</h3>
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-green-600">
                                <span>Discount @if($order->discount_code)({{ $order->discount_code }})@endif</span>
                                <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping Fee</span>
                            <span>{{ $order->shipping_fee == 0 ? 'FREE' : '₹' . number_format($order->shipping_fee, 2) }}</span>
                        </div>
                        @if($order->tax_amount > 0)
                            <div class="flex justify-between text-gray-600">
                                <span>Taxes</span>
                                <span>₹{{ number_format($order->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-gray-200 flex justify-between font-bold text-base text-gray-900">
                            <span>Total Paid</span>
                            <span class="text-[#543b1d]">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="pt-2 text-xs text-gray-500">
                            Payment Method: <strong class="uppercase">{{ $order->payment_method }}</strong>
                        </div>
                    </div>
                </div>

                {{-- Action Bar --}}
                <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                    <a href="{{ route('account.orders') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        &larr; Back to all orders
                    </a>
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-[#538311] hover:bg-[#436b0d] text-white text-sm font-semibold rounded-xl transition">
                        Order Again
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
