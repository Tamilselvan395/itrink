@extends('layouts.storefront')

@section('title', 'My Account — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">My Account</span>
        </div>

        {{-- Account Header --}}
        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-[#538311]/10 text-[#538311] flex items-center justify-center text-2xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Hello, {{ $user->name }}!</h1>
                    <p class="text-sm text-gray-500">{{ $user->email }} @if($user->phone) &bull; {{ $user->phone }} @endif</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-red-200 text-red-600 rounded-xl hover:bg-red-50 text-sm font-medium transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
            {{-- Sidebar Nav — horizontal scroll tabs on mobile --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-2 sm:p-4 shadow-sm border border-gray-100 flex lg:flex-col gap-1 overflow-x-auto no-scrollbar">
                    <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl font-semibold text-sm bg-[#538311] text-white whitespace-nowrap shrink-0">
                        <i class="fa-solid fa-house text-sm shrink-0"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('account.orders') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl font-semibold text-sm text-gray-700 hover:bg-[#f6faee] hover:text-[#538311] transition whitespace-nowrap shrink-0">
                        <i class="fa-solid fa-box text-sm shrink-0"></i>
                        My Orders
                    </a>
                    <a href="{{ route('account.addresses') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl font-semibold text-sm text-gray-700 hover:bg-[#f6faee] hover:text-[#538311] transition whitespace-nowrap shrink-0">
                        <i class="fa-solid fa-location-dot text-sm shrink-0"></i>
                        Addresses
                    </a>
                    <a href="{{ route('account.profile') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl font-semibold text-sm text-gray-700 hover:bg-[#f6faee] hover:text-[#538311] transition whitespace-nowrap shrink-0">
                        <i class="fa-solid fa-gear text-sm shrink-0"></i>
                        Profile Settings
                    </a>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="lg:col-span-3 space-y-8">
                {{-- Quick Stat Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $user->orders()->count() }}</p>
                        </div>
                        <span class="text-3xl text-[#538311]">🛍️</span>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Saved Addresses</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $user->customerAddresses()->count() }}</p>
                        </div>
                        <span class="text-3xl text-[#543b1d]">🏡</span>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Active Cart</p>
                            <p class="text-2xl font-bold text-[#538311] mt-1">{{ $user->cartItems()->sum('quantity') }} items</p>
                        </div>
                        <a href="{{ route('cart.index') }}" class="text-xs text-[#538311] underline font-medium">View</a>
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
                        <a href="{{ route('account.orders') }}" class="text-sm font-semibold text-[#538311] hover:underline">View All &rarr;</a>
                    </div>

                    @if($recentOrders->count() > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach($recentOrders as $order)
                                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-3">
                                            <span class="font-bold text-gray-900">{{ $order->order_number }}</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold
                                                @if($order->status === 'delivered') bg-green-100 text-green-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-amber-100 text-amber-800 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Placed on {{ $order->placed_at ? $order->placed_at->format('M d, Y') : $order->created_at->format('M d, Y') }} &bull; {{ $order->currency }} {{ number_format($order->total_amount, 2) }}</p>
                                    </div>
                                    <a href="{{ route('account.orders.show', $order) }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-200 text-sm font-medium rounded-xl text-gray-700 hover:border-[#538311] hover:text-[#538311] transition">
                                        View Details
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-sm">You haven't placed any orders yet.</p>
                            <a href="{{ route('products.index') }}" class="inline-block mt-4 px-6 py-2.5 bg-[#538311] hover:bg-[#436b0d] text-white rounded-xl text-sm font-semibold transition">
                                Explore Products
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
