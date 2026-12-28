@extends('layouts.storefront')

@section('title', 'Our Products — Health Mix Sprouted Grains & Wellness Blends')
@section('meta_description', 'Browse our 100% natural, artisanal sprouted health mix powders, milled without preservatives or refined sugars.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    
    <!-- Breadcrumb & Header -->
    <div class="mb-10 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">Artisanal Pantry</span>
        <h1 class="font-serif-display text-4xl sm:text-5xl font-bold text-stone-900 mt-3 tracking-tight">Our Products</h1>
        <p class="text-stone-600 text-sm sm:text-base mt-2">Pure ancestral nourishment stone-milled from 18 sprouted organic grains, pulses, and nuts.</p>
    </div>

    <!-- Filters & Sorting Bar -->
    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 mb-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 shadow-sm">
        <div class="text-xs text-stone-500">
            Showing <span class="font-bold text-stone-800">{{ $products->total() }}</span> {{ Str::plural('product', $products->total()) }}
        </div>

        <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <input type="text" 
                   name="q" 
                   value="{{ request('q') }}" 
                   placeholder="Search products..." 
                   class="w-full sm:w-auto px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
            
            <select name="sort" 
                    onchange="this.form.submit()" 
                    class="w-full sm:w-auto px-3.5 py-2.5 text-sm rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#538311]">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($products as $prod)
            @php
                $itemInCart = ($cartTotals['items'] ?? collect())->firstWhere('product_id', $prod->id);
                $initialQty = $itemInCart ? (int) $itemInCart->quantity : 0;
            @endphp
            <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group"
                 x-data="{
                     qty: {{ $initialQty }},
                     loading: false,
                     async updateQty(newQty) {
                         if (this.loading) return;
                         this.loading = true;
                         const targetQty = Math.max(0, newQty);
                         const prevQty = this.qty;
                         this.qty = targetQty;
                         try {
                             const res = await fetch('{{ route('cart.set-quantity') }}', {
                                 method: 'POST',
                                 headers: {
                                     'Content-Type': 'application/json',
                                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                     'Accept': 'application/json'
                                 },
                                 body: JSON.stringify({
                                     product_id: {{ $prod->id }},
                                     quantity: targetQty
                                 })
                             });
                             const data = await res.json();
                             if (data.success) {
                                 this.qty = data.quantity;
                                 $dispatch('cart-updated', data);
                             } else {
                                 this.qty = prevQty;
                             }
                         } catch (err) {
                             this.qty = prevQty;
                         } finally {
                             this.loading = false;
                         }
                     }
                 }">
                
                <!-- Image Container with Floating Badges & Quick-Add Stepper -->
                <div class="relative aspect-square overflow-hidden bg-stone-100">
                    <a href="{{ route('products.show', $prod->slug) }}" class="block w-full h-full">
                        <img src="{{ $prod->images->first()?->image_url ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80' }}" 
                             alt="{{ $prod->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>
                    
                    @if($prod->discount_percentage)
                        <span class="absolute top-4 left-4 bg-gradient-to-r from-[#543b1d] to-[#6d4b25] text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm pointer-events-none">
                            {{ $prod->discount_percentage }}% OFF
                        </span>
                    @endif

                    <!-- Quick Add Stepper Over the Bottom-Right of the Image -->
                    <div class="absolute bottom-3 right-3 z-10">
                        <!-- Initial State: [ADD] button -->
                        <div x-show="qty <= 0" x-cloak>
                            <button type="button" 
                                    @click.prevent.stop="updateQty(1)"
                                    :disabled="loading"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/95 hover:bg-white text-[#538311] hover:text-[#436b0d] font-bold text-xs uppercase tracking-wider shadow-md hover:shadow-lg hover:scale-105 active:scale-95 transition-all cursor-pointer backdrop-blur-md border border-[#538311]/20">
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span>Add</span>
                            </button>
                        </div>

                        <!-- Active State: [-  qty  +] Stepper -->
                        <div x-show="qty > 0" x-cloak>
                            <div class="inline-flex items-center rounded-full bg-gradient-to-r from-[#538311] via-[#5c9213] to-[#6da816] text-white shadow-lg overflow-hidden p-0.5 backdrop-blur-md">
                                <button type="button" 
                                        @click.prevent.stop="updateQty(qty - 1)"
                                        :disabled="loading"
                                        class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-black/15 active:scale-90 transition-all cursor-pointer text-white"
                                        aria-label="Decrease quantity">
                                    <i class="fa-solid fa-minus text-[11px]"></i>
                                </button>
                                
                                <span class="w-7 text-center font-bold text-xs text-white" x-text="qty"></span>
                                
                                <button type="button" 
                                        @click.prevent.stop="updateQty(qty + 1)"
                                        :disabled="loading"
                                        class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-black/15 active:scale-90 transition-all cursor-pointer text-white"
                                        aria-label="Increase quantity">
                                    <i class="fa-solid fa-plus text-[11px]"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 text-xs text-amber-500 mb-2">
                            <span class="flex items-center gap-0.5 text-amber-500 text-xs">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </span>
                            <span class="text-stone-400 font-semibold">(4.9)</span>
                        </div>

                        <h2 class="text-xl font-bold text-stone-900 leading-snug group-hover:text-[#538311] transition-colors">
                            <a href="{{ route('products.show', $prod->slug) }}">{{ $prod->name }}</a>
                        </h2>

                        <p class="text-xs text-stone-600 mt-2 line-clamp-2 leading-relaxed">
                            {{ $prod->short_description }}
                        </p>
                    </div>

                    <div class="pt-6 mt-4 space-y-4">
                        <div class="flex items-baseline justify-between">
                            <div class="flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-[#538311]">₹{{ number_format($prod->price, 2) }}</span>
                                @if($prod->compare_at_price > $prod->price)
                                    <span class="text-xs text-stone-400 line-through">₹{{ number_format($prod->compare_at_price, 2) }}</span>
                                @endif
                            </div>
                            <span class="text-[11px] font-semibold text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">In Stock</span>
                        </div>

                        <a href="{{ route('products.show', $prod->slug) }}" class="w-full block text-center py-2.5 rounded-xl bg-stone-100 hover:bg-[#538311] hover:text-white text-xs font-semibold text-stone-700 transition-all shadow-sm">
                            View Details &amp; Ingredients &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <p class="text-base font-semibold text-stone-700">No products match your search.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block text-xs font-bold text-[#538311] underline">View All Products</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
