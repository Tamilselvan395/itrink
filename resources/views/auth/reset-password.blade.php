@extends('layouts.storefront')

@section('title', 'Reset Password — Health Mix')

@section('content')
<div class="min-h-screen bg-[#f6faee] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('image/logo.png') }}" alt="Health Mix" class="h-14 sm:h-16 w-auto mx-auto object-contain">
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Set New Password</h1>
            <p class="text-gray-500 text-sm mb-6">Create a strong password for your account</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ $email ?? old('email') }}"
                        required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm"
                    >
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm"
                        placeholder="Minimum 8 characters"
                    >
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] focus:border-transparent text-sm"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#538311] hover:bg-[#436b0d] text-white font-semibold py-3 px-6 rounded-xl transition-colors duration-200 text-sm"
                >
                    Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
