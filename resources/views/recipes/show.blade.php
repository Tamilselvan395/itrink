@extends('layouts.storefront')

@section('title', ($recipe->seo_title ?? $recipe->title) . ' — Health Mix Recipes')
@section('meta_description', $recipe->seo_description ?? $recipe->short_description)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-stone-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-stone-900">Home</a>
        <span>/</span>
        <a href="{{ route('recipes.index') }}" class="hover:text-stone-900">Recipes</a>
        <span>/</span>
        <span class="text-stone-800 font-semibold truncate">{{ $recipe->title }}</span>
    </nav>

    <!-- Header & Hero Image -->
    <div class="space-y-6">
        @if($recipe->category)
            <span class="inline-block bg-[#538311] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                {{ $recipe->category->name }}
            </span>
        @endif

        <h1 class="font-serif-display text-3xl sm:text-5xl font-bold text-stone-900 tracking-tight leading-tight">
            {{ $recipe->title }}
        </h1>

        <p class="text-base text-stone-600 leading-relaxed">
            {{ $recipe->short_description }}
        </p>

        <!-- Meta Bar -->
        <div class="flex flex-wrap items-center gap-6 py-4 border-y border-stone-200 text-xs sm:text-sm text-stone-700">
            <div>
                <span class="text-stone-400 block text-xs">Prep Time</span>
                <span class="font-bold text-stone-900">{{ $recipe->prep_time_minutes }} mins</span>
            </div>
            <div>
                <span class="text-stone-400 block text-xs">Cook Time</span>
                <span class="font-bold text-stone-900">{{ $recipe->cook_time_minutes }} mins</span>
            </div>
            <div>
                <span class="text-stone-400 block text-xs">Total Duration</span>
                <span class="font-bold text-stone-900">{{ $recipe->total_time_minutes }} mins</span>
            </div>
            <div>
                <span class="text-stone-400 block text-xs">Yield</span>
                <span class="font-bold text-stone-900">{{ $recipe->servings }}</span>
            </div>
        </div>

        <div class="rounded-3xl overflow-hidden aspect-[16/9] shadow-lg">
            <img src="{{ $recipe->image }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
        </div>
    </div>

    <!-- Ingredients & Instructions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-10 mt-12 items-start">
        
        <!-- Ingredients (5 cols) -->
        <div class="md:col-span-5 bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 shadow-sm space-y-4">
            <h2 class="font-serif-display text-xl font-bold text-stone-900 pb-3 border-b border-stone-100 flex items-center gap-2">
                <span>🥣</span> Ingredients
            </h2>

            <ul class="space-y-3 text-xs sm:text-sm text-stone-700">
                @foreach($recipe->ingredients as $ingredient)
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#538311] font-bold mt-0.5">•</span>
                        <span>{{ $ingredient }}</span>
                    </li>
                @endforeach
            </ul>

            <!-- Related Product Callout -->
            @if($recipe->product)
                <div class="mt-6 pt-6 border-t border-stone-100 bg-[#f6faee] p-4 rounded-2xl">
                    <span class="text-[11px] uppercase font-bold text-stone-500 block">Made With:</span>
                    <h3 class="text-xs font-bold text-stone-900 mt-1">{{ $recipe->product->name }}</h3>
                    <a href="{{ route('products.show', $recipe->product->slug) }}" class="mt-2 inline-flex items-center text-xs font-bold text-[#538311] hover:underline">
                        Get Health Mix &rarr;
                    </a>
                </div>
            @endif
        </div>

        <!-- Instructions Steps (7 cols) -->
        <div class="md:col-span-7 space-y-6">
            <h2 class="font-serif-display text-2xl font-bold text-stone-900 flex items-center gap-2">
                <span>🍳</span> Preparation Method
            </h2>

            <div class="space-y-6">
                @foreach($recipe->instructions as $index => $step)
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full bg-[#538311] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            {{ $index + 1 }}
                        </div>
                        <p class="text-stone-700 text-sm leading-relaxed pt-1">
                            {{ $step }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
