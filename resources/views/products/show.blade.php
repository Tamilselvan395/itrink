@extends('layouts.storefront')

@section('title', $product->seo_title ?? ($product->name . ' — Health Mix'))
@section('meta_description', $product->seo_description ?? $product->short_description)

@push('styles')
<!-- Structured Data (JSON-LD) for Google Rich Snippets -->
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org/",
  "{{ '@type' }}": "Product",
  "name": "{{ $product->name }}",
  "image": {!! json_encode($product->images->pluck('image_url')) !!},
  "description": "{{ $product->short_description }}",
  "sku": "{{ $product->sku }}",
  "offers": {
    "{{ '@type' }}": "Offer",
    "url": "{{ url()->current() }}",
    "priceCurrency": "INR",
    "price": "{{ $product->price }}",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition"
  }
}
</script>
@endpush

@section('content')
@php
    $activeVariants = $product->variants->where('is_active', true)->values();
    $defaultVariant = $activeVariants->firstWhere('is_default', true) ?? $activeVariants->first();
    $fallbackImage = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';

    $variantsJson = $activeVariants->map(function ($v) use ($product, $fallbackImage) {
        $vImg = $product->images->firstWhere('product_variant_id', $v->id)
            ?? $product->images->firstWhere('product_variant_id', null)
            ?? $product->images->first();

        return [
            'id' => $v->id,
            'name' => $v->name,
            'price' => (float) $v->price,
            'compare_at_price' => (float) ($v->compare_at_price ?? 0),
            'stock_quantity' => (int) $v->stock_quantity,
            'thumb' => $vImg?->image_url ?? $fallbackImage,
        ];
    })->values();

    $imagesJson = $product->images->map(fn ($img) => [
        'id' => $img->id,
        'product_variant_id' => $img->product_variant_id,
        'url' => $img->image_url,
        'alt_text' => $img->alt_text ?: $product->name,
    ])->values();

    $initialVariantId = $defaultVariant?->id;
    $initialImage = ($initialVariantId ? $product->images->firstWhere('product_variant_id', $initialVariantId)?->image_url : null)
        ?? $product->images->first()?->image_url
        ?? $fallbackImage;

    $cartTotals = app(\App\Services\CartService::class)->getTotals();
    $initialCartQuantities = [];
    foreach ($cartTotals['items'] as $cItem) {
        if ((int) $cItem->product_id === (int) $product->id) {
            $key = $cItem->product_variant_id ? (string) $cItem->product_variant_id : 'base';
            $initialCartQuantities[$key] = (int) $cItem->quantity;
        }
    }
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16"
     @cart-updated.window="syncCartFromEvent($event.detail)"
     x-data="{
         variants: @js($variantsJson),
         allImages: @js($imagesJson),
         fallbackImage: @js($fallbackImage),
         selectedVariantId: @js($initialVariantId),
         activePrice: {{ $defaultVariant ? (float) $defaultVariant->price : (float) $product->price }},
         activeComparePrice: {{ $defaultVariant ? (float) ($defaultVariant->compare_at_price ?? 0) : (float) ($product->compare_at_price ?? 0) }},
         activeStock: {{ $defaultVariant ? (int) $defaultVariant->stock_quantity : (int) $product->stock_quantity }},
         cartQuantities: @js((object) $initialCartQuantities),
         updatingCart: false,
         activeImage: @js($initialImage),
         activeTab: 'ingredients',
         get activeVariantKey() {
             return this.selectedVariantId ? String(this.selectedVariantId) : 'base';
         },
         get currentVariantCartQty() {
             return Number(this.cartQuantities[this.activeVariantKey] || 0);
         },
         get visibleImages() {
             if (!this.selectedVariantId) return this.allImages;
             const specific = this.allImages.filter(i => i.product_variant_id === this.selectedVariantId);
             const shared = this.allImages.filter(i => i.product_variant_id === null);
             const combined = [...specific, ...shared];
             return combined.length ? combined : this.allImages;
         },
         selectVariant(v) {
             this.selectedVariantId = v.id;
             this.activePrice = v.price;
             this.activeComparePrice = v.compare_at_price;
             this.activeStock = v.stock_quantity;
             const imgs = this.visibleImages;
             this.activeImage = imgs.length ? imgs[0].url : this.fallbackImage;
         },
         syncCartFromEvent(detail) {
             const items = detail?.cart?.items;
             if (!Array.isArray(items)) return;
             const next = {};
             for (const item of items) {
                 if (Number(item.product_id) === {{ (int) $product->id }}) {
                     const k = item.product_variant_id ? String(item.product_variant_id) : 'base';
                     next[k] = Number(item.quantity || 0);
                 }
             }
             this.cartQuantities = next;
         },
         async setVariantQty(newQty, openDrawer = false) {
             if (this.updatingCart) return;
             const clamped = Math.max(0, Math.min(50, Number(newQty || 0)));
             this.updatingCart = true;
             try {
                 const res = await fetch('{{ route('cart.set-quantity') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'Accept': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}'
                     },
                     body: JSON.stringify({
                         product_id: {{ (int) $product->id }},
                         product_variant_id: this.selectedVariantId,
                         quantity: clamped
                     })
                 });
                 const data = await res.json();
                 if (data.success) {
                     this.cartQuantities[this.activeVariantKey] = clamped;
                     $dispatch('cart-updated', { ...data, openDrawer });
                 }
             } finally {
                 this.updatingCart = false;
             }
         }
     }">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-stone-900">Home</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-stone-900">Products</a>
        <span>/</span>
        <span class="text-stone-800 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Main Product Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        
        <!-- Left Column: Gallery (6 cols) -->
        <div class="lg:col-span-6 space-y-4">
            <div class="relative aspect-square rounded-3xl overflow-hidden bg-white border border-stone-200/80 shadow-md">
                <img :src="activeImage" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover transition-all duration-300">
                <span class="absolute top-4 left-4 bg-[#538311] text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                    100% Natural & Organic
                </span>
            </div>

            <!-- Gallery Thumbnails (filtered by active variant image group) -->
            <template x-if="visibleImages.length > 1">
                <div class="flex items-center gap-3 overflow-x-auto pb-1">
                    <template x-for="img in visibleImages" :key="img.id">
                        <button type="button"
                                @click="activeImage = img.url"
                                class="w-20 h-20 rounded-2xl overflow-hidden border-2 transition-all shrink-0 bg-white cursor-pointer"
                                :class="activeImage === img.url ? 'border-[#538311] ring-2 ring-[#538311]/30' : 'border-stone-200 opacity-70 hover:opacity-100'">
                            <img :src="img.url" :alt="img.alt_text" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </template>
        </div>

        <!-- Right Column: Purchasing Details (6 cols) -->
        <div class="lg:col-span-6 space-y-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="flex items-center gap-0.5 text-amber-400 text-xs" aria-label="5 out of 5 stars">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-xs font-bold text-stone-800">4.9 / 5.0</span>
                    <span class="text-xs text-stone-400">(320 customer ratings)</span>
                </div>

                <h1 class="font-serif-display text-3xl sm:text-4xl font-bold text-stone-900 tracking-tight leading-tight">
                    {{ $product->name }}
                </h1>

                <p class="text-stone-600 text-sm mt-3 leading-relaxed">
                    {{ $product->short_description }}
                </p>
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-3 pb-4 border-b border-stone-200">
                <span class="text-3xl sm:text-4xl font-extrabold text-[#538311]">
                    ₹<span x-text="Number(activePrice).toFixed(2)">{{ number_format($product->price, 2) }}</span>
                </span>
                <template x-if="activeComparePrice > activePrice">
                    <span class="text-lg text-stone-400 line-through">
                        ₹<span x-text="Number(activeComparePrice).toFixed(2)"></span>
                    </span>
                </template>
                <span class="text-xs font-semibold text-[#538311] bg-[#538311]/15 px-2 py-0.5 rounded-md">
                    Inclusive of all taxes
                </span>
            </div>

            <!-- Form -->
            <form action="{{ route('cart.add') }}"
                  method="POST"
                  class="space-y-5">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="product_variant_id" :value="selectedVariantId ?? ''">
                <input type="hidden" name="quantity" :value="Math.max(1, currentVariantCartQty)">

                <!-- Pack Size / Variant Selector -->
                <template x-if="variants.length > 0">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">
                            Select Pack Size:
                        </label>
                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="v in variants" :key="v.id">
                                <button
                                    type="button"
                                    @click="selectVariant(v)"
                                    class="px-4 py-2.5 rounded-xl border-2 text-left transition-all cursor-pointer flex items-center gap-2.5"
                                    :class="selectedVariantId === v.id
                                        ? 'border-[#538311] bg-[#538311]/10 text-stone-900 shadow-sm'
                                        : 'border-stone-200 bg-white text-stone-700 hover:border-stone-300'"
                                >
                                    <img :src="v.thumb" :alt="v.name" class="w-8 h-8 rounded-lg object-cover border border-stone-200 shrink-0">
                                    <div>
                                        <div class="text-xs font-bold leading-tight" x-text="v.name"></div>
                                        <div class="text-[11px] font-semibold text-[#538311]" x-text="'₹' + Number(v.price).toFixed(0)"></div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Stock Status -->
                <div class="text-xs">
                    <template x-if="activeStock > 0">
                        <span class="text-[#538311] font-semibold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#538311]/100 animate-pulse"></span>
                            In Stock & Ready to Ship
                        </span>
                    </template>
                    <template x-if="activeStock <= 0">
                        <span class="text-rose-700 font-semibold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            Currently Out of Stock
                        </span>
                    </template>
                </div>

                <!-- CTA Buttons: Add to Cart -> turns into - qty + once added -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div x-show="currentVariantCartQty === 0">
                        <button type="button"
                                @click="setVariantQty(1, true)"
                                :disabled="updatingCart || activeStock <= 0"
                                class="w-full py-4 rounded-xl bg-[#538311] hover:bg-[#436b0d] text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group cursor-pointer disabled:opacity-60">
                            <i class="fa-solid fa-bag-shopping transition-transform group-hover:scale-110"></i>
                            <span x-text="updatingCart ? 'Adding...' : 'Add to Cart'">Add to Cart</span>
                        </button>
                    </div>

                    <div x-show="currentVariantCartQty > 0"
                         x-cloak
                         class="w-full h-[54px] rounded-xl bg-[#538311] text-white font-bold shadow-md flex items-center justify-between px-3">
                        <button type="button"
                                @click="setVariantQty(currentVariantCartQty - 1)"
                                :disabled="updatingCart"
                                class="w-10 h-10 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center text-lg font-bold transition-colors cursor-pointer disabled:opacity-50"
                                aria-label="Decrease quantity">
                            &minus;
                        </button>
                        <span class="text-base font-extrabold" x-text="currentVariantCartQty"></span>
                        <button type="button"
                                @click="setVariantQty(currentVariantCartQty + 1)"
                                :disabled="updatingCart"
                                class="w-10 h-10 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center text-lg font-bold transition-colors cursor-pointer disabled:opacity-50"
                                aria-label="Increase quantity">
                            +
                        </button>
                    </div>

                    <button type="submit" 
                            name="action" 
                            value="buy_now" 
                            class="w-full py-4 rounded-xl bg-[#543b1d] hover:bg-[#3f2b15] text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-bolt text-amber-300"></i>
                        <span>Buy It Now</span>
                    </button>
                </div>
            </form>

            <!-- Delivery Guarantees -->
            <div class="bg-stone-50 rounded-2xl border border-stone-200/80 p-4 space-y-2.5 text-xs text-stone-600">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-truck-fast text-[#538311] w-4 text-center shrink-0"></i>
                    <span>Free shipping on all orders above ₹499 across India.</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-shield-halved text-[#538311] w-4 text-center shrink-0"></i>
                    <span>100% Genuine Natural Product backed by 7-day easy replacement.</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <i class="fa-regular fa-credit-card text-[#538311] w-4 text-center shrink-0"></i>
                    <span>Cash on Delivery (COD) &amp; Instant UPI / Card options available.</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabbed Detailed Specifications -->
    <div class="mt-20 bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-10 shadow-sm">
        <div class="flex items-center gap-6 border-b border-stone-200 pb-4 overflow-x-auto text-sm font-semibold">
            <button type="button" 
                    @click="activeTab = 'ingredients'"
                    class="pb-2 transition-colors relative"
                    :class="activeTab === 'ingredients' ? 'text-[#538311] border-b-2 border-[#538311] font-bold' : 'text-stone-500 hover:text-stone-800'">
                Ingredients & Benefits
            </button>
            <button type="button" 
                    @click="activeTab = 'nutrition'"
                    class="pb-2 transition-colors relative"
                    :class="activeTab === 'nutrition' ? 'text-[#538311] border-b-2 border-[#538311] font-bold' : 'text-stone-500 hover:text-stone-800'">
                Nutritional Facts
            </button>
            <button type="button" 
                    @click="activeTab = 'how_to_use'"
                    class="pb-2 transition-colors relative"
                    :class="activeTab === 'how_to_use' ? 'text-[#538311] border-b-2 border-[#538311] font-bold' : 'text-stone-500 hover:text-stone-800'">
                How to Prepare
            </button>
        </div>

        <div class="pt-6">
            <!-- Ingredients Tab -->
            <div x-show="activeTab === 'ingredients'" class="space-y-6">
                <div>
                    <h3 class="text-base font-bold text-stone-900 mb-2">Ancestral Ingredients List:</h3>
                    <p class="text-sm text-stone-700 leading-relaxed bg-[#f6faee] p-5 rounded-2xl border border-stone-200/60">
                        {{ $product->ingredients }}
                    </p>
                </div>

                @if(!empty($product->benefits))
                    <div>
                        <h3 class="text-base font-bold text-stone-900 mb-3">Key Health Benefits:</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($product->benefits as $benefit)
                                <div class="flex items-center gap-2.5 text-xs text-stone-800 bg-stone-50 p-3 rounded-xl border border-stone-100">
                                    <i class="fa-solid fa-check text-[#538311] shrink-0"></i>
                                    <span>{{ is_array($benefit) ? ($benefit['benefit'] ?? '') : $benefit }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Nutrition Tab -->
            <div x-show="activeTab === 'nutrition'" x-cloak class="space-y-4">
                <h3 class="text-base font-bold text-stone-900 mb-2">Nutritional Values (Approx. per 100g serving):</h3>
                @if(!empty($product->nutritional_info))
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border border-stone-200 rounded-2xl overflow-hidden">
                            <thead class="bg-[#f5f7ed] text-stone-800 uppercase font-bold">
                                <tr>
                                    <th class="p-3.5">Parameter</th>
                                    <th class="p-3.5">Per 100g Serving</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach($product->nutritional_info as $key => $val)
                                    <tr class="hover:bg-stone-50">
                                        <td class="p-3.5 font-medium text-stone-700">{{ $key }}</td>
                                        <td class="p-3.5 font-bold text-stone-900">{{ $val }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- How to Prepare Tab -->
            <div x-show="activeTab === 'how_to_use'" x-cloak class="space-y-4">
                <h3 class="text-base font-bold text-stone-900 mb-2">Cooking & Serving Instructions:</h3>
                <div class="text-sm text-stone-700 leading-relaxed bg-[#f6faee] p-5 rounded-2xl border border-stone-200/60 whitespace-pre-line">
                    {{ $product->how_to_use }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

