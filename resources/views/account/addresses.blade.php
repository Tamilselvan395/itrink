@extends('layouts.storefront')

@section('title', 'Manage Addresses — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-stone-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}" class="hover:text-[#538311]">My Account</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">Manage Addresses</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
            {{-- Sidebar Nav --}}
            @include('account.partials.sidebar')

            {{-- Main Content --}}
            <div class="lg:col-span-3 space-y-5"
                 x-data="{
                     showFormModal: false,
                     isEditing: false,
                     formAction: '{{ route('account.addresses.store') }}',
                     formData: {
                         type: 'home',
                         recipient_name: '',
                         phone: '',
                         street_address: '',
                         apartment_suite: '',
                         city: '',
                         state: '',
                         postal_code: '',
                         country: 'India'
                     },
                     openAdd() {
                         this.isEditing = false;
                         this.formAction = '{{ route('account.addresses.store') }}';
                         this.formData = {
                             type: 'home',
                             recipient_name: '{{ addslashes(auth()->user()->name) }}',
                             phone: '{{ addslashes(auth()->user()->phone ?? '') }}',
                             street_address: '',
                             apartment_suite: '',
                             city: '',
                             state: '',
                             postal_code: '',
                             country: 'India'
                         };
                         this.showFormModal = true;
                     },
                     openEdit(addr, updateUrl) {
                         this.isEditing = true;
                         this.formAction = updateUrl;
                         this.formData = {
                             type: addr.type || 'home',
                             recipient_name: addr.recipient_name || '',
                             phone: addr.phone || '',
                             street_address: addr.street_address || '',
                             apartment_suite: addr.apartment_suite || '',
                             city: addr.city || '',
                             state: addr.state || '',
                             postal_code: addr.postal_code || '',
                             country: addr.country || 'India'
                         };
                         this.showFormModal = true;
                     }
                 }">
                @if(session('success'))
                    <div class="bg-[#538311]/10 border border-[#538311]/30 text-[#538311] rounded-xl p-4 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-stone-200/70 space-y-5">
                    <h1 class="text-xl font-bold text-stone-900">Manage Addresses</h1>

                    {{-- Full-width + ADD A NEW ADDRESS Bar --}}
                    <button type="button"
                            @click="openAdd()"
                            class="w-full py-3.5 px-5 border border-stone-200 hover:border-[#538311] bg-white hover:bg-[#f6faee]/60 rounded-xl text-[#538311] font-bold text-xs sm:text-sm tracking-wide uppercase flex items-center gap-3 transition-all cursor-pointer">
                        <i class="fa-solid fa-plus text-sm"></i>
                        <span>Add a New Address</span>
                    </button>

                    {{-- Clean Stacked Address List --}}
                    @if($addresses->count() > 0)
                        <div class="border border-stone-200 rounded-xl divide-y divide-stone-200 bg-white">
                            @foreach($addresses as $addr)
                                <div class="p-5 relative hover:bg-stone-50/50 transition-colors" x-data="{ menuOpen: false }">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="space-y-1.5 pr-6">
                                            {{-- Address Type Tag + Default Pill --}}
                                            <div class="flex items-center gap-2">
                                                <span class="inline-block px-2 py-0.5 rounded bg-stone-100 text-stone-500 text-[10px] font-bold uppercase tracking-wider">
                                                    {{ strtoupper($addr->type === 'both' ? 'HOME' : $addr->type) }}
                                                </span>
                                                @if($addr->is_default)
                                                    <span class="inline-block px-2 py-0.5 rounded bg-[#538311]/15 text-[#538311] text-[10px] font-bold uppercase tracking-wider">
                                                        Default
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Name + Phone on one line --}}
                                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-bold text-stone-900 pt-0.5">
                                                <span>{{ $addr->recipient_name }}</span>
                                                <span>{{ $addr->phone }}</span>
                                            </div>

                                            {{-- Full Address with Bold PIN --}}
                                            <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                                                {{ $addr->street_address }}@if($addr->apartment_suite), {{ $addr->apartment_suite }}@endif, {{ $addr->city }}, {{ $addr->state }} - <strong class="font-bold text-stone-900">{{ $addr->postal_code }}</strong>
                                            </p>
                                        </div>

                                        {{-- 3-Dot Action Menu --}}
                                        <div class="relative shrink-0" @click.away="menuOpen = false">
                                            <button type="button"
                                                    @click="menuOpen = !menuOpen"
                                                    class="w-8 h-8 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 flex items-center justify-center transition-colors cursor-pointer"
                                                    aria-label="Address options">
                                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                                            </button>

                                            <div x-show="menuOpen"
                                                 x-cloak
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 class="absolute right-0 mt-1 w-40 bg-white rounded-xl shadow-lg border border-stone-200 py-1.5 z-20 text-xs font-medium">
                                                <button type="button"
                                                        @click="menuOpen = false; openEdit({{ Js::from($addr) }}, '{{ route('account.addresses.update', $addr) }}')"
                                                        class="w-full text-left px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#538311] flex items-center gap-2 cursor-pointer">
                                                    <i class="fa-regular fa-pen-to-square w-3.5"></i>
                                                    <span>Edit</span>
                                                </button>

                                                @if(!$addr->is_default)
                                                    <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="w-full text-left px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#538311] flex items-center gap-2 cursor-pointer">
                                                            <i class="fa-regular fa-circle-check w-3.5"></i>
                                                            <span>Set as Default</span>
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST" onsubmit="return confirm('Delete this address?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 flex items-center gap-2 cursor-pointer">
                                                        <i class="fa-regular fa-trash-can w-3.5"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 border border-dashed border-stone-200 rounded-xl">
                            <div class="w-14 h-14 rounded-full bg-[#538311]/10 text-[#538311] flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-location-dot text-xl"></i>
                            </div>
                            <h3 class="text-base font-bold text-stone-900 mb-1">No Addresses Saved</h3>
                            <p class="text-stone-500 text-xs">Click "Add a New Address" above to save your delivery location.</p>
                        </div>
                    @endif
                </div>

                {{-- Add / Edit Address Modal --}}
                <div x-show="showFormModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                    <div @click.away="showFormModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-xl max-h-[90vh] overflow-y-auto">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-stone-900" x-text="isEditing ? 'Edit Address' : 'Add a New Address'"></h3>
                            <button type="button" @click="showFormModal = false" class="text-stone-400 hover:text-stone-600 text-xl font-bold">&times;</button>
                        </div>

                        <form :action="formAction" method="POST" class="space-y-4">
                            @csrf
                            <template x-if="isEditing">
                                <input type="hidden" name="_method" value="PATCH">
                            </template>

                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Address Type</label>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="formData.type = 'home'" :class="formData.type === 'home' ? 'bg-[#538311] text-white border-[#538311]' : 'bg-white text-stone-700 border-stone-300'" class="px-4 py-1.5 rounded-lg border text-xs font-bold uppercase cursor-pointer transition">Home</button>
                                    <button type="button" @click="formData.type = 'work'" :class="formData.type === 'work' ? 'bg-[#538311] text-white border-[#538311]' : 'bg-white text-stone-700 border-stone-300'" class="px-4 py-1.5 rounded-lg border text-xs font-bold uppercase cursor-pointer transition">Work</button>
                                    <button type="button" @click="formData.type = 'other'" :class="formData.type === 'other' ? 'bg-[#538311] text-white border-[#538311]' : 'bg-white text-stone-700 border-stone-300'" class="px-4 py-1.5 rounded-lg border text-xs font-bold uppercase cursor-pointer transition">Other</button>
                                </div>
                                <input type="hidden" name="type" :value="formData.type">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">Full Name</label>
                                    <input type="text" name="recipient_name" x-model="formData.recipient_name" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="Ramesh Kumar">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">Phone Number</label>
                                    <input type="tel" name="phone" x-model="formData.phone" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="+91 98765 43210">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Street Address</label>
                                <input type="text" name="street_address" x-model="formData.street_address" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="Flat No, Building, Street, Area">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Apartment, Floor, Landmark (optional)</label>
                                <input type="text" name="apartment_suite" x-model="formData.apartment_suite" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="Near City Hospital, 3rd Floor">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">City</label>
                                    <input type="text" name="city" x-model="formData.city" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="Chennai">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">State</label>
                                    <input type="text" name="state" x-model="formData.state" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="Tamil Nadu">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">PIN Code</label>
                                    <input type="text" name="postal_code" x-model="formData.postal_code" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#538311] text-sm" placeholder="600001">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-stone-600 mb-1">Country</label>
                                    <input type="text" name="country" x-model="formData.country" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm bg-stone-50" readonly>
                                </div>
                            </div>

                            <div class="pt-2 flex items-center justify-end gap-3">
                                <button type="button" @click="showFormModal = false" class="px-4 py-2 border border-stone-300 text-stone-700 rounded-xl text-sm font-medium hover:bg-stone-50 cursor-pointer">Cancel</button>
                                <button type="submit" class="px-5 py-2 bg-[#538311] hover:bg-[#436b0d] text-white rounded-xl text-sm font-semibold transition cursor-pointer" x-text="isEditing ? 'Update Address' : 'Save Address'"></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
