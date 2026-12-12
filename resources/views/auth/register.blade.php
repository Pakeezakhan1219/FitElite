@extends('layouts.customers')

@section('title', 'Create an Account | FitElite')

@section('content')
    <section aria-labelledby="register-title" class="bg-[#f6f7f3] px-4 py-8 text-[#101914] sm:px-6 sm:py-14 lg:py-20">
        <div class="mx-auto grid max-w-5xl overflow-hidden rounded-3xl border border-[#dbe2d9] bg-white shadow-xl shadow-emerald-950/5 md:grid-cols-[.95fr_1.05fr]">
            <div class="flex flex-col justify-between gap-8 bg-[#0b1912] p-6 text-white [background-image:radial-gradient(ellipse_at_bottom_right,#2c6346,transparent_72%)] sm:p-9 lg:p-12">
                <a href="{{ route('products.index') }}" class="inline-flex w-fit items-center gap-2 text-sm font-medium text-emerald-100 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-200">
                    <span aria-hidden="true">←</span> Back to the shop
                </a>
                <div>
                    <p class="max-w-xs font-heading text-3xl font-bold leading-none tracking-tighter sm:text-5xl">
                        Get set for <span class="text-[#a8f4b4]">what’s next.</span>
                    </p>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-emerald-50/90">Save the gear you’re eyeing, keep track of orders, and find equipment that fits your training goals.</p>
                </div>
            </div>

            <div class="px-5 py-8 sm:p-10 lg:p-12">
                <h1 id="register-title" class="font-heading text-4xl font-bold tracking-tighter">Create an account</h1>
                <p class="mt-2 text-sm text-[#56645b]">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-emerald-800 underline-offset-4 hover:underline">Sign in</a>
                </p>

                <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('name')
                            <p id="name-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('email')
                            <p id="email-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirmation-error" @enderror
                            class="h-12 w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/30 aria-[invalid=true]:border-rose-600">
                        @error('password_confirmation')
                            <p id="password-confirmation-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="flex min-h-[48px] w-full items-center justify-between rounded-lg bg-[#173c2b] px-4 text-sm font-bold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 motion-safe:active:scale-[0.99]">
                            Create account <span aria-hidden="true">↗</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
