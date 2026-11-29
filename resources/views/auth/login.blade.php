<x-guest-layout>
    <main class="min-h-screen bg-slate-50">
        <div class="mx-auto grid min-h-screen max-w-7xl lg:grid-cols-2">
            <section class="relative hidden overflow-hidden bg-gradient-to-br from-slate-950 via-teal-950 to-teal-800 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="pointer-events-none absolute -right-28 -top-20 h-96 w-96 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-8 top-8 h-64 w-64 rounded-full border border-white/10"></div>

                <a href="{{ route('home') }}" class="relative inline-flex w-fit items-center gap-3" aria-label="OneHealth home">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-400 text-slate-950">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.4-7-11a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 6.6-7 11-7 11Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-3-3v6" />
                        </svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight">One<span class="text-teal-300">Health</span></span>
                </a>

                <div class="relative max-w-xl py-16">
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-200/20 bg-white/10 px-3 py-1.5 text-sm font-medium text-teal-100">
                        <span class="h-2 w-2 rounded-full bg-teal-300"></span>
                        Care that puts people first
                    </span>
                    <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight xl:text-5xl">
                        Your health journey, all in one place.
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-7 text-teal-50/80">
                        Sign in to manage your appointments and connect with your care team.
                    </p>

                    <div class="mt-10 space-y-4">
                        <div class="flex items-center gap-3 text-sm text-teal-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-teal-200">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                            </span>
                            Keep track of your appointment requests
                        </div>
                        <div class="flex items-center gap-3 text-sm text-teal-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-teal-200">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                            </span>
                            Get to the right dashboard for your account
                        </div>
                    </div>
                </div>

                <p class="relative text-xs text-teal-100/70">A more thoughtful way to manage care.</p>
            </section>

            <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:px-12">
                <div class="w-full max-w-md">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-teal-800 lg:hidden">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6M9 12h12" /></svg>
                        Back to OneHealth
                    </a>

                    <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-9 lg:mt-0">
                        <div class="mb-8">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 10.5V7a3.5 3.5 0 0 0-7 0v3.5m-2 0h11a1.5 1.5 0 0 1 1.5 1.5v7A1.5 1.5 0 0 1 17.5 20h-11A1.5 1.5 0 0 1 5 18.5v-7A1.5 1.5 0 0 1 6.5 10.5Z" />
                                </svg>
                            </div>
                            <p class="mt-6 text-sm font-semibold text-teal-700">Welcome back</p>
                            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ __('Sign in to your account') }}</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Enter your email and password to continue.</p>
                        </div>

                        <x-validation-errors class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4" />

                        @session('status')
                            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                                {{ $value }}
                            </div>
                        @endsession

                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Email address') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                    aria-describedby="email-hint"
                                    class="block w-full rounded-xl border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-teal-600 focus:ring-teal-600 @error('email') border-rose-400 @enderror"
                                    placeholder="you@example.com">
                                <p id="email-hint" class="mt-1.5 text-xs text-slate-500">Patients and doctors use this same sign-in page.</p>
                                @error('email')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <div class="mb-1.5 flex items-center justify-between gap-3">
                                    <label for="password" class="block text-sm font-semibold text-slate-700">{{ __('Password') }}</label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-teal-800 transition hover:text-teal-950">
                                            {{ __('Forgot password?') }}
                                        </a>
                                    @endif
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    class="block w-full rounded-xl border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-teal-600 focus:ring-teal-600"
                                    placeholder="Enter your password">
                                @error('password')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input id="remember_me" type="checkbox" name="remember" value="1"
                                    class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                                <label for="remember_me" class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</label>
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                                {{ __('Sign in') }}
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                            </button>
                        </form>

                        @if (Route::has('register'))
                            <p class="mt-7 border-t border-slate-100 pt-6 text-center text-sm text-slate-600">
                                New to OneHealth?
                                <a href="{{ route('register') }}" class="font-semibold text-teal-800 transition hover:text-teal-950">{{ __('Create an account') }}</a>
                            </p>
                        @endif
                    </div>

                    <p class="mt-6 text-center text-xs leading-5 text-slate-500">
                        After signing in, you’ll be taken to the dashboard for your account.
                    </p>
                </div>
            </section>
        </div>
    </main>
</x-guest-layout>
