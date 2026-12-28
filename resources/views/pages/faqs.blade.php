@extends('layouts.storefront')

@section('title', 'Frequently Asked Questions — Health Mix')
@section('meta_description', 'Common questions about Health Mix: age suitability, shelf life, sprouting benefits, and preparation tips.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    
    <div class="mb-12 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">Support</span>
        <h1 class="font-serif-display text-4xl sm:text-5xl font-bold text-stone-900 mt-3 tracking-tight">Frequently Asked Questions</h1>
        <p class="text-stone-600 text-sm sm:text-base mt-2">Everything you need to know about our ingredients, brewing methods, and shelf life.</p>
    </div>

    <div class="space-y-4" x-data="{ activeAccordion: null }">
        @php
            $faqs = [
                [
                    'q' => 'Who can consume Health Mix?',
                    'a' => 'Health Mix is gentle and wholesome for all age groups. It is ideal for babies above 8 months (as a smooth, well-boiled porridge), school children, busy working professionals, pregnant & lactating mothers, and elderly family members seeking light, easily digestible nourishment.'
                ],
                [
                    'q' => 'Why is sprouted health mix superior to regular multigrain powders?',
                    'a' => 'Sprouting activates dormant enzymes, reduces anti-nutritional phytic acid, multiplies vitamins (especially B-complex and C), and breaks down complex starches into simpler sugars. This ensures your body absorbs maximum iron, calcium, and minerals without bloating or indigestion.'
                ],
                [
                    'q' => 'Is there any added white sugar or preservatives?',
                    'a' => 'None whatsoever! Health Mix is 100% free from refined white sugar, artificial colors, chemical preservatives, synthetic vitamins, and maltodextrin. You can naturally sweeten it using raw country jaggery, honey, dates, or enjoy it savory with a pinch of rock salt.'
                ],
                [
                    'q' => 'How long does one jar last and what is the shelf life?',
                    'a' => 'Because all 18 grains are slow-roasted before stone milling, the natural shelf life is 9 months from the date of manufacturing when stored in a cool, dry place inside an airtight jar. A 500g jar provides approximately 16 to 18 daily servings.'
                ],
                [
                    'q' => 'What are the delivery charges and timelines?',
                    'a' => 'All orders above ₹499 qualify for FREE delivery across India. Orders are dispatched within 24 business hours and typically arrive within 2 to 4 days in metro areas and 4 to 6 days across the rest of India.'
                ],
            ];
        @endphp

        @foreach($faqs as $i => $faq)
            <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm">
                <button type="button" 
                        @click="activeAccordion = (activeAccordion === {{ $i }} ? null : {{ $i }})" 
                        class="w-full text-left p-6 flex items-center justify-between font-bold text-stone-900 text-sm sm:text-base">
                    <span>{{ $faq['q'] }}</span>
                    <span class="text-xl text-[#538311] ml-4 font-bold" x-text="activeAccordion === {{ $i }} ? '−' : '+'">+</span>
                </button>
                <div x-show="activeAccordion === {{ $i }}" x-cloak class="px-6 pb-6 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-100 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
