@extends('layouts.storefront')

@section('title', 'Our Story & Philosophy — Authentic 18 Sprouted Grains Health Mix')
@section('meta_description', 'Discover how Health Mix revives authentic ancestral nutrition with 18 sprouted whole grains, millets, and roasted nuts. Stone-ground, lab-tested, and chemical-free.')

@section('content')

<!-- ========================================================================= -->
<!-- HERO SECTION: THE VISION & HERITAGE                                      -->
<!-- ========================================================================= -->
<section class="relative pt-12 sm:pt-16 pb-12 overflow-hidden">
    <!-- Ambient Botanical Backlight -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-96 bg-gradient-to-b from-[#538311]/15 via-[#6da816]/5 to-transparent blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                <i class="fa-solid fa-sun text-sm text-[#538311]"></i>
                <span>Ancestral Nutrition &bull; Modern Purity</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-stone-900 tracking-tight leading-tight">
                Ancient Wisdom Crafted for Modern Vitality
            </h1>

            <p class="text-stone-600 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl mx-auto">
                We set out on a single mission: to replace ultra-processed sugary breakfast powders with the living, sprouted whole-food nutrition passed down through generations.
            </p>
        </div>

        <!-- Trust Stats Ribbon -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mt-12 sm:mt-16">
            <div class="bg-white/80 backdrop-blur-md rounded-2xl p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow text-center">
                <div class="text-3xl sm:text-4xl font-extrabold text-[#538311] tracking-tight">18</div>
                <div class="text-xs font-bold text-stone-900 mt-1 uppercase tracking-wider">Sprouted Superfoods</div>
                <p class="text-[11px] text-stone-500 mt-1">Millets, pulses, grains &amp; dry fruits</p>
            </div>

            <div class="bg-white/80 backdrop-blur-md rounded-2xl p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow text-center">
                <div class="text-3xl sm:text-4xl font-extrabold text-[#543b1d] tracking-tight">0%</div>
                <div class="text-xs font-bold text-stone-900 mt-1 uppercase tracking-wider">Refined Sugar or Gums</div>
                <p class="text-[11px] text-stone-500 mt-1">Zero maltodextrin or artificial flavors</p>
            </div>

            <div class="bg-white/80 backdrop-blur-md rounded-2xl p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow text-center">
                <div class="text-3xl sm:text-4xl font-extrabold text-[#538311] tracking-tight">100%</div>
                <div class="text-xs font-bold text-stone-900 mt-1 uppercase tracking-wider">Cold Stone-Ground</div>
                <p class="text-[11px] text-stone-500 mt-1">Slow low-RPM micro batch milling</p>
            </div>

            <div class="bg-white/80 backdrop-blur-md rounded-2xl p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow text-center">
                <div class="text-3xl sm:text-4xl font-extrabold text-[#543b1d] tracking-tight">10,000+</div>
                <div class="text-xs font-bold text-stone-900 mt-1 uppercase tracking-wider">Families Nourished</div>
                <p class="text-[11px] text-stone-500 mt-1">Across 28 states with 24h dispatch</p>
            </div>
        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SECTION: THE ORIGIN STORY (Editorial Side-by-Side)                         -->
<!-- ========================================================================= -->
<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Hero Imagery with Floating Pill Badges -->
            <div class="lg:col-span-6 relative">
                <div class="relative aspect-[4/3] rounded-3xl overflow-hidden shadow-xl bg-stone-100 group">
                    <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=1200&q=80" 
                         alt="Heritage Organic Grains" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/40 via-transparent to-transparent"></div>
                </div>

                <!-- Floating Authentic Craft Badge -->
                <div class="mt-4 sm:absolute sm:-bottom-6 sm:-left-6 bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-xl max-w-xs flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#538311]/25">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-stone-900 uppercase tracking-wider">Traditional Sathu Maavu</h4>
                        <p class="text-[11px] text-stone-500 mt-0.5">Grandmother's time-tested formulation</p>
                    </div>
                </div>
            </div>

            <!-- Right: The Narrative -->
            <div class="lg:col-span-6 space-y-6 pt-10 sm:pt-14 lg:pt-0">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10">
                    <span>The Awakening</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-bold text-stone-900 tracking-tight leading-tight">
                    Why Modern Breakfast Has Lost Its Soul
                </h2>

                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Walk down any supermarket cereal aisle and you will find brightly colored cartons boasting about &ldquo;multigrain goodness&rdquo; and &ldquo;essential vitamins.&rdquo; Turn those boxes around, and the reality is startling: up to 40% refined sugar, industrial maltodextrin fillers, bleached flours, and synthetic preservatives.
                </p>

                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Our grandparents did not rely on extruded flakes. Every morning, Indian households awoke to the soothing nutty aroma of <strong class="text-stone-800">Sathu Maavu</strong> — a wholesome porridge made from sprouted indigenous millets, slow-roasted grains, lentils, and sun-dried spices. It fueled toddlers taking their first steps, growing athletes, and hardworking elders alike.
                </p>

                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Health Mix was created to reclaim this unadulterated culinary heritage. We refuse shortcuts, artificial coloring, chemical flow agents, and sugar substitutes. Just 18 sacred ingredients, sprouted with patience and stone-ground with love.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 bg-white px-3.5 py-1.5 rounded-full shadow-sm">
                        <i class="fa-solid fa-check text-sm text-[#538311]"></i>
                        100% Whole Food
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 bg-white px-3.5 py-1.5 rounded-full shadow-sm">
                        <i class="fa-solid fa-check text-sm text-[#538311]"></i>
                        Easy on Sensitive Tummies
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 bg-white px-3.5 py-1.5 rounded-full shadow-sm">
                        <i class="fa-solid fa-check text-sm text-[#538311]"></i>
                        Clean Sustained Energy
                    </span>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ========================================================================= -->
<!-- SECTION: THE SCIENCE OF SPROUTING (4-Step Artisanal Process)              -->
<!-- ========================================================================= -->
<section class="py-12 sm:py-16 bg-gradient-to-b from-[#f6faee] via-[#edf5e3]/60 to-[#f6faee]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                <span>Biological Alchemy</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 mt-2 tracking-tight">
                Why Sprouting Changes Everything
            </h2>
            <p class="text-stone-600 text-sm sm:text-base mt-3 leading-relaxed">
                Raw, dormant grains protect themselves with anti-nutrients like phytic acid. Germination awakens dormant life, breaking down anti-nutrients and tripling bioavailability.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Step 1 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#538311]/20 to-[#538311]/5 text-[#538311] font-bold text-sm flex items-center justify-center">
                            01
                        </span>
                        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider">48 Hours</span>
                    </div>

                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                        Spring-Water Germination
                    </h3>

                    <p class="text-xs text-stone-600 mt-2.5 leading-relaxed">
                        Each grain is soaked in RO-filtered water and naturally germinated until tender sprouts emerge, dismantling phytates and activating digestive enzymes.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-semibold text-[#538311]">
                    <i class="fa-solid fa-bolt text-sm"></i>
                    <span>Unlocks Bioavailable Iron</span>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#543b1d]/20 to-[#543b1d]/5 text-[#543b1d] font-bold text-sm flex items-center justify-center">
                            02
                        </span>
                        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider">Hygienic</span>
                    </div>

                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                        Solar Muslin Drying
                    </h3>

                    <p class="text-xs text-stone-600 mt-2.5 leading-relaxed">
                        Sprouted grains are spread across sterile organic muslin cloths and dried under gentle natural sunlight to preserve delicate micronutrients and phytonutrients.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-semibold text-[#543b1d]">
                    <i class="fa-solid fa-sun text-sm"></i>
                    <span>Zero Mold &bull; Zero Humidity</span>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#538311]/20 to-[#538311]/5 text-[#538311] font-bold text-sm flex items-center justify-center">
                            03
                        </span>
                        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider">Individual</span>
                    </div>

                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                        Cast-Iron Slow Roasting
                    </h3>

                    <p class="text-xs text-stone-600 mt-2.5 leading-relaxed">
                        Because each grain has a unique density, every single one of the 18 ingredients is individually slow-roasted on heavy iron tawas to exact internal temperatures.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-semibold text-[#538311]">
                    <i class="fa-solid fa-fire text-sm"></i>
                    <span>Intense Nutty Aroma</span>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#543b1d]/20 to-[#543b1d]/5 text-[#543b1d] font-bold text-sm flex items-center justify-center">
                            04
                        </span>
                        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider">Cold-Ground</span>
                    </div>

                    <h3 class="text-lg font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                        Traditional Stone Pulverization
                    </h3>

                    <p class="text-xs text-stone-600 mt-2.5 leading-relaxed">
                        Unlike high-heat commercial steel pulverizers that scorch grain oils, our low-RPM stone mills grind gently, protecting living enzymes and heart-healthy dietary fiber.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-semibold text-[#543b1d]">
                    <i class="fa-solid fa-check text-sm"></i>
                    <span>Silky Smooth Texture</span>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- ========================================================================= -->
<!-- SECTION: THE 18 SACRED INGREDIENTS SHOWCASE (Interactive & Visual)        -->
<!-- ========================================================================= -->
<section class="py-14 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{ activeCategory: 'all' }">
    
    <!-- Section Header -->
    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
        <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
            <i class="fa-solid fa-circle-check text-xs text-[#538311]"></i>
            <span>100% Label Transparency</span>
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-stone-900 mt-2 tracking-tight">
            Nothing Hidden. Just 18 Superfoods.
        </h2>
        <p class="text-stone-600 text-sm sm:text-base mt-3 leading-relaxed">
            Every grain, pulse, seed, and dry fruit has a specific medicinal purpose rooted in classical Siddha and Ayurvedic dietary traditions.
        </p>

        <!-- Interactive Category Switcher Pills -->
        <div class="flex flex-wrap sm:flex-nowrap items-center justify-start sm:justify-center gap-2 pt-8 overflow-x-auto pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 no-scrollbar">
            <button type="button" 
                    @click="activeCategory = 'all'" 
                    :class="activeCategory === 'all' ? 'bg-gradient-to-r from-[#538311] to-[#6da816] text-white shadow-md shadow-[#538311]/25 scale-105' : 'bg-white/85 text-stone-700 hover:bg-white hover:text-stone-900 shadow-sm'"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5">
                <span>All 18 Ingredients</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeCategory === 'all' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">18</span>
            </button>

            <button type="button" 
                    @click="activeCategory = 'millets'" 
                    :class="activeCategory === 'millets' ? 'bg-gradient-to-r from-[#538311] to-[#6da816] text-white shadow-md shadow-[#538311]/25 scale-105' : 'bg-white/85 text-stone-700 hover:bg-white hover:text-stone-900 shadow-sm'"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5">
                <span>Ancient Millets</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeCategory === 'millets' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">5</span>
            </button>

            <button type="button" 
                    @click="activeCategory = 'grains'" 
                    :class="activeCategory === 'grains' ? 'bg-gradient-to-r from-[#543b1d] to-[#6d4b25] text-white shadow-md shadow-[#543b1d]/25 scale-105' : 'bg-white/85 text-stone-700 hover:bg-white hover:text-stone-900 shadow-sm'"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5">
                <span>Heirloom Grains</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeCategory === 'grains' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">4</span>
            </button>

            <button type="button" 
                    @click="activeCategory = 'pulses'" 
                    :class="activeCategory === 'pulses' ? 'bg-gradient-to-r from-[#538311] to-[#6da816] text-white shadow-md shadow-[#538311]/25 scale-105' : 'bg-white/85 text-stone-700 hover:bg-white hover:text-stone-900 shadow-sm'"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5">
                <span>Sprouted Pulses</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeCategory === 'pulses' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">4</span>
            </button>

            <button type="button" 
                    @click="activeCategory = 'nuts'" 
                    :class="activeCategory === 'nuts' ? 'bg-gradient-to-r from-[#543b1d] to-[#6d4b25] text-white shadow-md shadow-[#543b1d]/25 scale-105' : 'bg-white/85 text-stone-700 hover:bg-white hover:text-stone-900 shadow-sm'"
                    class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5">
                <span>Nuts &amp; Spices</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeCategory === 'nuts' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-600'">5</span>
            </button>
        </div>
    </div>

    <!-- 18 Ingredients Visual Grid (Clean 3-Column Responsive Layout) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        
        <!-- 1. Finger Millet -->
        <div x-show="activeCategory === 'all' || activeCategory === 'millets'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Ancient Millet &bull; 01
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Ragi / Kezhvaragu
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Finger Millet
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Contains 10x the calcium of milk, essential for growing children and bone mineral density in adults.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Calcium Powerhouse</span>
                <span class="text-[11px] text-stone-400">Low Glycemic Index</span>
            </div>
        </div>

        <!-- 2. Pearl Millet -->
        <div x-show="activeCategory === 'all' || activeCategory === 'millets'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Ancient Millet &bull; 02
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Bajra / Kambu
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Pearl Millet
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Rich in iron, zinc, and magnesium. Naturally combats fatigue and provides sustained all-day physical energy.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Iron &amp; Energy</span>
                <span class="text-[11px] text-stone-400">Folic Acid Rich</span>
            </div>
        </div>

        <!-- 3. Foxtail Millet -->
        <div x-show="activeCategory === 'all' || activeCategory === 'millets'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Ancient Millet &bull; 03
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Thinai
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Foxtail Millet
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    A revered nerve tonic packed with Vitamin B12, supporting memory, cognitive acuity, and a steady heart.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Nerve &amp; Heart Health</span>
                <span class="text-[11px] text-stone-400">B-Complex Vitamins</span>
            </div>
        </div>

        <!-- 4. Little Millet -->
        <div x-show="activeCategory === 'all' || activeCategory === 'millets'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Ancient Millet &bull; 04
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Samai
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Little Millet
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Packed with natural tannins, polyphenols, and dietary fiber that nourish healthy intestinal microbiome flora.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Gut Microbiome</span>
                <span class="text-[11px] text-stone-400">Polyphenol Rich</span>
            </div>
        </div>

        <!-- 5. Kodo Millet -->
        <div x-show="activeCategory === 'all' || activeCategory === 'millets'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Ancient Millet &bull; 05
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Varagu
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Kodo Millet
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Ancient low-glycemic grain that stabilizes morning glucose spikes and delivers lasting feeling of lightness.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Sugar Regulator</span>
                <span class="text-[11px] text-stone-400">Light Digestion</span>
            </div>
        </div>

        <!-- 6. Traditional Red Rice -->
        <div x-show="activeCategory === 'all' || activeCategory === 'grains'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Heirloom Grain &bull; 06
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Mappillai Samba / Red Rice
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Traditional Red Rice
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Loaded with deep red anthocyanin antioxidants that fight oxidative stress and strengthen natural immunity.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Anthocyanin Shield</span>
                <span class="text-[11px] text-stone-400">Zero Polishing</span>
            </div>
        </div>

        <!-- 7. Sprouted Whole Wheat -->
        <div x-show="activeCategory === 'all' || activeCategory === 'grains'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Heirloom Grain &bull; 07
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Godhumai (Sprouted)
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Sprouted Whole Wheat
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Sprouting pre-digests gluten and starches, unlocking essential dietary fiber without heaviness or bloating.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Pre-Digested Starches</span>
                <span class="text-[11px] text-stone-400">Dietary Fiber</span>
            </div>
        </div>

        <!-- 8. Pearl Barley -->
        <div x-show="activeCategory === 'all' || activeCategory === 'grains'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Heirloom Grain &bull; 08
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Jau / Barli
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Pearl Barley
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Celebrated in Ayurveda for its body-cooling properties and soluble beta-glucan fiber that supports cardiovascular health.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Cooling Beta-Glucan</span>
                <span class="text-[11px] text-stone-400">Heart Health</span>
            </div>
        </div>

        <!-- 9. Country Corn -->
        <div x-show="activeCategory === 'all' || activeCategory === 'grains'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Heirloom Grain &bull; 09
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Makka Cholam
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Country Corn
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Non-GMO indigenous maize roasted to perfection, rich in lutein and zeaxanthin for vision and cell protection.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Lutein &amp; Vision</span>
                <span class="text-[11px] text-stone-400">Non-GMO Heirloom</span>
            </div>
        </div>

        <!-- 10. Sprouted Green Moong -->
        <div x-show="activeCategory === 'all' || activeCategory === 'pulses'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Sprouted Pulse &bull; 10
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Pachai Payaru
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Sprouted Green Moong
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Germination triples vitamin C and unlocks complete bioavailable plant protein with zero gas or heaviness.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Living Plant Protein</span>
                <span class="text-[11px] text-stone-400">Triple Bioavailability</span>
            </div>
        </div>

        <!-- 11. Black Urad Dal -->
        <div x-show="activeCategory === 'all' || activeCategory === 'pulses'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Sprouted Pulse &bull; 11
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Karuppu Ulundhu
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Black Urad Dal
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Whole unpolished black gram prized in South Indian heritage for spine strength, joint lubrication, and vitality.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Spine &amp; Joint Strength</span>
                <span class="text-[11px] text-stone-400">Unpolished Skin</span>
            </div>
        </div>

        <!-- 12. Roasted Bengal Gram -->
        <div x-show="activeCategory === 'all' || activeCategory === 'pulses'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Sprouted Pulse &bull; 12
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Pottukadalai
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Roasted Bengal Gram
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Crisp roasted split chickpea that provides steady satiety, preventing mid-morning sugar cravings.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Sustained Satiety</span>
                <span class="text-[11px] text-stone-400">Lean Protein</span>
            </div>
        </div>

        <!-- 13. Sprouted Horse Gram -->
        <div x-show="activeCategory === 'all' || activeCategory === 'pulses'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#538311] bg-[#538311]/10 px-2.5 py-0.5 rounded-full">
                        Sprouted Pulse &bull; 13
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Kollu
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#538311] transition-colors leading-snug">
                    Sprouted Horse Gram
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Legendary Ayurvedic warrior grain that stimulates natural metabolic heat and assists healthy weight management.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#538311]">Metabolism Booster</span>
                <span class="text-[11px] text-stone-400">Thermogenic Pulse</span>
            </div>
        </div>

        <!-- 14. California Almonds -->
        <div x-show="activeCategory === 'all' || activeCategory === 'nuts'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Nuts &amp; Spices &bull; 14
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Badam
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Whole Almonds
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Premium whole almonds bursting with natural Vitamin E, riboflavin, and healthy fats that support brain agility.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Brain &amp; Memory</span>
                <span class="text-[11px] text-stone-400">Natural Vitamin E</span>
            </div>
        </div>

        <!-- 15. Roasted Cashews -->
        <div x-show="activeCategory === 'all' || activeCategory === 'nuts'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Nuts &amp; Spices &bull; 15
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Mundhiri
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Roasted Cashews
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Imparts velvety natural creaminess while delivering heart-protective monounsaturated fats and dietary copper.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Velvety Texture</span>
                <span class="text-[11px] text-stone-400">Healthy Fats</span>
            </div>
        </div>

        <!-- 16. Green Cardamom -->
        <div x-show="activeCategory === 'all' || activeCategory === 'nuts'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Nuts &amp; Spices &bull; 16
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Elaichi / Elakkai
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Green Cardamom
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Pure hand-shelled cardamom pods with natural cineole that sparks saliva secretion and digestive fire (Agni).
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Aromatic Digestive</span>
                <span class="text-[11px] text-stone-400">Natural Flavor</span>
            </div>
        </div>

        <!-- 17. Dry Ginger -->
        <div x-show="activeCategory === 'all' || activeCategory === 'nuts'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Nuts &amp; Spices &bull; 17
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Sukku / Sonth
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Sun-Dried Ginger
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Soothes the gastrointestinal tract, eliminates gas, and facilitates deeper assimilation of minerals in the gut.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Gut Comfort</span>
                <span class="text-[11px] text-stone-400">Gingerols Tonic</span>
            </div>
        </div>

        <!-- 18. Watermelon Seeds -->
        <div x-show="activeCategory === 'all' || activeCategory === 'nuts'" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 translate-y-2" 
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-3xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold tracking-wider uppercase text-[#543b1d] bg-[#543b1d]/10 px-2.5 py-0.5 rounded-full">
                        Nuts &amp; Spices &bull; 18
                    </span>
                    <span class="text-xs font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full">
                        Tharboos Vidhai
                    </span>
                </div>
                <h3 class="text-base font-bold text-stone-900 group-hover:text-[#543b1d] transition-colors leading-snug">
                    Watermelon Seeds
                </h3>
                <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">
                    Dense in zinc, copper, and plant phytosterols that nourish immune cellular defenses and glowing skin.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-[#543b1d]">Zinc &amp; Immunity</span>
                <span class="text-[11px] text-stone-400">Plant Phytosterols</span>
            </div>
        </div>

    </div>

    <!-- Bottom Reassurance Banner -->
    <div class="mt-10 rounded-2xl bg-[#538311]/5 p-5 text-center flex flex-wrap items-center justify-center gap-6 text-xs text-stone-700">
        <span class="inline-flex items-center gap-1.5 font-semibold">
            <i class="fa-solid fa-check text-sm text-[#538311]"></i>
            100% Certified Chemical-Free
        </span>
        <span class="inline-flex items-center gap-1.5 font-semibold">
            <i class="fa-solid fa-check text-sm text-[#538311]"></i>
            Slow-Roasted on Heavy Cast Iron
        </span>
        <span class="inline-flex items-center gap-1.5 font-semibold">
            <i class="fa-solid fa-check text-sm text-[#538311]"></i>
            Zero Added Sugar or Synthetic Gums
        </span>
        <span class="inline-flex items-center gap-1.5 font-semibold">
            <i class="fa-solid fa-check text-sm text-[#538311]"></i>
            Ancient Siddha &amp; Ayurvedic Formulation
        </span>
    </div>

</section>


<!-- ========================================================================= -->
<!-- SECTION: OUR UNCOMPROMISING QUALITY PROMISE                               -->
<!-- ========================================================================= -->
<section class="py-12 sm:py-16 bg-white/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-12">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-[#538311] bg-[#538311]/10">
                <span>Certified Standard</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-bold text-stone-900 mt-2 tracking-tight">
                Our Three Non-Negotiable Standards
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="rounded-3xl p-8 bg-gradient-to-br from-white to-[#f6faee] shadow-sm hover:shadow-lg transition-all">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shadow-md shadow-[#538311]/25 mb-5">
                    <i class="fa-solid fa-globe text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-stone-900 leading-snug">Regenerative Farmer Partnerships</h3>
                <p class="text-xs sm:text-sm text-stone-600 mt-2.5 leading-relaxed">
                    We do not source grains from anonymous industrial commodity brokers. We work directly with chemical-free smallholder farmer collectives in Tamil Nadu and Karnataka, paying fair premiums.
                </p>
            </div>

            <div class="rounded-3xl p-8 bg-gradient-to-br from-white to-[#f6faee] shadow-sm hover:shadow-lg transition-all">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#543b1d] to-[#6d4b25] text-white flex items-center justify-center shadow-md shadow-[#543b1d]/25 mb-5">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-stone-900 leading-snug">Third-Party Lab Tested Pure</h3>
                <p class="text-xs sm:text-sm text-stone-600 mt-2.5 leading-relaxed">
                    Every batch undergoes comprehensive testing at accredited testing laboratories for aflatoxins, heavy metals, pesticide residues, and microbial safety. FSSAI-certified for absolute confidence.
                </p>
            </div>

            <div class="rounded-3xl p-8 bg-gradient-to-br from-white to-[#f6faee] shadow-sm hover:shadow-lg transition-all">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#538311] to-[#6da816] text-white flex items-center justify-center shadow-md shadow-[#538311]/25 mb-5">
                    <i class="fa-solid fa-ban text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-stone-900 leading-snug">Zero Fillers &bull; Zero Gums</h3>
                <p class="text-xs sm:text-sm text-stone-600 mt-2.5 leading-relaxed">
                    Commercial brands dilute powders with cheap milk solids, sugar, and maltodextrin. Our product is 100% whole grains and roasted nuts — nothing added, nothing extracted.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- ========================================================================= -->
<!-- SECTION: LUXURY CALL-TO-ACTION                                            -->
<!-- ========================================================================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="relative rounded-3xl overflow-hidden p-8 sm:p-12 lg:p-16 text-center shadow-2xl"
         style="background: linear-gradient(135deg, #24370f 0%, #17240a 50%, #301f0c 100%);">
        
        <!-- Ambient radial glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#538311]/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl mx-auto space-y-6">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-lime-300 bg-white/10 backdrop-blur-md">
                <span>Heritage in Every Scoop</span>
            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight leading-tight">
                Nourish Your Family the Way Nature Intended
            </h2>

            <p class="text-stone-300 text-sm sm:text-base leading-relaxed">
                Handcrafted in micro batches, slow-roasted, and shipped directly to your doorstep. Free delivery across India on orders above ₹499.
            </p>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('products.index') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-[#538311] via-[#659e15] to-[#78bd19] hover:from-[#436b0d] hover:to-[#538311] text-white font-bold text-sm shadow-xl hover:shadow-2xl hover:scale-105 active:scale-95 transition-all">
                    <span>Explore Products</span>
                    <i class="fa-solid fa-arrow-right text-sm ml-2"></i>
                </a>

                <a href="{{ route('recipes.index') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold text-sm backdrop-blur-md transition-all">
                    <span>View Porridge Recipes &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
