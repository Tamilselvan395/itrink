@extends('layouts.storefront')

@section('title', 'My Orders — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}" class="hover:text-[#538311]">My Account</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">Orders</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
            {{-- Sidebar Nav --}}
            @include('account.partials.sidebar')

            {{-- Main Content --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h1 class="text-2xl font-bold text-gray-900 mb-6">Order History</h1>

                    @if($orders->count() > 0)
                        <div class="space-y-4">
                            @foreach($orders as $order)
                                <div class="border border-gray-200 rounded-xl p-5 hover:border-[#538311] transition">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-3">
                                        <div>
                                            <span class="text-sm font-semibold text-gray-500">Order ID:</span>
                                            <span class="font-bold text-gray-900 ml-1">{{ $order->order_number }}</span>
                                            <p class="text-xs text-gray-400 mt-0.5">Placed on {{ $order->placed_at ? $order->placed_at->format('d M Y, h:i A') : $order->created_at->format('d M Y') }}</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($order->status === 'delivered') bg-green-100 text-green-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @elseif($order->status === 'shipped') bg-blue-100 text-blue-800
                                                @else bg-amber-100 text-amber-800 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                            <span class="text-base font-bold text-[#543b1d]">
                                                ₹{{ number_format($order->total_amount, 2) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="text-xs text-gray-500">
                                            <span>Payment: <strong>{{ strtoupper($order->payment_method) }}</strong></span> &bull;
                                            <span>Payment Status: <strong class="capitalize">{{ $order->payment_status }}</strong></span>
                                            @if($order->tracking_number)
                                                <div class="mt-1 text-gray-700">Courier: <strong>{{ $order->shipping_courier }}</strong> (Track: <span class="font-mono">{{ $order->tracking_number }}</span>)</div>
                                            @endif
                                        </div>
                                        <a href="{{ route('account.orders.show', $order) }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#538311]/10 hover:bg-[#538311] text-[#538311] hover:text-white rounded-xl text-xs font-bold transition">
                                            View Order Details &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <span class="text-5xl block mb-3">📦</span>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">No Orders Yet</h3>
                            <p class="text-gray-500 text-sm mb-6">You haven't made any purchases yet. Your nutrition journey starts here!</p>
                            <a href="{{ route('products.index') }}" class="px-6 py-2.5 bg-[#538311] hover:bg-[#436b0d] text-white rounded-xl text-sm font-semibold transition">
                                Shop Traditional Health Mix
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
