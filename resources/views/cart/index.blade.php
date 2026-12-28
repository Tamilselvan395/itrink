@extends('layouts.storefront')

@section('title', 'Shopping Cart — Health Mix')
@section('meta_description', 'Review your selected Health Mix items, apply discount coupons, and proceed to secure checkout.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    
    <div class="mb-8">
        <h1 class="font-serif-display text-3xl sm:text-4xl font-bold text-stone-900 tracking-tight">Shopping Bag</h1>
        <p class="text-stone-500 text-xs sm:text-sm mt-1">Review your selected items before proceeding to secure payment.</p>
    </div>

    @if(empty($cartTotals['items']) || $cartTotals['items']->isEmpty())
        <div class="bg-white rounded-3xl border border-stone-200/80 p-12 text-center max-w-lg mx-auto shadow-sm">
            <div class="w-20 h-20 rounded-full bg-[#f6faee] border border-stone-200 flex items-center justify-center text-4xl mx-auto mb-4">
                🥣
            </div>
            <h2 class="text-xl font-bold text-stone-900 font-serif-display">Your shopping bag is empty</h2>
            <p class="text-xs text-stone-500 mt-2 leading-relaxed">Looks like you haven't added any Health Mix products to your bag yet.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#538311] hover:bg-[#436b0d] text-white text-xs font-semibold shadow transition-all">
                Continue Shopping &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Items Table (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 shadow-sm divide-y divide-stone-100">
                @foreach($cartTotals['items'] as $item)
                    <div class="py-6 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->product->images->first()?->image_url ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=150&q=80' }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="w-20 h-20 rounded-2xl object-cover bg-stone-100 border border-stone-200/60 shrink-0">
                            <div>
                                <h3 class="text-base font-bold text-stone-900 leading-snug">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-[#538311] transition-colors">
                                        {{ $item->product->name }}
                                    </a>
                                </h3>
                                @if($item->variant)
                                    <p class="text-xs text-stone-500 mt-0.5 font-medium">{{ $item->variant->name }}</p>
                                @endif
                                <p class="text-xs text-stone-400 mt-1">Unit Price: ₹{{ number_format($item->unit_price, 2) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                            <!-- Quantity Form -->
                            <div class="flex items-center border border-stone-300 rounded-xl bg-white overflow-hidden shadow-sm">
                                <form action="{{ route('cart.update') }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                    <button type="submit" class="px-3 py-1.5 text-xs text-stone-600 hover:bg-stone-100 font-bold">-</button>
                                </form>
                                <span class="px-3 text-xs font-bold text-stone-900">{{ $item->quantity }}</span>
                                <form action="{{ route('cart.update') }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button type="submit" class="px-3 py-1.5 text-xs text-stone-600 hover:bg-stone-100 font-bold">+</button>
                                </form>
                            </div>

                            <!-- Subtotal -->
                            <div class="text-right min-w-[80px]">
                                <span class="text-base font-bold text-stone-900">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>

                            <!-- Delete Form -->
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-stone-400 hover:text-rose-600 p-1.5" title="Remove Item">
                                    <i class="fa-solid fa-trash-can text-base"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 shadow-sm space-y-6">
                <h2 class="text-lg font-bold text-stone-900 font-serif-display pb-3 border-b border-stone-100">Order Summary</h2>

                <!-- Coupon Form -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Promotional Coupon:</label>
                    @if(!empty($cartTotals['coupon_code']))
                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#538311]/10 border border-[#538311]/30 text-xs">
                            <span class="font-bold text-[#538311]">✓ {{ $cartTotals['coupon_code'] }} Applied</span>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 font-bold hover:underline">Remove</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" 
                                   name="code" 
                                   placeholder="Try HEALTH10" 
                                   class="w-full text-xs px-3 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition-colors shrink-0">
                                Apply
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Price Breakdown -->
                <div class="space-y-3 text-xs border-t border-stone-100 pt-4">
                    <div class="flex justify-between text-stone-600">
                        <span>Items Subtotal</span>
                        <span class="font-bold text-stone-900">₹{{ number_format($cartTotals['subtotal'], 2) }}</span>
                    </div>

                    @if($cartTotals['discount'] > 0)
                        <div class="flex justify-between text-[#538311] font-medium">
                            <span>Discount</span>
                            <span class="font-bold">-₹{{ number_format($cartTotals['discount'], 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-stone-600">
                        <span>Delivery Fee</span>
                        @if($cartTotals['shipping'] == 0)
                            <span class="text-[#538311] font-bold">FREE</span>
                        @else
                            <span class="font-bold text-stone-900">₹{{ number_format($cartTotals['shipping'], 2) }}</span>
                        @endif
                    </div>

                    <div class="border-t border-stone-200/80 pt-3 flex justify-between text-base font-extrabold text-stone-900">
                        <span>Grand Total</span>
                        <span class="text-xl font-bold text-[#543b1d]">₹{{ number_format($cartTotals['total'], 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" 
                   class="block w-full text-center py-4 rounded-xl bg-[#538311] hover:bg-[#436b0d] text-white text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    Proceed to Checkout &rarr;
                </a>

                <div class="text-center">
                    <a href="{{ route('products.index') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-800 underline">
                        &larr; Continue Shopping
                    </a>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection
