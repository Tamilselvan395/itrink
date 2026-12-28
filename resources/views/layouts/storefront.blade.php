<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Health Mix — 100% Natural Ancestral Nutrition')</title>
    <meta name="description" content="@yield('meta_description', 'Wholesome artisanal health food made from 18 sprouted grains, millets, and roasted nuts with zero added sugar.')">

    <!-- Open Graph / SEO -->
    <meta property="og:title" content="@yield('title', 'Health Mix — 100% Natural Ancestral Nutrition')">
    <meta property="og:description" content="@yield('meta_description', 'Wholesome artisanal health food made from 18 sprouted grains, millets, and roasted nuts.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">

    <!-- Google Fonts: Fredoka -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#f6faee] text-[#1F241E] font-sans antialiased selection:bg-[#538311] selection:text-white"
      @cart-updated.window="
          cartCount = $event.detail.itemCount ?? cartCount;
          if ($event.detail.drawerHtml) {
              const drawerBody = document.getElementById('cart-drawer-body');
              if (drawerBody) drawerBody.innerHTML = $event.detail.drawerHtml;
          }
          if ($event.detail.openDrawer) {
              cartDrawerOpen = true;
          }
      "
      x-data="{
          mobileMenuOpen: false,
          cartDrawerOpen: false,
          videoModalOpen: false,
          videoUrl: '',
          searchModalOpen: false,
          cartCount: {{ $cartCount ?? 0 }},
          openVideo(url) {
              this.videoUrl = url;
              this.videoModalOpen = true;
          },
          closeVideo() {
              this.videoModalOpen = false;
              this.videoUrl = '';
          }
      }">

    <!-- Announcement Bar -->
    @php
        $announcementText = \App\Models\Setting::get('announcement_text', 'Free Delivery on prepaid orders above ₹499 | Use Code: HEALTH10 for 10% OFF');
        $announcementActive = \App\Models\Setting::get('announcement_active', '1');
        $announcementLink = \App\Models\Setting::get('announcement_link', '#our-product');
    @endphp

    @if($announcementActive === '1' && $announcementText)
        <div class="bg-gradient-to-r from-[#446d0d] via-[#538311] to-[#68a018] text-white py-2 px-4 text-xs sm:text-sm font-medium text-center relative z-40 transition-all shadow-sm">
            <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
                <span>{{ $announcementText }}</span>
                @if($announcementLink)
                    <a href="{{ $announcementLink }}" class="underline decoration-white/60 hover:decoration-white font-semibold ml-1">Shop Now &rarr;</a>
                @endif
            </div>
        </div>
    @endif

    <!-- Header Navigation -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                
                <!-- Left: Mobile Offcanvas Trigger & Brand Logo -->
                <div class="flex items-center gap-3 md:gap-4 flex-1 md:flex-none">
                    <button type="button" 
                            @click="mobileMenuOpen = true" 
                            class="md:hidden p-2 -ml-2 rounded-xl text-stone-700 hover:text-[#538311] hover:bg-stone-100 focus:outline-none transition-colors"
                            aria-label="Open menu">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center group py-1 mx-auto md:mx-0">
                        <img src="{{ \App\Models\Setting::logoUrl() }}" 
                             alt="{{ \App\Models\Setting::get('site_name', 'Health Mix') }}" 
                             class="h-10 sm:h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-200">
                    </a>
                </div>

                <!-- Center: Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-700">
                    <a href="{{ route('home') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('home') ? 'text-[#538311] font-semibold' : '' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('products.*') ? 'text-[#538311] font-semibold' : '' }}">Our Products</a>
                    <a href="{{ route('recipes.index') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('recipes.*') ? 'text-[#538311] font-semibold' : '' }}">Recipes</a>
                    <a href="{{ route('videos.index') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('videos.*') ? 'text-[#538311] font-semibold' : '' }}">Videos</a>
                    <a href="{{ route('about') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('about') ? 'text-[#538311] font-semibold' : '' }}">About Us</a>
                    <a href="{{ route('contact.index') }}" class="hover:text-[#538311] transition-colors {{ request()->routeIs('contact.*') ? 'text-[#538311] font-semibold' : '' }}">Contact</a>
                </nav>

                <!-- Right: Utilities (Search on mobile & desktop; Account & Cart on desktop only since mobile uses bottom bar) -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Search Trigger -->
                    <button type="button" 
                            @click="searchModalOpen = true" 
                            class="p-2.5 rounded-xl text-stone-600 hover:text-stone-900 hover:bg-stone-100 transition-colors cursor-pointer"
                            aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-base"></i>
                    </button>

                    <!-- Account Link (Desktop only) -->
                    @auth
                        <a href="{{ route('account.dashboard') }}" 
                           class="hidden md:inline-flex p-2.5 rounded-xl text-[#538311] hover:bg-[#538311]/10 transition-colors"
                           title="My Account ({{ auth()->user()->name }})"
                           aria-label="Account">
                            <i class="fa-regular fa-user text-base"></i>
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" 
                           class="hidden md:inline-flex p-2.5 rounded-xl text-stone-600 hover:text-[#538311] hover:bg-[#538311]/10 transition-colors"
                           title="Sign In / Register"
                           aria-label="Sign In">
                            <i class="fa-regular fa-user text-base"></i>
                        </a>
                    @endauth

                    <!-- Cart Trigger Button with Live Counter Badge (Icon-only, Desktop) -->
                    <button type="button" 
                            @click="cartDrawerOpen = true" 
                            class="hidden md:inline-flex relative p-2.5 rounded-xl text-stone-600 hover:text-[#538311] hover:bg-[#538311]/10 transition-colors group cursor-pointer"
                            aria-label="Shopping Cart">
                        <i class="fa-solid fa-bag-shopping text-base transition-transform group-hover:scale-110"></i>
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#538311] text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-sm" x-text="cartCount">{{ $cartCount ?? 0 }}</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Offcanvas Slide-In Menu Drawer -->
    <div x-show="mobileMenuOpen" 
         x-cloak 
         class="fixed inset-0 z-50 md:hidden overflow-hidden" 
         role="dialog" 
         aria-modal="true"
         @keydown.escape.window="mobileMenuOpen = false">
        <!-- Backdrop -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-stone-950/60 backdrop-blur-sm transition-opacity"></div>

        <!-- Offcanvas Panel -->
        <div class="fixed inset-y-0 left-0 flex max-w-full pr-10">
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="w-[82vw] max-w-xs bg-white shadow-2xl flex flex-col h-full">
                
                <!-- Drawer Header -->
                <div class="px-5 py-4 flex items-center justify-between bg-[#f6faee] border-b border-stone-200/70">
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center">
                        <img src="{{ asset('image/logo.png') }}" alt="Health Mix" class="h-9 w-auto object-contain">
                    </a>
                    <button type="button" 
                            @click="mobileMenuOpen = false" 
                            class="p-2 rounded-xl text-stone-500 hover:text-stone-900 hover:bg-white/80 transition-colors"
                            aria-label="Close menu">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Drawer Body Links -->
                <div class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
                    <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Explore</p>

                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('home') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-solid fa-house w-4 text-center shrink-0"></i>
                        Home
                    </a>
                    <a href="{{ route('products.index') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('products.*') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-solid fa-bag-shopping w-4 text-center shrink-0"></i>
                        Our Products
                    </a>
                    <a href="{{ route('recipes.index') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('recipes.*') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-solid fa-book-open w-4 text-center shrink-0"></i>
                        Recipes
                    </a>
                    <a href="{{ route('videos.index') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('videos.*') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-solid fa-play w-4 text-center shrink-0"></i>
                        Videos
                    </a>
                    <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('about') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-solid fa-circle-info w-4 text-center shrink-0"></i>
                        About Us
                    </a>
                    <a href="{{ route('contact.index') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('contact.*') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-regular fa-envelope w-4 text-center shrink-0"></i>
                        Contact Us
                    </a>
                    <a href="{{ route('faqs') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-stone-800 hover:bg-[#538311]/10 hover:text-[#538311] transition-colors {{ request()->routeIs('faqs') ? 'text-[#538311] bg-[#538311]/10' : '' }}">
                        <i class="fa-regular fa-circle-question w-4 text-center shrink-0"></i>
                        FAQs
                    </a>

                    <div class="pt-4 mt-3 border-t border-stone-100">
                        <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Policies</p>
                        @foreach(\App\Models\Policy::footer()->get() as $navPolicy)
                            <a href="{{ route('policy.show', $navPolicy->slug) }}" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-xl text-xs font-medium text-stone-600 hover:bg-stone-50 hover:text-[#538311] transition-colors">
                                {{ $navPolicy->title }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Drawer Footer -->
                <div class="px-5 py-4 border-t border-stone-100 bg-[#f6faee] flex items-center justify-between">
                    @auth
                        <a href="{{ route('account.dashboard') }}" @click="mobileMenuOpen = false" class="inline-flex items-center gap-2 text-sm font-bold text-[#538311] hover:text-[#436b0d]">
                            <i class="fa-regular fa-user"></i>
                            My Account
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" @click="mobileMenuOpen = false" class="inline-flex items-center gap-2 text-sm font-bold text-[#538311] hover:text-[#436b0d]">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Sign In / Register
                        </a>
                    @endauth
                    <a href="{{ url('/admin') }}" class="text-xs text-stone-400 hover:text-stone-600">Admin</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-[#538311]/10 border border-[#538311]/30 text-[#538311] px-4 py-3 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="text-[#538311] font-bold">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-[#538311] hover:text-[#538311]">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="text-rose-600 font-bold">!</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Slide-over Cart Drawer -->
    <div x-show="cartDrawerOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-hidden" 
         role="dialog" 
         aria-modal="true">
        <!-- Backdrop -->
        <div x-show="cartDrawerOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="cartDrawerOpen = false"
             class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-0 sm:pl-10">
            <div x-show="cartDrawerOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="w-screen max-w-full sm:max-w-md bg-white shadow-2xl flex flex-col">
                
                <!-- Drawer Header -->
                <div class="px-6 py-5 flex items-center justify-between bg-[#f6faee] shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-bag-shopping text-lg text-[#538311]"></i>
                        <h2 class="text-lg font-bold text-stone-900">Your Shopping Bag</h2>
                        <span class="text-xs bg-stone-200 text-stone-700 px-2 py-0.5 rounded-full font-semibold" x-text="cartCount"></span>
                    </div>
                    <button type="button" @click="cartDrawerOpen = false" class="p-2 text-stone-400 hover:text-stone-700 rounded-lg">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <!-- Dynamic Cart Drawer Body -->
                <div id="cart-drawer-body" class="flex-1 flex flex-col min-h-0">
                    @include('partials.cart-drawer-body')
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal Player -->
    <div x-show="videoModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4" 
         role="dialog" 
         aria-modal="true">
        <!-- Backdrop -->
        <div x-show="videoModalOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeVideo()" 
             class="fixed inset-0 bg-stone-950/80 backdrop-blur-sm transition-opacity"></div>

        <div x-show="videoModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-4xl bg-black rounded-2xl overflow-hidden shadow-2xl z-10 aspect-video">
            <button type="button" 
                    @click="closeVideo()" 
                    class="absolute top-4 right-4 z-20 text-white/80 hover:text-white bg-black/50 w-9 h-9 rounded-full flex items-center justify-center focus:outline-none"
                    aria-label="Close video">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <template x-if="videoModalOpen && videoUrl">
                <iframe :src="videoUrl" 
                        class="w-full h-full" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen></iframe>
            </template>
        </div>
    </div>

    <!-- Search Modal -->
    <div x-show="searchModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-start justify-center pt-20 px-4" 
         role="dialog" 
         aria-modal="true">
        <div @click="searchModalOpen = false" class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl overflow-hidden z-10 p-6">
            <form action="{{ route('products.index') }}" method="GET" class="relative">
                <div class="flex items-center gap-3 border-b border-stone-200 pb-4">
                    <i class="fa-solid fa-magnifying-glass text-lg text-stone-400"></i>
                    <input type="text" 
                           name="q" 
                           placeholder="Search products, ingredients, recipes..." 
                           autofocus
                           class="w-full text-lg border-0 focus:ring-0 placeholder:text-stone-400 text-stone-900 focus:outline-none">
                    <button type="button" @click="searchModalOpen = false" class="text-xs uppercase font-semibold text-stone-400 hover:text-stone-700">ESC</button>
                </div>
            </form>
            <div class="pt-4 text-xs text-stone-500 flex items-center gap-2">
                <span>Popular:</span>
                <a href="{{ route('products.index', ['q' => 'sprouted']) }}" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-2.5 py-1 rounded-lg">Sprouted Powder</a>
                <a href="{{ route('recipes.index') }}" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-2.5 py-1 rounded-lg">Breakfast Porridge</a>
                <a href="{{ route('products.index', ['q' => 'millet']) }}" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-2.5 py-1 rounded-lg">Millets</a>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- VALUE PROPOSITIONS & TRUST PILLARS (Standalone Section)                  -->
    <!-- ========================================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 sm:mt-16">
        <div class="rounded-3xl p-6 sm:p-8 shadow-sm backdrop-blur-sm"
             style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 247, 230, 0.85) 50%, rgba(255, 255, 255, 0.95) 100%);">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                
                <!-- Pillar 1 -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#538311]/20">
                        <i class="fa-solid fa-seedling text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-stone-900 tracking-tight">18 Sprouted Grains</h4>
                        <p class="text-xs text-stone-500 mt-0.5">Slow-roasted ancestral recipe</p>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#538311]/20">
                        <i class="fa-solid fa-ban text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-stone-900 tracking-tight">Zero Added Sugar</h4>
                        <p class="text-xs text-stone-500 mt-0.5">100% natural, no preservatives</p>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#538311]/20">
                        <i class="fa-solid fa-certificate text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-stone-900 tracking-tight">FSSAI Certified</h4>
                        <p class="text-xs text-stone-500 mt-0.5">Third-party lab tested & pure</p>
                    </div>
                </div>

                <!-- Pillar 4 -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#538311]/20">
                        <i class="fa-solid fa-truck-fast text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-stone-900 tracking-tight">Pan-India Delivery</h4>
                        <p class="text-xs text-stone-500 mt-0.5">Dispatches within 24 hours</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Dietary & Quality Notice (Above Footer) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-4">
        <div class="rounded-2xl p-4 sm:p-5 text-xs text-stone-700 shadow-sm flex items-start gap-3.5 backdrop-blur-sm"
             style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(239, 246, 227, 0.75) 100%);">
            <div class="w-8 h-8 rounded-xl bg-[#538311]/10 text-[#538311] flex items-center justify-center shrink-0 mt-0.5">
                <i class="fa-solid fa-circle-info text-sm"></i>
            </div>
            <p class="leading-relaxed text-stone-600">
                <strong class="font-bold text-stone-900">Dietary &amp; Quality Notice:</strong> Health Mix is an authentic, ancestral sprouted nutrition blend formulated with whole grains, millets, and dry fruits. Contains zero artificial preservatives, zero refined sugar, and zero synthetic coloring agents. Store in a cool, airtight container away from direct sunlight after opening.
            </p>
        </div>
    </div>

    <!-- Section F: Ultra-Professional E-Commerce Footer with Rich Botanical Gradient -->
    <footer class="bg-gradient-to-b from-[#2e4712] via-[#1b2b0a] to-[#0d1605] text-stone-300 mt-14 relative overflow-hidden"
            style="background: linear-gradient(180deg, #2e4712 0%, #1b2b0a 50%, #0d1605 100%) !important;">
        <!-- Top Radiant Brand Gradient Ribbon -->
        <div class="h-1.5 w-full bg-gradient-to-r from-[#538311] via-[#82c622] to-[#543b1d]"
             style="background: linear-gradient(90deg, #538311 0%, #82c622 50%, #543b1d 100%) !important;"></div>

        <!-- Ambient botanical & malt radial gradient glows -->
        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-[900px] h-80 bg-gradient-to-b from-[#538311]/35 via-[#6da816]/15 to-transparent blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-20 right-0 w-[600px] h-80 bg-gradient-to-tl from-[#543b1d]/30 to-transparent blur-3xl pointer-events-none"></div>

        <!-- Main Footer Navigation (NO rigid border-b!) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-6 sm:pb-8 relative z-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-6 sm:pb-8">
                
                <!-- Col 1: Brand Info & Quality Seals (full on mobile, 4 cols on lg) -->
                <div class="sm:col-span-2 lg:col-span-4 space-y-5">
                    <a href="{{ route('home') }}" class="inline-block group">
                        <div class="bg-white rounded-2xl p-2.5 shadow-md inline-flex items-center group-hover:scale-105 transition-transform duration-200">
                            <img src="{{ asset('image/logo.png') }}" 
                                 alt="Health Mix" 
                                 class="h-10 sm:h-11 w-auto object-contain">
                        </div>
                    </a>

                    <p class="text-xs sm:text-sm text-stone-300/90 leading-relaxed max-w-sm">
                        {{ \App\Models\Setting::get('footer_description', 'Handcrafted traditional sprouted nutrition with 18 whole grains, millets, and roasted nuts. 100% natural, lab-tested, and chemical-free for your entire family.') }}
                    </p>

                    <!-- Trust Accreditation Pills (NO harsh borders, soft glassmorphic style) -->
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                        <span class="inline-flex items-center gap-1.5 bg-white/[0.06] backdrop-blur-md px-3.5 py-1.5 rounded-xl text-stone-300">
                            <span class="w-3.5 h-3.5 rounded border border-green-500 flex items-center justify-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            </span>
                            100% Vegetarian
                        </span>
                        <span class="inline-flex items-center gap-1.5 bg-white/[0.06] backdrop-blur-md px-3.5 py-1.5 rounded-xl text-stone-300">
                            <i class="fa-solid fa-shield-halved text-lime-400"></i>
                            FSSAI Standardized
                        </span>
                    </div>
                    
                    <!-- Social Media Links (Gradient hover, NO border) -->
                    @php
                        $igUrl = \App\Models\Setting::get('social_instagram', 'https://instagram.com');
                        $fbUrl = \App\Models\Setting::get('social_facebook', 'https://facebook.com');
                        $ytUrl = \App\Models\Setting::get('social_youtube', 'https://youtube.com');
                        $waDigits = preg_replace('/[^0-9]/', '', (string) \App\Models\Setting::get('whatsapp_number', '+91 98765 43210'));
                    @endphp
                    <div class="flex items-center gap-2.5 pt-2">
                        @if($igUrl)
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-2xl bg-white/[0.06] hover:bg-gradient-to-tr hover:from-[#538311] hover:to-[#68a018] text-stone-300 hover:text-white transition-all flex items-center justify-center cursor-pointer shadow-sm" aria-label="Instagram">
                                <i class="fa-brands fa-instagram text-base"></i>
                            </a>
                        @endif
                        @if($fbUrl)
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-2xl bg-white/[0.06] hover:bg-gradient-to-tr hover:from-[#538311] hover:to-[#68a018] text-stone-300 hover:text-white transition-all flex items-center justify-center cursor-pointer shadow-sm" aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f text-base"></i>
                            </a>
                        @endif
                        @if($ytUrl)
                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-2xl bg-white/[0.06] hover:bg-gradient-to-tr hover:from-[#538311] hover:to-[#68a018] text-stone-300 hover:text-white transition-all flex items-center justify-center cursor-pointer shadow-sm" aria-label="YouTube">
                                <i class="fa-brands fa-youtube text-base"></i>
                            </a>
                        @endif
                        @if($waDigits)
                            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-2xl bg-white/[0.06] hover:bg-gradient-to-tr hover:from-[#538311] hover:to-[#68a018] text-stone-300 hover:text-white transition-all flex items-center justify-center cursor-pointer shadow-sm" aria-label="WhatsApp">
                                <i class="fa-brands fa-whatsapp text-base"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Col 2: Products & Nutrition (2 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Products</h3>
                    <ul class="space-y-3 text-xs sm:text-sm">
                        <li><a href="{{ route('products.index') }}" class="text-stone-400 hover:text-white transition-colors">Our Signature Health Mix</a></li>
                        <li><a href="{{ route('products.index', ['q' => 'sprouted']) }}" class="text-stone-400 hover:text-white transition-colors">18 Sprouted Grains Powder</a></li>
                        <li><a href="{{ route('recipes.index') }}" class="text-stone-400 hover:text-white transition-colors">Nutritional Porridge Recipes</a></li>
                        <li><a href="{{ route('videos.index') }}" class="text-stone-400 hover:text-white transition-colors">Preparation Video Guides</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care & Policies (2 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Customer Care</h3>
                    <ul class="space-y-3 text-xs sm:text-sm">
                        <li><a href="{{ route('account.orders') }}" class="text-stone-400 hover:text-white transition-colors">Track Your Order</a></li>
                        <li><a href="{{ route('faqs') }}" class="text-stone-400 hover:text-white transition-colors">Frequently Asked Questions</a></li>
                        @foreach(\App\Models\Policy::footer()->get() as $footerPolicy)
                            <li><a href="{{ route('policy.show', $footerPolicy->slug) }}" class="text-stone-400 hover:text-white transition-colors">{{ $footerPolicy->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Col 4: Newsletter & Concierge Support (4 cols) -->
                <div class="lg:col-span-4 space-y-4">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-1.5">Join Our Health Community</h3>
                        <p class="text-xs text-stone-300/80 leading-relaxed">Subscribe for wholesome breakfast ideas, seasonal harvest discounts, and member privileges.</p>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="hidden" name="name" value="Newsletter Subscriber">
                        <input type="hidden" name="subject" value="Newsletter Subscription">
                        <input type="hidden" name="message" value="Please subscribe me to Health Mix updates.">
                        <div class="flex items-center rounded-2xl bg-white/[0.06] focus-within:ring-2 focus-within:ring-[#538311]/50 overflow-hidden p-1.5 backdrop-blur-md shadow-inner">
                            <input type="email" 
                                   name="email" 
                                   required 
                                   placeholder="Enter your email address" 
                                   class="w-full bg-transparent px-3.5 py-2 text-xs text-white placeholder-stone-500 focus:outline-none">
                            <button type="submit" class="bg-gradient-to-r from-[#538311] to-[#6da816] hover:from-[#436b0d] hover:to-[#538311] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shrink-0 cursor-pointer shadow-md">
                                Subscribe
                            </button>
                        </div>
                    </form>

                    <!-- Direct Support Contacts (Pill style without harsh borders) -->
                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('contact_phone', '+91 98765 43210')) }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] transition-all flex items-center gap-2.5 group">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#538311]/30 to-[#538311]/10 text-lime-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-phone text-xs"></i>
                            </div>
                            <div class="truncate">
                                <p class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">Call Support</p>
                                <p class="text-white font-medium truncate mt-0.5">{{ \App\Models\Setting::get('contact_phone', '+91 98765 43210') }}</p>
                            </div>
                        </a>

                        <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'care@healthmix.com') }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] transition-all flex items-center gap-2.5 group">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#538311]/30 to-[#538311]/10 text-lime-400 flex items-center justify-center shrink-0">
                                <i class="fa-regular fa-envelope text-xs"></i>
                            </div>
                            <div class="truncate">
                                <p class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">Email Concierge</p>
                                <p class="text-white font-medium truncate mt-0.5">{{ \App\Models\Setting::get('contact_email', 'care@healthmix.com') }}</p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Payment Badges (Clean, borderless) -->
            <div class="pt-2 flex flex-col md:flex-row items-center justify-between text-xs text-stone-400 gap-4">
                <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-center sm:text-left">
                    <p>&copy; {{ date('Y') }} Health Mix. All rights reserved.</p>
                    <span class="hidden sm:inline text-stone-600">•</span>
                    <span class="text-stone-400">Handcrafted with traditional care in India</span>
                </div>

                <!-- Verified Security & Payment Badges (Soft glassmorphic badges, NO harsh borders) -->
                <div class="flex flex-wrap items-center justify-center gap-2.5 text-xs">
                    <span class="inline-flex items-center gap-1.5 text-stone-300 bg-white/[0.05] px-3 py-1.5 rounded-xl backdrop-blur-md">
                        <i class="fa-solid fa-lock text-lime-400"></i>
                        <span>256-Bit SSL Secured</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5 text-stone-300 bg-white/[0.05] px-3 py-1.5 rounded-xl backdrop-blur-md">
                        <i class="fa-regular fa-credit-card text-lime-400"></i>
                        <span>UPI &bull; Cards &bull; NetBanking &bull; COD</span>
                    </span>
                </div>
            </div>
        </div>
        <!-- Spacer so fixed mobile bottom nav doesn't cover footer bottom -->
        <div class="h-16 md:hidden"></div>
    </footer>

    <!-- Mobile Bottom Navigation Bar ("Mobile Footer") -->
    @if(!request()->routeIs('checkout.index'))
        <nav class="fixed bottom-0 inset-x-0 z-40 md:hidden bg-white/95 backdrop-blur-md border-t border-stone-200/80 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]" aria-label="Mobile navigation">
            <div class="grid grid-cols-5 h-16 max-w-lg mx-auto">
                <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#538311]' : 'text-stone-500 hover:text-[#538311]' }}">
                    <i class="fa-solid fa-house text-base"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold transition-colors {{ request()->routeIs('products.*') ? 'text-[#538311]' : 'text-stone-500 hover:text-[#538311]' }}">
                    <i class="fa-solid fa-bag-shopping text-base"></i>
                    <span>Shop</span>
                </a>

                <a href="{{ route('recipes.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold transition-colors {{ request()->routeIs('recipes.*') ? 'text-[#538311]' : 'text-stone-500 hover:text-[#538311]' }}">
                    <i class="fa-solid fa-book-open text-base"></i>
                    <span>Recipes</span>
                </a>

                <button type="button" @click="cartDrawerOpen = true" class="relative flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold text-stone-500 hover:text-[#538311] transition-colors cursor-pointer">
                    <div class="relative">
                        <i class="fa-solid fa-cart-shopping text-base"></i>
                        <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-1.5 -right-2.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#538311] text-white text-[10px] font-bold flex items-center justify-center leading-none"></span>
                    </div>
                    <span>Cart</span>
                </button>

                @auth
                    <a href="{{ route('account.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold transition-colors {{ request()->routeIs('account.*') ? 'text-[#538311]' : 'text-stone-500 hover:text-[#538311]' }}">
                        <i class="fa-regular fa-user text-base"></i>
                        <span>Account</span>
                    </a>
                @else
                    <a href="{{ route('auth.login') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold transition-colors {{ request()->routeIs('auth.*') ? 'text-[#538311]' : 'text-stone-500 hover:text-[#538311]' }}">
                        <i class="fa-regular fa-user text-base"></i>
                        <span>Sign In</span>
                    </a>
                @endauth
            </div>
        </nav>
    @endif

    @stack('scripts')
</body>
</html>
