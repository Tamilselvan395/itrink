@extends('layouts.storefront')

@section('title', 'Health Mix — Traditional 18 Sprouted Grains & Nut Powder | 100% Natural')
@section('meta_description', 'Wholesome artisanal Health Mix crafted from 18 sprouted grains, millets, pulses, and roasted dry fruits. Free from preservatives, artificial colors, and added sugar.')

@section('content')

<!-- ========================================================================= -->
<!-- SECTION B: HERO BANNER (Responsive Art-Directed Banner Image with Optional Link) -->
<!-- ========================================================================= -->
@if($banners->isNotEmpty())
    @php $hero = $banners->first(); @endphp
    <section class="relative w-full overflow-hidden bg-stone-100">
        @if($hero->cta_url)
            <a href="{{ $hero->cta_url }}" class="block relative w-full group cursor-pointer" title="View Offer">
                <picture class="block w-full">
                    <!-- Mobile Image (loaded on viewport < 768px) -->
                    <source media="(max-width: 767px)" srcset="{{ $hero->mobile_image_url }}">
                    <!-- Desktop Image (loaded on viewport >= 768px) -->
                    <source media="(min-width: 768px)" srcset="{{ $hero->desktop_image_url }}">
                    <!-- Fallback / Desktop Image -->
                    <img src="{{ $hero->desktop_image_url }}" 
                         alt="Health Mix Banner" 
                         class="w-full h-auto max-h-[640px] object-cover object-center block" 
                         loading="eager" 
                         fetchpriority="high">
                </picture>
            </a>
        @else
            <div class="block relative w-full">
                <picture class="block w-full">
                    <!-- Mobile Image (loaded on viewport < 768px) -->
                    <source media="(max-width: 767px)" srcset="{{ $hero->mobile_image_url }}">
                    <!-- Desktop Image (loaded on viewport >= 768px) -->
                    <source media="(min-width: 768px)" srcset="{{ $hero->desktop_image_url }}">
                    <!-- Fallback / Desktop Image -->
                    <img src="{{ $hero->desktop_image_url }}" 
                         alt="Health Mix Banner" 
                         class="w-full h-auto max-h-[640px] object-cover object-center block" 
                         loading="eager" 
                         fetchpriority="high">
                </picture>
            </div>
        @endif
    </section>
@endif


<!-- ========================================================================= -->
<!-- SECTION C: OUR PRODUCTS — QUICK PRODUCTS SECTION (Single Product Focus)   -->
<!-- ========================================================================= -->
@if($product)
    @php
        $homeVariants = $product->variants->where('is_active', true)->values();
        $homeDefaultVariant = $homeVariants->firstWhere('is_default', true) ?? $homeVariants->first();
        $homeFallbackImage = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';

        $homeVariantsJson = $homeVariants->map(function ($v) use ($product, $homeFallbackImage) {
            $vImg = $product->images->firstWhere('product_variant_id', $v->id)
                ?? $product->images->firstWhere('product_variant_id', null)
                ?? $product->images->first();

            return [
                'id' => $v->id,
                'name' => $v->name,
                'price' => (float) $v->price,
                'compare_at_price' => (float) ($v->compare_at_price ?? 0),
                'stock_quantity' => (int) $v->stock_quantity,
                'thumb' => $vImg?->image_url ?? $homeFallbackImage,
            ];
        })->values();

        $homeImagesJson = $product->images->map(fn ($img) => [
            'id' => $img->id,
            'product_variant_id' => $img->product_variant_id,
            'url' => $img->image_url,
            'alt_text' => $img->alt_text ?: $product->name,
        ])->values();

        $homeInitialVariantId = $homeDefaultVariant?->id;
        $homeInitialImage = ($homeInitialVariantId ? $product->images->firstWhere('product_variant_id', $homeInitialVariantId)?->image_url : null)
            ?? $product->images->first()?->image_url
            ?? $homeFallbackImage;

        $homeCartTotals = app(\App\Services\CartService::class)->getTotals();
        $homeInitialCartQuantities = [];
        foreach ($homeCartTotals['items'] as $cItem) {
            if ((int) $cItem->product_id === (int) $product->id) {
                $key = $cItem->product_variant_id ? (string) $cItem->product_variant_id : 'base';
                $homeInitialCartQuantities[$key] = (int) $cItem->quantity;
            }
        }
    @endphp
    <section id="our-product" class="py-10 sm:py-12 lg:py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
             @cart-updated.window="syncCartFromEvent($event.detail)"
             x-data="{
                 variants: @js($homeVariantsJson),
                 allImages: @js($homeImagesJson),
                 fallbackImage: @js($homeFallbackImage),
                 selectedVariantId: @js($homeInitialVariantId),
                 activePrice: {{ $homeDefaultVariant ? (float) $homeDefaultVariant->price : (float) $product->price }},
                 activeComparePrice: {{ $homeDefaultVariant ? (float) ($homeDefaultVariant->compare_at_price ?? 0) : (float) ($product->compare_at_price ?? 0) }},
                 activeStock: {{ $homeDefaultVariant ? (int) $homeDefaultVariant->stock_quantity : (int) $product->stock_quantity }},
                 cartQuantities: @js((object) $homeInitialCartQuantities),
                 updatingCart: false,
                 activeImage: @js($homeInitialImage),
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
        
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                <i class="fa-solid fa-sun text-xs text-[#538311]"></i>
                <span>Featured Blend</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 mt-2 tracking-tight">
                Our Signature Health Mix
            </h2>
            <p class="text-stone-600 text-sm sm:text-base mt-2 max-w-xl mx-auto leading-relaxed">
                Wholesome daily fuel handcrafted from 18 sprouted whole grains, pulses, and dry fruits. No preservatives, zero refined sugar.
            </p>
        </div>

        <!-- Spotlight Featured Product -->
        <div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                
                <!-- Left Column: Interactive Product Gallery (5 cols) -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="relative aspect-square rounded-3xl overflow-hidden bg-stone-100/80 shadow-sm group">
                        <img :src="activeImage" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        
                        <!-- Purity Badge with Font Awesome icon -->
                        <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md text-[#538311] text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm">
                            <i class="fa-solid fa-shield-halved text-xs text-[#538311]"></i>
                            <span>100% Natural</span>
                        </div>
                    </div>

                    <!-- Thumbnails (filtered by active variant image group) -->
                    <template x-if="visibleImages.length > 1">
                        <div class="flex items-center gap-3 overflow-x-auto pb-1">
                            <template x-for="img in visibleImages" :key="img.id">
                                <button type="button"
                                        @click="activeImage = img.url"
                                        class="w-16 h-16 rounded-2xl overflow-hidden border-2 transition-all shrink-0 cursor-pointer"
                                        :class="activeImage === img.url ? 'border-[#538311] ring-2 ring-[#538311]/25 scale-95 shadow-sm' : 'border-stone-200/80 opacity-70 hover:opacity-100 hover:border-stone-400'">
                                    <img :src="img.url" :alt="img.alt_text" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Right Column: Product Details & Purchase Form (7 cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-stone-900 leading-snug tracking-tight">
                            {{ $product->name }}
                        </h3>

                        <p class="text-stone-600 text-sm sm:text-base mt-3 leading-relaxed">
                            {{ $product->short_description }}
                        </p>
                    </div>

                    <!-- Price Display -->
                    <div class="flex items-baseline gap-3 pb-2">
                        <span class="text-3xl sm:text-4xl font-extrabold text-[#538311] tracking-tight">
                            ₹<span x-text="Number(activePrice).toFixed(2)">{{ number_format($product->price, 2) }}</span>
                        </span>
                        <template x-if="activeComparePrice > activePrice">
                            <span class="text-lg text-stone-400 line-through">
                                ₹<span x-text="Number(activeComparePrice).toFixed(2)"></span>
                            </span>
                        </template>
                        <span class="text-xs font-semibold text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                            All Taxes Included
                        </span>
                    </div>

                    <!-- Add to Cart Form -->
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
                                    <template x-for="v in variants" :key="'home-v-' + v.id">
                                        <button
                                            type="button"
                                            @click="selectVariant(v)"
                                            class="px-3.5 py-2 rounded-xl border-2 text-left transition-all cursor-pointer flex items-center gap-2.5"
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
                                <span class="inline-flex items-center gap-2 text-[#538311] font-semibold">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#538311] opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#538311]"></span>
                                    </span>
                                    In Stock &bull; Dispatches within 24 hours
                                </span>
                            </template>
                            <template x-if="activeStock <= 0">
                                <span class="inline-flex items-center gap-2 text-rose-700 font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    Temporarily Out of Stock
                                </span>
                            </template>
                        </div>

                        <!-- CTA Action Buttons: Add to Cart -> turns into - qty + once added -->
                        <div class="flex flex-col sm:grid sm:grid-cols-2 gap-3 pt-1">
                            <div x-show="currentVariantCartQty === 0">
                                <button type="button"
                                        @click="setVariantQty(1, true)"
                                        :disabled="updatingCart || activeStock <= 0"
                                        class="w-full py-4 rounded-xl bg-gradient-to-r from-[#538311] via-[#5c9213] to-[#6da816] hover:from-[#436b0d] hover:to-[#538311] text-white font-semibold text-sm shadow-md hover:shadow-lg hover:shadow-[#538311]/25 active:scale-[0.98] transition-all flex items-center justify-center gap-2 group cursor-pointer disabled:opacity-60">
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
                                    class="w-full py-4 rounded-xl bg-gradient-to-r from-[#543b1d] via-[#634522] to-[#735028] hover:from-[#3f2b15] hover:to-[#543b1d] text-white font-semibold text-sm shadow-md hover:shadow-lg hover:shadow-[#543b1d]/25 active:scale-[0.98] transition-all flex items-center justify-center gap-2 group cursor-pointer">
                                <i class="fa-solid fa-bolt text-amber-300 transition-transform group-hover:scale-110"></i>
                                <span>Buy It Now</span>
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </section>
@endif


<!-- ========================================================================= -->
<!-- SECTION D: VIDEO SECTION (Hidden for now)                                 -->
<!-- ========================================================================= -->
@if(false && $videos->isNotEmpty())
    <section class="py-12 sm:py-16 bg-gradient-to-b from-[#f6faee] via-[#edf5e3]/60 to-[#f6faee]"
             x-data="{
                 scrollLeft() {
                     const card = $refs.slider.firstElementChild;
                     const step = card ? card.offsetWidth + 24 : 360;
                     $refs.slider.scrollBy({ left: -step, behavior: 'smooth' });
                 },
                 scrollRight() {
                     const card = $refs.slider.firstElementChild;
                     const step = card ? card.offsetWidth + 24 : 360;
                     $refs.slider.scrollBy({ left: step, behavior: 'smooth' });
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                        <span>Video Guides</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 mt-2 tracking-tight">
                        See Health Mix in Action
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base mt-2 leading-relaxed">
                        Simple preparation tutorials, pediatrician insights, and farm-to-jar stories.
                    </p>
                </div>

                <!-- Slider Arrows & View All Link -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('videos.index') }}" class="hidden md:inline-flex items-center gap-1 text-xs font-bold text-[#538311] hover:text-[#436b0d] transition-colors mr-2">
                        <span>All Videos</span>
                        <span>&rarr;</span>
                    </a>

                    @if($videos->count() > 3)
                        <div class="flex items-center gap-2">
                            <button type="button" 
                                    @click="scrollLeft()" 
                                    class="w-11 h-11 rounded-full bg-white text-stone-700 hover:bg-[#538311] hover:text-white transition-all flex items-center justify-center shadow-md hover:shadow-lg cursor-pointer"
                                    aria-label="Previous videos">
                                <i class="fa-solid fa-chevron-left text-sm"></i>
                            </button>
                            <button type="button" 
                                    @click="scrollRight()" 
                                    class="w-11 h-11 rounded-full bg-white text-stone-700 hover:bg-[#538311] hover:text-white transition-all flex items-center justify-center shadow-md hover:shadow-lg cursor-pointer"
                                    aria-label="Next videos">
                                <i class="fa-solid fa-chevron-right text-sm"></i>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Horizontal Carousel Track (Strict 3 in View on Desktop) -->
            <div x-ref="slider" class="flex gap-6 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory pb-4 -mx-4 px-4 sm:mx-0 sm:px-0">
                @foreach($videos as $video)
                    <div class="snap-start shrink-0 w-[85%] sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)] min-w-[85%] sm:min-w-[calc((100%-1.5rem)/2)] lg:min-w-[calc((100%-3rem)/3)] max-w-[85%] sm:max-w-[calc((100%-1.5rem)/2)] lg:max-w-[calc((100%-3rem)/3)] bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
                        
                        <!-- Thumbnail & Play Trigger -->
                        <div class="relative aspect-video overflow-hidden bg-stone-900 cursor-pointer" 
                             @click="openVideo('{{ $video->embed_url }}')">
                            <img src="{{ $video->thumbnail_image }}" 
                                 alt="{{ $video->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                 loading="lazy">
                            <div class="absolute inset-0 bg-stone-950/30 group-hover:bg-stone-950/20 transition-colors flex items-center justify-center">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#6da816] to-[#538311] text-white flex items-center justify-center shadow-lg shadow-[#538311]/40 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-play text-sm ml-0.5"></i>
                                </div>
                            </div>
                            @if($video->duration)
                                <span class="absolute bottom-3 right-3 bg-black/75 text-white text-[11px] font-semibold px-2 py-0.5 rounded-md">
                                    {{ $video->duration }}
                                </span>
                            @endif
                        </div>

                        <!-- Video Card Info -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-stone-900 leading-snug line-clamp-1 group-hover:text-[#538311] transition-colors">
                                    {{ $video->title }}
                                </h3>
                                @if($video->description)
                                    <p class="text-xs sm:text-sm text-stone-600 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $video->description }}
                                    </p>
                                @endif
                            </div>
                            <button type="button" 
                                    @click="openVideo('{{ $video->embed_url }}')" 
                                    class="mt-4 text-xs font-bold text-[#538311] hover:text-[#436b0d] flex items-center gap-1 self-start cursor-pointer transition-colors">
                                Watch Video &rarr;
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endif


<!-- ========================================================================= -->
<!-- SECTION E: RECIPES SECTION (Hidden for now)                               -->
<!-- ========================================================================= -->
@if(false && $recipes->isNotEmpty())
    <section id="recipes" class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                <span>Nourishing Ideas</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 mt-2 tracking-tight">
                Wholesome Recipes
            </h2>
            <p class="text-stone-600 text-sm sm:text-base mt-2 max-w-xl mx-auto leading-relaxed">
                Delicious and easy ways to enjoy your daily scoop of Health Mix — from creamy breakfast bowls to no-bake energy bites.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($recipes as $recipe)
                <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col group">
                    <div class="relative aspect-[4/3] overflow-hidden bg-stone-100">
                        <img src="{{ $recipe->image }}" 
                             alt="{{ $recipe->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                             loading="lazy">
                        @if($recipe->category)
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-stone-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                {{ $recipe->category->name }}
                            </span>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 text-xs text-stone-500 mb-3">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-regular fa-clock text-stone-400"></i>
                                    {{ $recipe->total_time_minutes }} mins
                                </span>
                                <span>•</span>
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-users text-stone-400"></i>
                                    {{ $recipe->servings }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-stone-900 leading-snug line-clamp-1 group-hover:text-[#538311] transition-colors">
                                {{ $recipe->title }}
                            </h3>

                            <p class="text-xs sm:text-sm text-stone-600 mt-2 line-clamp-2 leading-relaxed">
                                {{ $recipe->short_description }}
                            </p>
                        </div>

                        <div class="pt-5 mt-4 flex items-center justify-between">
                            <a href="{{ route('recipes.show', $recipe->slug) }}" class="text-xs font-bold text-[#538311] hover:text-[#436b0d] flex items-center gap-1">
                                View Full Recipe &rarr;
                            </a>
                            <span class="text-[11px] text-stone-400 font-medium">100% Wholesome</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Recipes Link -->
        <div class="text-center mt-10">
            <a href="{{ route('recipes.index') }}" 
               class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-gradient-to-r from-[#543b1d] via-[#634522] to-[#735028] hover:from-[#3f2b15] hover:to-[#543b1d] text-white font-semibold text-sm shadow-md hover:shadow-xl hover:shadow-[#543b1d]/20 transition-all">
                <span>Explore All Recipes</span>
                <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

    </section>
@endif

@endsection
