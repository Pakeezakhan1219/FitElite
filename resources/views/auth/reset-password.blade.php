
@extends('layouts.customers')

@section('title', 'Reset Password | FitElite')

@section('content')
<div class="min-h-screen bg-[#F4F7F5] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden grid md:grid-cols-2">

        <!-- Left Branding Panel -->
        <div class="hidden md:flex flex-col justify-between bg-[#0A0E0C] text-white p-12">
            <div>
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 rounded-xl bg-[#0FA968] flex items-center justify-center">
                        <span class="text-2xl font-bold">F</span>
                    </div>
                    <span class="text-3xl font-extrabold tracking-wide">FITELITE</span>
                </div>

                <p class="text-[#0FA968] uppercase tracking-[4px] text-sm font-bold mb-4">
                    Account Security
                </p>

                <h1 class="text-4xl font-extrabold leading-tight mb-6">
                    A fresh start begins with a new password.
                </h1>

                <p class="text-gray-400 leading-7">
                    Create a strong password to protect your FitElite account
                    and continue your fitness journey.
                </p>
            </div>

            <div class="border-t border-gray-800 pt-6 text-gray-500 text-sm">
                © {{ date('Y') }} FitElite. All rights reserved.
            </div>
        </div>

        <!-- Reset Form -->
        <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
            <div class="mb-8">
                <span class="text-[#0FA968] font-bold text-sm uppercase tracking-widest">
                    New Password
                </span>

                <h2 class="text-3xl font-extrabold text-[#0A0E0C] mt-2">
                    Reset your password
                </h2>

                <p class="text-gray-500 mt-3 text-sm">
                    Enter your email and choose a new password for your account.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#0FA968] focus:ring-2 focus:ring-[#0FA968]/20 outline-none"
                        placeholder="Enter your email"
                    >

                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        New Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#0FA968] focus:ring-2 focus:ring-[#0FA968]/20 outline-none"
                        placeholder="Enter new password"
                    >

                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        Confirm New Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#0FA968] focus:ring-2 focus:ring-[#0FA968]/20 outline-none"
                        placeholder="Confirm new password"
                    >

                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#0FA968] hover:bg-[#0b8f58] text-white font-bold py-3.5 rounded-xl transition duration-300 shadow-lg shadow-emerald-500/20"
                >
                    Reset Password
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-8">
                Remember your password?
                <a href="{{ route('login') }}" class="text-[#0FA968] font-bold hover:underline">
                    Back to Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
