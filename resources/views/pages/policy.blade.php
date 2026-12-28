@extends('layouts.storefront')

@section('title', $title . ' — Health Mix')
@section('meta_description', 'Official ' . $title . ' for Health Mix e-commerce platform.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 lg:py-16">
    
    <div class="mb-8 sm:mb-10 text-center">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">
            {{ $badge ?? 'Legal Documentation' }}
        </span>
        <h1 class="font-serif-display text-3xl sm:text-4xl font-bold text-stone-900 mt-3 tracking-tight">
            {{ $title }}
        </h1>
        <p class="text-stone-400 text-xs mt-2">Last Updated: {{ $updated_at }}</p>
    </div>

    <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-10 lg:p-12 shadow-sm prose prose-stone max-w-none text-stone-700 text-sm leading-relaxed space-y-4">
        {!! $policy->content !!}
    </div>

</div>
@endsection
