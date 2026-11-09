
@extends('layouts.customers')

@section('title', 'Verify Email | FitElite')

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
                    One Last Step
                </p>

                <h1 class="text-4xl font-extrabold leading-tight mb-6">
                    Verify your email. Unlock your journey.
                </h1>

                <p class="text-gray-400 leading-7">
                    Confirm your email address to keep your FitElite account
                    secure and access your fitness dashboard.
                </p>
            </div>

            <div class="border-t border-gray-800 pt-6 text-gray-500 text-sm">
                © {{ date('Y') }} FitElite. All rights reserved.
            </div>
        </div>

        <!-- Verification Content -->
        <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center mb-7">
                <svg class="w-8 h-8 text-[#0FA968]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>

            <span class="text-[#0FA968] font-bold text-sm uppercase tracking-widest">
                Email Verification
            </span>

            <h2 class="text-3xl font-extrabold text-[#0A0E0C] mt-2 mb-4">
                Check your inbox
            </h2>

            <p class="text-gray-500 text-sm leading-7 mb-6">
                Thanks for signing up! Before getting started, please verify
                your email address by clicking the link we just emailed to you.
                If you didn't receive the email, we can send you another.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-100 p-4 text-sm text-[#087A4B]">
                    A new verification link has been sent to the email address
                    you provided during registration.
                </div>
            @endif

            <div class="space-y-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full bg-[#0FA968] hover:bg-[#0b8f58] text-white font-bold py-3.5 rounded-xl transition duration-300 shadow-lg shadow-emerald-500/20"
                    >
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full border border-gray-200 hover:border-[#0FA968] hover:text-[#0FA968] text-gray-600 font-semibold py-3.5 rounded-xl transition duration-300"
                    >
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
