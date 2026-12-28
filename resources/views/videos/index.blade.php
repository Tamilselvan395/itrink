@extends('layouts.storefront')

@section('title', 'Video Guides & Stories — Health Mix')
@section('meta_description', 'Watch visual preparation tutorials, pediatrician insights, and farm-to-jar videos for Health Mix.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    
    <div class="mb-12 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">Video Guides</span>
        <h1 class="font-serif-display text-4xl sm:text-5xl font-bold text-stone-900 mt-3 tracking-tight">Watch & Learn</h1>
        <p class="text-stone-600 text-sm sm:text-base mt-2">Visual guides showing you how to cook traditional porridge, make power smoothies, and why sprouted whole grains are essential.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($videos as $video)
            <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                <div class="relative aspect-video overflow-hidden bg-stone-900 cursor-pointer"
                     @click="openVideo('{{ $video->embed_url }}')">
                    <img src="{{ $video->thumbnail_image }}" alt="{{ $video->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-stone-950/30 group-hover:bg-stone-950/10 transition-colors flex items-center justify-center">
                        <div class="w-14 h-14 rounded-full bg-[#538311] text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <span class="ml-1 text-lg">▶</span>
                        </div>
                    </div>
                    @if($video->duration)
                        <span class="absolute bottom-3 right-3 bg-black/80 text-white text-xs font-semibold px-2 py-0.5 rounded-md">
                            {{ $video->duration }}
                        </span>
                    @endif
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h2 class="font-bold text-lg text-stone-900 leading-snug group-hover:text-[#538311] transition-colors">
                            {{ $video->title }}
                        </h2>
                        @if($video->description)
                            <p class="text-xs text-stone-600 mt-2 leading-relaxed">
                                {{ $video->description }}
                            </p>
                        @endif
                    </div>
                    <button type="button" 
                            @click="openVideo('{{ $video->embed_url }}')" 
                            class="mt-4 text-xs font-bold text-[#538311] hover:underline flex items-center gap-1 self-start">
                        Watch Full Video &rarr;
                    </button>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
