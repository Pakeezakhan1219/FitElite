@extends('layouts.customers')

@section('title', 'Sign In | FitElite')

@section('content')
    <section aria-labelledby="login-title" class="bg-[#f6f7f3] px-4 py-8 text-[#101914] sm:px-6 sm:py-14 lg:py-20">
        <div class="mx-auto grid max-w-5xl overflow-hidden rounded-3xl border border-[#dbe2d9] bg-white shadow-xl shadow-emerald-950/5 md:grid-cols-[.95fr_1.05fr]">
            <div class="flex flex-col justify-between gap-8 bg-[#0b1912] p-6 text-white [background-image:radial-gradient(ellipse_at_bottom_right,#2c6346,transparent_72%)] sm:p-9 lg:p-12">
                <a href="{{ route('products.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-medium text-emerald-100 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-200">
                    <span aria-hidden="true">←</span> Back to the shop
                </a>
                <div>
                    <p class="max-w-xs font-heading text-3xl font-bold leading-none tracking-tighter sm:text-5xl">
                        Your gear.<br><span class="text-[#a8f4b4]">Your next session.</span>
                    </p>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-emerald-50/90">Sign in to check your orders, revisit saved gear, and see your recommendations.</p>
                </div>
            </div>

            <div class="px-5 py-8 sm:p-10 lg:p-12">
                <h1 id="login-title" class="font-heading text-4xl font-bold tracking-tighter">Sign in</h1>
                @if (Route::has('register'))
                    <p class="mt-2 text-sm text-[#56645b]">
                        New to FitElite?
                        <a href="{{ route('register') }}" class="font-semibold text-emerald-800 underline-offset-4 hover:underline">Create an account</a>
                    </p>
                @endif

                @if (session('status'))
                    <p role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                        {{ session('status') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('email')
                            <p id="email-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
                            <label for="password" class="text-sm font-semibold">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-emerald-800 underline-offset-4 hover:underline">Forgot password?</a>
                            @endif
                        </div>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-2 text-sm text-[#425248]">
                        <input id="remember_me" name="remember" type="checkbox" @checked(old('remember'))
                            class="h-4 w-4 accent-emerald-700">
                        Remember me
                    </label>

                    <button type="submit" class="flex min-h-[48px] w-full items-center justify-between rounded-lg bg-[#173c2b] px-4 text-sm font-bold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 motion-safe:active:scale-[0.99]">
                        Sign in <span aria-hidden="true">↗</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
