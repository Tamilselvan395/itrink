@extends('layouts.storefront')

@section('title', 'Profile Settings — Health Mix')

@section('content')
<div class="bg-[#f6faee] py-10 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center text-sm text-gray-500 gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#538311]">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}" class="hover:text-[#538311]">My Account</a>
            <span>/</span>
            <span class="text-[#543b1d] font-semibold">Settings</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
            {{-- Sidebar Nav --}}
            @include('account.partials.sidebar')

            {{-- Main Content --}}
            <div class="lg:col-span-3 space-y-8">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Profile Info Form --}}
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Personal Information</h2>
                    <p class="text-gray-500 text-sm mb-6">Update your name, contact email, and mobile number.</p>

                    <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4 max-w-lg">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm"
                                placeholder="+91 98765 43210">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="px-6 py-2.5 bg-[#538311] hover:bg-[#436b0d] text-white text-sm font-semibold rounded-xl transition">
                            Save Changes
                        </button>
                    </form>
                </div>

                {{-- Password Update Form --}}
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Change Password</h2>
                    <p class="text-gray-500 text-sm mb-6">Ensure your account is using a long, random password to stay secure.</p>

                    <form action="{{ route('account.profile.password') }}" method="POST" class="space-y-4 max-w-lg">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                            <input type="password" name="current_password" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm">
                            @error('current_password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" name="password" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm">
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#538311] text-sm">
                        </div>

                        <button type="submit" class="px-6 py-2.5 bg-[#543b1d] hover:bg-[#3f2b15] text-white text-sm font-semibold rounded-xl transition">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
