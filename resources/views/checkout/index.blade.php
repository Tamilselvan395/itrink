@extends('layouts.storefront')

@section('title', 'Secure Checkout — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-[#538311]">Cart</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">Checkout</span>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-8">Secure Checkout</h1>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form id="checkout-form"
              action="{{ route('checkout.process') }}"
              method="POST"
              x-data="{
                  paymentMethod: '{{ old('payment_method', $razorpayEnabled ? 'razorpay' : 'cod') }}',
                  processing: false,
                  errorMsg: '',
                  async submitCheckout(formEl) {
                      if (this.paymentMethod !== 'razorpay') {
                          formEl.submit();
                          return;
                      }
                      if (this.processing) return;
                      this.processing = true;
                      this.errorMsg = '';
                      try {
                          const res = await fetch('{{ route('checkout.process') }}', {
                              method: 'POST',
                              headers: {
                                  'Accept': 'application/json',
                                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
                              },
                              body: new FormData(formEl)
                          });
                          const data = await res.json();
                          if (!res.ok || !data.success) {
                              this.errorMsg = data.message || 'Unable to initiate Razorpay payment. Please check your details.';
                              this.processing = false;
                              return;
                          }
                          if (typeof Razorpay === 'undefined') {
                              this.errorMsg = 'Razorpay checkout script failed to load. Please refresh and try again.';
                              this.processing = false;
                              return;
                          }
                          const self = this;
                          const rzp = new Razorpay({
                              key: data.key_id,
                              amount: data.amount,
                              currency: data.currency || 'INR',
                              name: 'Health Mix',
                              description: 'Order ' + data.order_number,
                              order_id: data.razorpay_order_id,
                              prefill: data.prefill || {},
                              theme: { color: '#538311' },
                              handler: async function (response) {
                                  try {
                                      const verifyRes = await fetch('{{ route('checkout.razorpay.verify') }}', {
                                          method: 'POST',
                                          headers: {
                                              'Content-Type': 'application/json',
                                              'Accept': 'application/json',
                                              'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                          },
                                          body: JSON.stringify({
                                              order_number: data.order_number,
                                              razorpay_order_id: response.razorpay_order_id,
                                              razorpay_payment_id: response.razorpay_payment_id,
                                              razorpay_signature: response.razorpay_signature
                                          })
                                      });
                                      const verifyData = await verifyRes.json();
                                      if (verifyRes.ok && verifyData.success && verifyData.redirect_url) {
                                          window.location.href = verifyData.redirect_url;
                                      } else {
                                          self.errorMsg = verifyData.message || 'Payment verification failed.';
                                          self.processing = false;
                                      }
                                  } catch (err) {
                                      self.errorMsg = 'Could not verify payment. Please contact support.';
                                      self.processing = false;
                                  }
                              },
                              modal: {
                                  ondismiss: function () {
                                      self.processing = false;
                                  }
                              }
                          });
                          rzp.open();
                      } catch (err) {
                          this.errorMsg = 'Network error starting payment. Please try again.';
                          this.processing = false;
                      }
                  }
              }"
              @submit.prevent="submitCheckout($el)">
            @csrf

            <div x-show="errorMsg" x-cloak class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl p-4 mb-6 text-sm flex items-center justify-between gap-3">
                <span x-text="errorMsg"></span>
                <button type="button" @click="errorMsg = ''" class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                {{-- Right: Order Summary Sidebar — shown first on mobile, sticky on desktop --}}
                <div class="lg:col-span-5 lg:order-last lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl p-5 sm:p-7 shadow-sm border border-stone-200/70">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Order Summary ({{ $totals['count'] }} items)</h2>

                        {{-- Item List --}}
                        <div class="divide-y divide-gray-100 max-h-48 lg:max-h-64 overflow-y-auto mb-5 pr-1">
                            @foreach($totals['items'] as $item)
                                <div class="py-3 flex items-center justify-between gap-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                            @if($item->product->images->isNotEmpty())
                                                <img src="{{ $item->product->images->first()->image_url }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-[#538311]/10">
                                                    <i class="fa-solid fa-sun text-base text-[#538311]"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 leading-snug text-xs sm:text-sm">{{ $item->product->name }}</p>
                                            @if($item->variant)
                                                <p class="text-xs text-[#543b1d]">{{ $item->variant->name }}</p>
                                            @endif
                                            <p class="text-xs text-gray-400">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-gray-900 text-sm shrink-0">₹{{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Promotional Coupon --}}
                        <div class="mb-5 pt-4 border-t border-gray-100"
                             x-data="{
                                 couponCode: '',
                                 couponError: '',
                                 couponBusy: false,
                                 async applyCoupon() {
                                     const code = this.couponCode.trim();
                                     if (!code) {
                                         this.couponError = 'Please enter a coupon code.';
                                         return;
                                     }
                                     this.couponBusy = true;
                                     this.couponError = '';
                                     try {
                                         const res = await fetch('{{ route('cart.coupon.apply') }}', {
                                             method: 'POST',
                                             headers: {
                                                 'Content-Type': 'application/json',
                                                 'Accept': 'application/json',
                                                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                             },
                                             body: JSON.stringify({ code })
                                         });
                                         const data = await res.json();
                                         if (res.ok && data.success) {
                                             window.location.reload();
                                         } else {
                                             this.couponError = data.message || 'Invalid or expired coupon code.';
                                         }
                                     } catch (e) {
                                         this.couponError = 'Unable to apply coupon. Please try again.';
                                     } finally {
                                         this.couponBusy = false;
                                     }
                                 },
                                 async removeCoupon() {
                                     this.couponBusy = true;
                                     this.couponError = '';
                                     try {
                                         const res = await fetch('{{ route('cart.coupon.remove') }}', {
                                             method: 'DELETE',
                                             headers: {
                                                 'Accept': 'application/json',
                                                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                             }
                                         });
                                         if (res.ok) {
                                             window.location.reload();
                                         }
                                     } catch (e) {
                                         this.couponError = 'Unable to remove coupon. Please try again.';
                                     } finally {
                                         this.couponBusy = false;
                                     }
                                 }
                             }">
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">Promotional Coupon</label>
                            @if(!empty($totals['coupon_code']))
                                <div class="flex items-center justify-between p-3 rounded-xl bg-[#538311]/10 border border-[#538311]/30 text-xs">
                                    <span class="font-bold text-[#538311]">&check; {{ $totals['coupon_code'] }} Applied</span>
                                    <button type="button"
                                            @click="removeCoupon()"
                                            :disabled="couponBusy"
                                            class="text-xs text-rose-600 font-bold hover:underline cursor-pointer disabled:opacity-50">
                                        Remove
                                    </button>
                                </div>
                            @else
                                <div class="flex gap-2">
                                    <input type="text"
                                           x-model="couponCode"
                                           @keydown.enter.prevent="applyCoupon()"
                                           placeholder="Enter coupon code"
                                           class="w-full text-xs px-3 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311]">
                                    <button type="button"
                                            @click="applyCoupon()"
                                            :disabled="couponBusy"
                                            class="px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition-colors shrink-0 cursor-pointer disabled:opacity-50">
                                        <span x-text="couponBusy ? '...' : 'Apply'"></span>
                                    </button>
                                </div>
                            @endif
                            <p x-show="couponError" x-cloak x-text="couponError" class="text-xs text-rose-600 mt-1.5"></p>
                        </div>

                        {{-- Cost Breakdown --}}
                        <div class="space-y-3 text-sm border-t border-gray-100 pt-4">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>₹{{ number_format($totals['subtotal'], 2) }}</span>
                            </div>

                            @if($totals['discount'] > 0)
                                <div class="flex justify-between text-[#538311] font-medium">
                                    <span>Discount ({{ $totals['coupon_code'] }})</span>
                                    <span>-₹{{ number_format($totals['discount'], 2) }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between text-gray-600">
                                <span>Delivery Charges</span>
                                <span>
                                    @if($totals['shipping'] == 0)
                                        <strong class="text-[#538311]">FREE</strong>
                                    @else
                                        ₹{{ number_format($totals['shipping'], 2) }}
                                    @endif
                                </span>
                            </div>

                            @if($totals['free_shipping_remaining'] > 0)
                                <p class="text-xs text-[#543b1d] bg-[#f6faee] p-2 rounded-lg text-center">
                                    Add ₹{{ number_format($totals['free_shipping_remaining'], 2) }} more for <strong>FREE Delivery</strong>!
                                </p>
                            @endif

                            <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                                <span class="text-base font-bold text-gray-900">Total Payable</span>
                                <span class="text-2xl font-bold text-[#543b1d]">₹{{ number_format($totals['total'], 2) }}</span>
                            </div>
                        </div>

                        {{-- Place Order Button — visible on desktop only; mobile uses sticky bar below --}}
                        <button type="submit"
                                :disabled="processing"
                                class="hidden lg:flex w-full mt-6 bg-[#538311] hover:bg-[#436b0d] text-white py-3.5 px-6 rounded-xl font-bold text-base transition-colors duration-200 shadow-md items-center justify-center gap-2 cursor-pointer disabled:opacity-70">
                            <span x-text="processing ? 'Processing...' : (paymentMethod === 'razorpay' ? 'Pay ₹{{ number_format($totals['total'], 2) }} via Razorpay' : 'Place Order (COD)')"></span>
                            <span>&rarr;</span>
                        </button>

                        <div class="hidden lg:block mt-4 text-center">
                            <p class="text-xs text-gray-400 flex items-center justify-center gap-1">
                                <i class="fa-solid fa-shield-halved text-xs text-[#538311]"></i>
                                100% Secure Checkout &bull; Fresh Batch Guarantee
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Left: Checkout Form --}}
                <div class="lg:col-span-7 space-y-6">

                    {{-- Unified Contact & Delivery Details --}}
                    <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-stone-200/70 space-y-6"
                         x-data="{
                             selectedAddressId: '{{ $defaultAddress?->id ?? ($savedAddresses->isNotEmpty() ? '' : 'new') }}',
                             selectAddress(addr) {
                                 this.selectedAddressId = String(addr.id);
                                 document.getElementById('street_address').value = addr.street_address || '';
                                 document.getElementById('apartment_suite').value = addr.apartment_suite || '';
                                 document.getElementById('city').value = addr.city || '';
                                 document.getElementById('state').value = addr.state || '';
                                 document.getElementById('postal_code').value = addr.postal_code || '';
                                 const saveBox = document.getElementById('save_address');
                                 if (saveBox) saveBox.checked = false;
                             },
                             useNewAddress() {
                                 this.selectedAddressId = 'new';
                                 document.getElementById('street_address').value = '';
                                 document.getElementById('apartment_suite').value = '';
                                 document.getElementById('city').value = '';
                                 document.getElementById('state').value = '';
                                 document.getElementById('postal_code').value = '';
                                 const saveBox = document.getElementById('save_address');
                                 if (saveBox) saveBox.checked = true;
                             }
                         }">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-[#538311] text-white text-xs flex items-center justify-center font-bold">1</span>
                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-stone-900 leading-tight">Contact &amp; Delivery Details</h2>
                                    <p class="text-xs text-stone-500">Where should we send your order updates &amp; fresh package?</p>
                                </div>
                            </div>
                            @guest
                                <a href="{{ route('auth.login') }}" class="text-xs text-[#538311] font-semibold hover:underline shrink-0">
                                    Log in
                                </a>
                            @else
                                <a href="{{ route('account.addresses') }}" class="text-xs font-semibold text-[#538311] hover:underline shrink-0">
                                    Manage Addresses
                                </a>
                            @endguest
                        </div>

                        {{-- Contact Fields (3-col on desktop) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Full Name</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', $user?->name) }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900 @error('customer_name') border-rose-400 bg-rose-50 @enderror"
                                    placeholder="e.g. Ramesh Kumar">
                                @error('customer_name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Email Address</label>
                                <input type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900 @error('customer_email') border-rose-400 bg-rose-50 @enderror"
                                    placeholder="ramesh@example.com">
                                @error('customer_email') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Phone Number</label>
                                <input type="tel" name="customer_phone" value="{{ old('customer_phone', $user?->phone) }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900 @error('customer_phone') border-rose-400 bg-rose-50 @enderror"
                                    placeholder="+91 98765 43210">
                                @error('customer_phone') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="border-t border-stone-100 pt-5">
                            @if($savedAddresses->isNotEmpty())
                                <div class="mb-4">
                                    <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2.5">Saved Addresses</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach($savedAddresses as $addr)
                                            <button type="button"
                                                    @click="selectAddress({{ Js::from($addr) }})"
                                                    class="text-left p-3.5 rounded-xl border-2 transition-all cursor-pointer relative"
                                                    :class="selectedAddressId === '{{ $addr->id }}' ? 'border-[#538311] bg-[#f6faee]' : 'border-stone-200 hover:border-stone-300 bg-white'">
                                                <div class="flex items-center justify-between gap-2 mb-1">
                                                    <span class="text-xs font-bold text-stone-900 truncate">{{ $addr->recipient_name }}</span>
                                                    @if($addr->is_default)
                                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-[#538311]/15 text-[#538311] shrink-0">Default</span>
                                                    @endif
                                                </div>
                                                <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">
                                                    {{ $addr->street_address }}@if($addr->apartment_suite), {{ $addr->apartment_suite }}@endif, {{ $addr->city }}, {{ $addr->state }} - {{ $addr->postal_code }}
                                                </p>
                                                <p class="text-[11px] text-stone-400 mt-1">{{ $addr->phone }}</p>
                                            </button>
                                        @endforeach

                                        <button type="button"
                                                @click="useNewAddress()"
                                                class="text-left p-3.5 rounded-xl border-2 border-dashed transition-all cursor-pointer flex items-center justify-center gap-2 min-h-[84px]"
                                                :class="selectedAddressId === 'new' ? 'border-[#538311] bg-[#f6faee] text-[#538311]' : 'border-stone-300 hover:border-[#538311] text-stone-600'">
                                            <i class="fa-solid fa-plus text-xs"></i>
                                            <span class="text-xs font-bold">Add / Use New Address</span>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            {{-- Address Fields --}}
                            <div class="grid grid-cols-1 sm:grid-cols-6 gap-4">
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Street Address</label>
                                    <input type="text" id="street_address" name="street_address" value="{{ old('street_address', $defaultAddress?->street_address) }}" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900"
                                        placeholder="Flat No, Building, Street, Area">
                                    @error('street_address') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Apartment, Floor, Landmark (Optional)</label>
                                    <input type="text" id="apartment_suite" name="apartment_suite" value="{{ old('apartment_suite', $defaultAddress?->apartment_suite) }}"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900"
                                        placeholder="Near City Hospital, 3rd Floor">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">City</label>
                                    <input type="text" id="city" name="city" value="{{ old('city', $defaultAddress?->city) }}" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900"
                                        placeholder="Chennai">
                                    @error('city') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">State</label>
                                    <input type="text" id="state" name="state" value="{{ old('state', $defaultAddress?->state) }}" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900"
                                        placeholder="Tamil Nadu">
                                    @error('state') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">PIN Code</label>
                                    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" required
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-[#538311] text-sm text-stone-900"
                                        placeholder="600001">
                                    @error('postal_code') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                @auth
                                    <div class="sm:col-span-6 flex items-center pt-1">
                                        <input type="checkbox" id="save_address" name="save_address" value="1" class="h-4 w-4 text-[#538311] border-stone-300 rounded focus:ring-[#538311]">
                                        <label for="save_address" class="ml-2 text-xs text-stone-600 cursor-pointer">Save this address to my profile for future orders</label>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-stone-200/70">
                        <h2 class="text-base sm:text-lg font-bold text-stone-900 flex items-center gap-2.5 mb-4">
                            <span class="w-7 h-7 rounded-full bg-[#538311] text-white text-xs flex items-center justify-center font-bold">2</span>
                            Payment Method
                        </h2>

                        <div class="space-y-3">
                            {{-- Online Payment via Razorpay --}}
                            <label class="flex items-center justify-between p-4 border-2 rounded-xl transition-all {{ $razorpayEnabled ? 'cursor-pointer' : 'opacity-65 cursor-not-allowed' }}"
                                   :class="paymentMethod === 'razorpay' ? 'border-[#538311] bg-[#f6faee]' : 'border-gray-200 bg-white hover:border-gray-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio"
                                           name="payment_method"
                                           value="razorpay"
                                           x-model="paymentMethod"
                                           {{ $razorpayEnabled ? '' : 'disabled' }}
                                           class="h-4 w-4 text-[#538311] focus:ring-[#538311]">
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">UPI / Cards / Net Banking (Razorpay)</p>
                                        <p class="text-xs text-gray-500">
                                            @if($razorpayEnabled)
                                                Instant secure checkout via UPI, Credit/Debit Cards, Wallets &amp; NetBanking
                                            @else
                                                Add RAZORPAY_KEY_ID &amp; RAZORPAY_KEY_SECRET in .env to enable online payments
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-credit-card text-xl text-[#538311]"></i>
                            </label>

                            {{-- Cash on Delivery --}}
                            <label class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all"
                                   :class="paymentMethod === 'cod' ? 'border-[#538311] bg-[#f6faee]' : 'border-gray-200 bg-white hover:border-gray-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio"
                                           name="payment_method"
                                           value="cod"
                                           x-model="paymentMethod"
                                           class="h-4 w-4 text-[#538311] focus:ring-[#538311]">
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">Cash on Delivery (COD)</p>
                                        <p class="text-xs text-gray-500">Pay cash or UPI directly when your fresh package arrives</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-money-bill-wave text-xl text-[#543b1d]"></i>
                            </label>
                        </div>

                        {{-- Order Notes --}}
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Delivery Notes / Special Instructions</label>
                            <textarea name="customer_notes" rows="2" class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm" placeholder="e.g., Leave package with security guard"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Sticky Place Order Bar -->
<div class="fixed bottom-0 left-0 right-0 z-40 lg:hidden bg-white/95 backdrop-blur-md border-t border-stone-200 p-3 shadow-xl">
    <div class="flex items-center justify-between gap-4 max-w-sm mx-auto">
        <div class="text-sm">
            <span class="text-stone-500 text-xs">Total</span>
            <div class="font-extrabold text-[#543b1d] text-lg leading-none">₹{{ number_format($totals['total'], 2) }}</div>
        </div>
        <button form="checkout-form" type="submit" class="flex-1 bg-[#538311] hover:bg-[#436b0d] text-white py-3.5 px-5 rounded-xl font-bold text-sm transition-colors shadow-md flex items-center justify-center gap-2 cursor-pointer">
            <span>Place Order</span>
            <span>&rarr;</span>
        </button>
    </div>
</div>
<div class="lg:hidden h-20"></div><!-- spacer for sticky bar -->

@if($razorpayEnabled)
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif

<script>
function fillSavedAddress(jsonStr) {
    if (!jsonStr) return;
    try {
        const addr = JSON.parse(jsonStr);
        if (addr.street_address) document.getElementById('street_address').value = addr.street_address;
        if (addr.apartment_suite) document.getElementById('apartment_suite').value = addr.apartment_suite;
        if (addr.city) document.getElementById('city').value = addr.city;
        if (addr.state) document.getElementById('state').value = addr.state;
        if (addr.postal_code) document.getElementById('postal_code').value = addr.postal_code;
    } catch (e) {
        console.error(e);
    }
}
</script>
@endsection
