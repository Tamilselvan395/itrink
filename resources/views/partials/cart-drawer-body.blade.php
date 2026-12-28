<!-- Free Shipping Progress -->
@php
    $threshold = (float) \App\Models\Setting::get('free_shipping_threshold', 499);
    $subtotal = $cartTotals['subtotal'] ?? 0;
    $remaining = max(0, $threshold - $subtotal);
    $percentage = min(100, $threshold > 0 ? ($subtotal / $threshold) * 100 : 100);
@endphp
<div class="bg-[#538311]/10 px-6 py-3 text-xs text-stone-700 shrink-0">
    @if($remaining > 0)
        <p class="font-medium">Add <span class="font-bold text-[#538311]">₹{{ number_format($remaining, 2) }}</span> more to unlock <span class="font-bold text-[#538311]">FREE Delivery!</span></p>
    @else
        <p class="font-bold text-[#538311] flex items-center gap-1.5">
            <i class="fa-solid fa-circle-check text-[#538311]"></i>
            You have unlocked FREE Express Delivery!
        </p>
    @endif
    <div class="w-full bg-stone-200 h-1.5 rounded-full mt-2 overflow-hidden">
        <div class="bg-gradient-to-r from-[#538311] to-[#6da816] h-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
    </div>
</div>

<!-- Cart Items List -->
<div class="flex-1 overflow-y-auto px-6 py-4 divide-y divide-stone-100">
    @if(empty($cartTotals['items']) || $cartTotals['items']->isEmpty())
        <div class="h-full flex flex-col items-center justify-center text-center py-12">
            <div class="w-16 h-16 rounded-full bg-[#538311]/10 text-[#538311] flex items-center justify-center mb-4">
                <i class="fa-solid fa-bag-shopping text-2xl"></i>
            </div>
            <h3 class="text-base font-semibold text-stone-800">Your bag is empty</h3>
            <p class="text-xs text-stone-500 mt-1 max-w-xs">Discover our traditional sprouted blend and nourish your body naturally.</p>
            <a href="{{ route('products.index') }}" @click="cartDrawerOpen = false" class="mt-5 inline-flex items-center px-5 py-2.5 rounded-full text-xs font-semibold bg-gradient-to-r from-[#538311] to-[#6da816] hover:from-[#436b0d] hover:to-[#538311] text-white shadow-sm hover:shadow transition-all">
                Explore Products &rarr;
            </a>
        </div>
    @else
        @foreach($cartTotals['items'] as $item)
            <div class="py-4 flex gap-4">
                <img src="{{ $item->product->images->first()?->image_url ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=150&q=80' }}" 
                     alt="{{ $item->product->name }}" 
                     class="w-16 h-16 rounded-xl object-cover bg-stone-100 shrink-0 border border-stone-200/50">
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-stone-900 leading-snug">{{ $item->product->name }}</h4>
                    @if($item->variant)
                        <p class="text-xs text-stone-500 mt-0.5">{{ $item->variant->name }}</p>
                    @endif
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center border border-stone-300 rounded-lg overflow-hidden bg-white">
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                <button type="submit" class="px-2.5 py-1 text-xs text-stone-600 hover:bg-stone-100 transition-colors">-</button>
                            </form>
                            <span class="px-2.5 text-xs font-semibold text-stone-800">{{ $item->quantity }}</span>
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                <button type="submit" class="px-2.5 py-1 text-xs text-stone-600 hover:bg-stone-100 transition-colors">+</button>
                            </form>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-bold text-stone-900">₹{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    </div>
                </div>
                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-stone-400 hover:text-rose-600 p-1" title="Remove Item">
                        <i class="fa-regular fa-trash-can text-sm"></i>
                    </button>
                </form>
            </div>
        @endforeach
    @endif
</div>

<!-- Drawer Footer -->
@if(!empty($cartTotals['items']) && $cartTotals['items']->isNotEmpty())
    <div class="border-t border-stone-200 px-6 py-5 bg-[#f6faee] space-y-3 shrink-0">
        <div class="flex justify-between text-xs text-stone-600">
            <span>Subtotal</span>
            <span class="font-medium text-stone-900">₹{{ number_format($cartTotals['subtotal'], 2) }}</span>
        </div>
        @if($cartTotals['discount'] > 0)
            <div class="flex justify-between text-xs text-[#538311] font-medium">
                <span>Discount ({{ $cartTotals['coupon_code'] }})</span>
                <span>-₹{{ number_format($cartTotals['discount'], 2) }}</span>
            </div>
        @endif
        <div class="flex justify-between text-xs text-stone-600">
            <span>Estimated Shipping</span>
            @if($cartTotals['shipping'] == 0)
                <span class="text-[#538311] font-semibold">FREE</span>
            @else
                <span class="font-medium text-stone-900">₹{{ number_format($cartTotals['shipping'], 2) }}</span>
            @endif
        </div>
        <div class="border-t border-stone-200/80 pt-2 flex justify-between text-base font-bold text-stone-900">
            <span>Estimated Total</span>
            <span class="text-[#538311]">₹{{ number_format($cartTotals['total'], 2) }}</span>
        </div>
        <p class="text-[11px] text-stone-500">Taxes calculated at checkout. Free shipping on all orders above ₹499.</p>

        <div class="grid grid-cols-2 gap-2 pt-2">
            <a href="{{ route('cart.index') }}" class="w-full text-center py-3 rounded-xl bg-stone-100 hover:bg-stone-200 font-semibold text-stone-700 text-xs transition-colors">
                View Bag
            </a>
            <a href="{{ route('checkout.index') }}" class="w-full text-center py-3 rounded-xl bg-gradient-to-r from-[#538311] to-[#6da816] hover:from-[#436b0d] hover:to-[#538311] font-semibold text-white text-xs shadow-md hover:shadow-lg hover:shadow-[#538311]/20 transition-all">
                Checkout &rarr;
            </a>
        </div>
    </div>
@endif
