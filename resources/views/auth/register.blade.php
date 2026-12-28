@extends('layouts.storefront')

@section('title', 'Create Account — Health Mix')

@section('content')
<div class="min-h-screen bg-[#f6faee] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('image/logo.png') }}" alt="Health Mix" class="h-14 sm:h-16 w-auto mx-auto object-contain">
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Create an Account</h1>
            <p class="text-gray-500 text-sm mb-6">Join Health Mix for fresh, traditional nutrition delivered home</p>

            <form method="POST" action="{{ route('auth.register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm @error('name') border-red-400 bg-red-50 @enderror"
                        placeholder="Your full name"
                    >
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm @error('email') border-red-400 bg-red-50 @enderror"
                        placeholder="you@example.com"
                    >
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Mobile Phone Number</label>
                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm @error('phone') border-red-400 bg-red-50 @enderror"
                        placeholder="+91 98765 43210"
                    >
                    @error('phone')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm @error('password') border-red-400 bg-red-50 @enderror"
                        placeholder="Minimum 8 characters"
                    >
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm"
                        placeholder="Re-enter password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full mt-2 bg-[#538311] hover:bg-[#436b0d] text-white font-semibold py-3 px-6 rounded-xl transition-colors duration-200 text-sm shadow-sm"
                >
                    Create Account
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Already have an account?
                <a href="{{ route('auth.login') }}" class="text-[#538311] font-semibold hover:underline">Sign In</a>
            </p>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            By registering, you agree to our
            <a href="{{ route('policy.terms') }}" class="hover:text-[#538311]">Terms</a>
            and
            <a href="{{ route('policy.privacy') }}" class="hover:text-[#538311]">Privacy Policy</a>.
        </p>
    </div>
</div>
@endsection
