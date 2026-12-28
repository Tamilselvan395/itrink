@extends('layouts.storefront')

@section('title', 'Sign In — Health Mix')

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
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Welcome back</h1>
            <p class="text-gray-500 text-sm mb-6">Sign in to your Health Mix account</p>

            {{-- Status message --}}
            @if(session('status'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-green-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('auth.login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent transition text-sm @error('email') border-red-400 bg-red-50 @enderror"
                        placeholder="you@example.com"
                    >
                    @error('email')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-[#538311] hover:underline">Forgot password?</a>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent transition text-sm @error('password') border-red-400 bg-red-50 @enderror"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-[#538311] focus:ring-[#538311]"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-600">Keep me signed in</label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#538311] hover:bg-[#436b0d] text-white font-semibold py-3 px-6 rounded-xl transition-colors duration-200 text-sm"
                >
                    Sign In
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Don't have an account?
                <a href="{{ route('auth.register') }}" class="text-[#538311] font-semibold hover:underline">Create one</a>
            </p>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            By signing in, you agree to our
            <a href="{{ route('policy.terms') }}" class="hover:text-[#538311]">Terms</a>
            and
            <a href="{{ route('policy.privacy') }}" class="hover:text-[#538311]">Privacy Policy</a>.
        </p>
    </div>
</div>
@endsection
