@extends('layouts.storefront')

@section('title', 'Forgot Password — Health Mix')

@section('content')
<div class="min-h-screen bg-[#f6faee] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('image/logo.png') }}" alt="Health Mix" class="h-14 sm:h-16 w-auto mx-auto object-contain">
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Reset Password</h1>
            <p class="text-gray-500 text-sm mb-6">Enter your email and we'll send you instructions to reset your password.</p>

            @if(session('status'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-green-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm @error('email') border-red-400 bg-red-50 @enderror"
                        placeholder="you@example.com"
                    >
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#538311] hover:bg-[#436b0d] text-white font-semibold py-3 px-6 rounded-xl transition-colors duration-200 text-sm"
                >
                    Send Password Reset Link
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('auth.login') }}" class="text-sm text-[#538311] font-semibold hover:underline">&larr; Back to Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
