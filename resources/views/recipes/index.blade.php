@extends('layouts.storefront')

@section('title', 'Wholesome Healthy Recipes — Health Mix')
@section('meta_description', 'Discover nutritious, wholesome culinary recipes made with Health Mix sprouted powder — smoothies, porridges, and energy balls.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    
    <div class="mb-10 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">Culinary Ideas</span>
        <h1 class="font-serif-display text-4xl sm:text-5xl font-bold text-stone-900 mt-3 tracking-tight">Wholesome Recipes</h1>
        <p class="text-stone-600 text-sm sm:text-base mt-2">Nourishing recipes for every hour of the day, designed to maximize nutrient absorption and taste.</p>
    </div>

    <!-- Category Filter Tabs -->
    <div class="flex items-center justify-center gap-2 flex-wrap mb-10">
        <a href="{{ route('recipes.index') }}" 
           class="px-4 py-2 rounded-full text-xs font-semibold transition-all {{ !request('category') ? 'bg-[#538311] text-white shadow-sm' : 'bg-white border border-stone-200 text-stone-700 hover:bg-stone-50' }}">
            All Recipes
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('recipes.index', ['category' => $cat->slug]) }}" 
               class="px-4 py-2 rounded-full text-xs font-semibold transition-all {{ request('category') === $cat->slug ? 'bg-[#538311] text-white shadow-sm' : 'bg-white border border-stone-200 text-stone-700 hover:bg-stone-50' }}">
                {{ $cat->name }} ({{ $cat->recipes_count }})
            </a>
        @endforeach
    </div>

    <!-- Recipes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($recipes as $recipe)
            <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                <div class="relative aspect-[4/3] overflow-hidden bg-stone-100">
                    <img src="{{ $recipe->image }}" 
                         alt="{{ $recipe->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @if($recipe->category)
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-stone-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            {{ $recipe->category->name }}
                        </span>
                    @endif
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-4 text-xs text-stone-500 mb-3">
                            <span>⏱ {{ $recipe->total_time_minutes }} mins</span>
                            <span>•</span>
                            <span>👥 {{ $recipe->servings }}</span>
                        </div>

                        <h2 class="font-serif-display text-xl font-bold text-stone-900 leading-snug group-hover:text-[#538311] transition-colors">
                            <a href="{{ route('recipes.show', $recipe->slug) }}">{{ $recipe->title }}</a>
                        </h2>

                        <p class="text-xs text-stone-600 mt-2 line-clamp-2 leading-relaxed">
                            {{ $recipe->short_description }}
                        </p>
                    </div>

                    <div class="pt-5 mt-4 border-t border-stone-100 flex items-center justify-between">
                        <a href="{{ route('recipes.show', $recipe->slug) }}" class="text-xs font-bold text-[#538311] hover:underline flex items-center gap-1">
                            View Full Recipe &rarr;
                        </a>
                        <span class="text-[11px] text-stone-400">100% Natural</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center">
                <p class="text-base font-semibold text-stone-700">No recipes found in this category.</p>
                <a href="{{ route('recipes.index') }}" class="mt-4 inline-block text-xs font-bold text-[#538311] underline">View All Recipes</a>
            </div>
        @endforelse
    </div>

    @if($recipes->hasPages())
        <div class="mt-12">
            {{ $recipes->links() }}
        </div>
    @endif

</div>
@endsection
