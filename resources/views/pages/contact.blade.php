@extends('layouts.storefront')

@section('title', 'Contact Us — Health Mix Customer Care')
@section('meta_description', 'Get in touch with the Health Mix customer support team for inquiries, bulk orders, or product guidance.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    
    <div class="mb-12 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-bold tracking-widest text-[#538311] bg-[#538311]/15 px-3 py-1 rounded-full">Support</span>
        <h1 class="font-serif-display text-4xl sm:text-5xl font-bold text-stone-900 mt-3 tracking-tight">We’re Here to Help</h1>
        <p class="text-stone-600 text-sm sm:text-base mt-2">Have a question about our sprouted mix, brewing methods, or an existing order? Send us a message.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Contact Info (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-stone-200/80 p-8 shadow-sm space-y-8">
            <h2 class="font-serif-display text-2xl font-bold text-stone-900">Reach Out Directly</h2>

            <div class="space-y-6 text-sm text-stone-700">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-[#538311]/10 text-[#538311] flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <span class="text-xs text-stone-400 font-bold block uppercase tracking-wider">Phone Support</span>
                        @php $phone = \App\Models\Setting::get('contact_phone', '+91 98765 43210'); @endphp
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $phone) }}" class="text-base font-bold text-stone-900 hover:text-[#538311]">{{ $phone }}</a>
                        <p class="text-xs text-stone-400 mt-0.5">{{ \App\Models\Setting::get('contact_hours', 'Mon–Sat, 9:00 AM – 6:00 PM IST') }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-[#538311]/10 text-[#538311] flex items-center justify-center text-base shrink-0">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <div>
                        <span class="text-xs text-stone-400 font-bold block uppercase tracking-wider">Email Us</span>
                        @php $email = \App\Models\Setting::get('contact_email', 'care@healthmix.com'); @endphp
                        <a href="mailto:{{ $email }}" class="text-base font-bold text-stone-900 hover:text-[#538311]">{{ $email }}</a>
                        <p class="text-xs text-stone-400 mt-0.5">We reply within 24 business hours</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-[#538311]/10 text-[#538311] flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <span class="text-xs text-stone-400 font-bold block uppercase tracking-wider">Facility Address</span>
                        <p class="text-xs text-stone-700 leading-relaxed mt-1">
                            {{ \App\Models\Setting::get('contact_address', 'Plot 42, Organic Agro Valley, Coimbatore, Tamil Nadu, 641001, India') }}
                        </p>
                        @if($mapUrl = \App\Models\Setting::get('google_map_url'))
                            <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#538311] hover:underline mt-2">
                                <i class="fa-solid fa-diamond-turn-right"></i>
                                <span>Open in Google Maps</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- FSSAI Note -->
            <div class="p-4 rounded-2xl bg-[#f6faee] border border-stone-100 text-xs text-stone-600">
                <span class="font-bold text-stone-900 block">FSSAI License No: {{ \App\Models\Setting::get('fssai_license', '12423999000123') }}</span>
                <span>Third-party tested for zero aflatoxins, heavy metals, and synthetic preservatives.</span>
            </div>
        </div>

        <!-- Contact Form (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-10 shadow-sm">
            <h2 class="font-serif-display text-2xl font-bold text-stone-900 mb-6">Send an Inquiry</h2>

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Your Full Name *</label>
                        <input type="text" name="name" required class="w-full text-xs px-3.5 py-3 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Email Address *</label>
                        <input type="email" name="email" required class="w-full text-xs px-3.5 py-3 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+91" class="w-full text-xs px-3.5 py-3 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Subject *</label>
                        <input type="text" name="subject" required placeholder="e.g. Order Status, Bulk Order" class="w-full text-xs px-3.5 py-3 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Your Message *</label>
                    <textarea name="message" rows="5" required placeholder="How can we assist you today?" class="w-full text-xs px-3.5 py-3 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311]"></textarea>
                </div>

                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#538311] hover:bg-[#436b0d] text-white text-xs font-semibold shadow-md transition-all">
                    Send Message &rarr;
                </button>
            </form>
        </div>

    </div>

    @if($mapEmbedUrl = \App\Models\Setting::get('google_map_embed_url'))
        <div class="mt-12 bg-white rounded-3xl border border-stone-200/80 p-3 shadow-sm overflow-hidden">
            <iframe
                src="{{ $mapEmbedUrl }}"
                class="w-full h-80 sm:h-96 rounded-2xl border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </div>
    @endif

</div>
@endsection
