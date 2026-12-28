@extends('layouts.storefront')

@section('title', 'Order Confirmed — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-12 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Success Card --}}
        <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-gray-100 text-center">
            {{-- Green Checkmark badge --}}
            <div class="w-20 h-20 bg-[#538311]/10 text-[#538311] rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-check text-4xl"></i>
            </div>

            <span class="inline-block px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider mb-2">
                Order Received
            </span>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Thank you for your order!</h1>
            <p class="text-gray-500 text-base max-w-md mx-auto mb-8">
                We've received your order and are freshly milling and packaging your ancestral nutrition batch.
            </p>

            {{-- Order Meta Info --}}
            <div class="bg-[#f6faee] border border-[#538311]/20 rounded-2xl p-6 text-left mb-8">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-semibold">Order Number</p>
                        <p class="text-base font-bold text-gray-900 mt-1 font-mono">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-semibold">Payment Mode</p>
                        <p class="text-base font-bold text-[#543b1d] mt-1 uppercase">
                            {{ $order->payment_method }}
                            @if($order->payment_status === 'paid')
                                <span class="text-xs text-[#538311] block normal-case">Paid Online</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-semibold">Total Amount</p>
                        <p class="text-base font-bold text-gray-900 mt-1">₹{{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-semibold">Status</p>
                        <p class="text-base font-bold text-[#538311] mt-1 capitalize">{{ $order->status }}</p>
                    </div>
                </div>
            </div>

            {{-- Summary of items --}}
            <div class="text-left border border-gray-100 rounded-2xl p-6 mb-8">
                <h3 class="font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">Package Summary</h3>
                <div class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex justify-between items-center text-sm">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                                @if($item->variant_name)
                                    <p class="text-xs text-[#543b1d]">{{ $item->variant_name }}</p>
                                @endif
                                <p class="text-xs text-gray-400">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</p>
                            </div>
                            <span class="font-bold text-gray-900">₹{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                @if($order->payment_transaction_id)
                    <div class="mt-4 pt-4 border-t border-gray-100 text-xs text-gray-600 flex items-center justify-between">
                        <span class="font-semibold text-gray-700">Transaction ID:</span>
                        <span class="font-mono text-gray-900">{{ $order->payment_transaction_id }}</span>
                    </div>
                @endif

                {{-- Delivery details --}}
                @if($order->address)
                    <div class="mt-4 pt-4 border-t border-gray-100 text-xs text-gray-600">
                        <p class="font-bold text-gray-800 uppercase tracking-wider mb-1">Delivering to:</p>
                        <p class="font-medium text-gray-800">{{ $order->address->recipient_name }} ({{ $order->address->phone }})</p>
                        <p>{{ $order->address->street_address }}@if($order->address->apartment_suite), {{ $order->address->apartment_suite }}@endif, {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}</p>
                    </div>
                @endif
            </div>

            {{-- Next Actions --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('checkout.invoice', ['orderNumber' => $order->order_number]) }}"
                   target="_blank"
                   class="w-full sm:w-auto px-6 py-3 bg-[#543b1d] hover:bg-[#3f2b15] text-white rounded-xl font-bold text-sm transition inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <span>Download Invoice</span>
                </a>
                <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-3 bg-[#538311] hover:bg-[#436b0d] text-white rounded-xl font-bold text-sm transition">
                    Return to Homepage
                </a>
                @auth
                    <a href="{{ route('account.orders.show', $order) }}" class="w-full sm:w-auto px-6 py-3 border border-gray-200 text-gray-700 hover:border-[#538311] hover:text-[#538311] rounded-xl font-bold text-sm transition">
                        View in Account
                    </a>
                @else
                    <a href="{{ route('recipes.index') }}" class="w-full sm:w-auto px-6 py-3 border border-gray-200 text-gray-700 hover:border-[#538311] hover:text-[#538311] rounded-xl font-bold text-sm transition">
                        Explore Wholesome Recipes &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
