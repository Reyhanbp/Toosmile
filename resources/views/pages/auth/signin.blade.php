@extends('layouts.fullscreen-layout')

@section('content')
    <main class="relative min-h-screen overflow-hidden bg-gray-50 dark:bg-gray-950">
        <div class="pointer-events-none absolute -top-32 start-1/2 size-96 -translate-x-1/2 rounded-full bg-brand-100/70 blur-3xl dark:bg-brand-500/10"></div>
        <div class="relative mx-auto grid min-h-screen w-full max-w-7xl items-center gap-10 px-5 py-8 sm:px-8 lg:grid-cols-2 lg:gap-16 lg:px-12">
            <section class="mx-auto flex w-full max-w-md flex-col justify-center py-6 lg:py-12">
                <a href="/" class="mb-10 inline-flex w-fit items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">
                    <svg class="size-5 stroke-current rtl:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Back to dashboard
                </a>

                <div class="mb-8">
                    <div class="mb-5 inline-flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                        <svg class="size-6 stroke-current" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3.5c-4.2 0-7.5 3.1-7.5 7.1 0 2.7 1.4 5.1 3.6 6.3v2.6c0 .6.5 1 1 1h5.8c.6 0 1-.4 1-1v-2.6c2.2-1.2 3.6-3.6 3.6-6.3 0-4-3.3-7.1-7.5-7.1Z" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.5 20.5h5M9.5 16.5h5" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-600 dark:text-brand-400">{{ $settings->login_brand_name }}</p>
                    <h1 class="mb-2 text-title-sm font-semibold text-gray-900 sm:text-title-md dark:text-white/90">{{ $settings->login_heading }}</h1>
                    <p class="text-sm leading-6 text-gray-500 dark:text-gray-400">{{ $settings->login_description }}</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-400" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Email <span class="text-error-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required placeholder="info@gmail.com"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:ring-3 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Password <span class="text-error-500">*</span></label>
                        <div x-data="{ showPassword: false }" class="relative">
                            <input :type="showPassword ? 'text' : 'password'" id="password" name="password" autocomplete="current-password" required placeholder="Enter your password"
                                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-12 w-full rounded-xl border border-gray-300 bg-white py-3 ps-4 pe-12 text-sm text-gray-800 outline-hidden transition placeholder:text-gray-400 focus:ring-3 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                            <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 end-0 inline-flex items-center px-4 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                <svg x-show="!showPassword" class="size-5 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 4.04c-3.52 0-6.51 2.27-7.58 5.42a.75.75 0 0 0 0 .49c1.08 3.15 4.06 5.42 7.58 5.42s6.51-2.27 7.58-5.42a.75.75 0 0 0 0-.49C16.51 6.31 13.52 4.04 10 4.04Zm0 9.82a4.46 4.46 0 1 1 0-8.92 4.46 4.46 0 0 1 0 8.92Zm0-1.5a2.96 2.96 0 1 0 0-5.92 2.96 2.96 0 0 0 0 5.92Z" clip-rule="evenodd" /></svg>
                                <svg x-show="showPassword" x-cloak class="size-5 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M3.58 2.52a.75.75 0 0 0-1.06 1.06l2.06 2.06a8.68 8.68 0 0 0-2.16 3.82.75.75 0 0 0 0 .49c1.08 3.15 4.06 5.42 7.58 5.42 1.22 0 2.37-.28 3.39-.77l2.03 2.03a.75.75 0 1 0 1.06-1.06L3.58 2.52Zm8.15 10.27-1.31-1.31a2.25 2.25 0 0 1-2.9-2.9L6.13 7.19a7.17 7.17 0 0 0-2.2 2.51c.95 2.44 3.32 4.16 6.07 4.16.61 0 1.19-.08 1.73-.24Zm3.76-.55 1.08 1.08a8.62 8.62 0 0 0 2.01-3.37.75.75 0 0 0 0-.49C17.51 6.31 14.52 4.04 11 4.04c-.8 0-1.57.12-2.29.34l1.32 1.32c.31-.07.64-.1.97-.1 2.75 0 5.12 1.72 6.07 4.16a7.17 7.17 0 0 1-1.58 2.48ZM10 8.25c.97 0 1.75.78 1.75 1.75 0 .1-.01.21-.03.31L9.69 8.28c.1-.02.2-.03.31-.03Z" clip-rule="evenodd" /></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 focus:ring-brand-500/20 flex h-12 w-full items-center justify-center rounded-xl px-4 text-sm font-semibold text-white transition focus:outline-hidden focus:ring-4">
                        Sign In
                        <svg class="ms-2 size-4 stroke-current rtl:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.167 10h11.666M10 4.167 15.833 10 10 15.833" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                </form>
                <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-500">{{ $settings->login_footer }}</p>
            </section>

            <aside class="relative hidden min-h-[620px] items-center justify-center overflow-hidden rounded-[2rem] bg-brand-950 p-12 lg:flex dark:bg-gray-900">
                <div class="absolute inset-0 opacity-30"><x-common.common-grid-shape /></div>
                <div class="absolute -end-20 -top-20 size-80 rounded-full bg-brand-500/30 blur-3xl"></div>
                <div class="absolute -bottom-24 -start-16 size-96 rounded-full bg-blue-light-500/20 blur-3xl"></div>
                <div class="relative z-10 flex max-w-sm flex-col items-center text-center">
                    <div class="mb-8 flex size-40 items-center justify-center overflow-hidden rounded-[2rem] border border-white/15 bg-white shadow-theme-lg">
                        <img src="{{ $settings->logo_path ? asset('storage/'.$settings->logo_path) : asset('images/logo/toosmile.jpg') }}" alt="{{ $settings->login_brand_name }}" class="size-full object-contain" />
                    </div>
                    <span class="mb-3 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-medium tracking-wide text-white/80">{{ $settings->panel_badge }}</span>
                    <h2 class="mb-4 text-title-lg font-semibold text-white">{{ $settings->panel_heading }}</h2>
                    <p class="text-sm leading-7 text-white/65">{{ $settings->panel_description }}</p>
                </div>
            </aside>
        </div>

        <div class="fixed bottom-5 end-5 z-50">
            <button type="button" aria-label="Toggle color theme" class="bg-white shadow-theme-lg hover:bg-gray-50 inline-flex size-11 items-center justify-center rounded-full text-gray-600 transition dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700" @click.prevent="$store.theme.toggle()">
                <svg class="hidden size-5 fill-current dark:block" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 1.54a.75.75 0 0 1 .75.75v1.25a.75.75 0 0 1-1.5 0V2.29a.75.75 0 0 1 .75-.75Zm0 4.75a3.71 3.71 0 1 0 0 7.42 3.71 3.71 0 0 0 0-7.42ZM4.02 4.02a.75.75 0 0 1 1.06 0l.88.88a.75.75 0 1 1-1.06 1.06l-.88-.88a.75.75 0 0 1 0-1.06ZM1.54 10a.75.75 0 0 1 .75-.75h1.25a.75.75 0 0 1 0 1.5H2.29a.75.75 0 0 1-.75-.75Zm15.67-.75a.75.75 0 0 0 0 1.5h1.25a.75.75 0 0 0 0-1.5h-1.25Zm-3.17-3.29a.75.75 0 0 1 0-1.06l.88-.88a.75.75 0 1 1 1.06 1.06l-.88.88a.75.75 0 0 1-1.06 0ZM10 15.71a.75.75 0 0 1 .75.75v1.25a.75.75 0 0 1-1.5 0v-1.25a.75.75 0 0 1 .75-.75Zm-4.04-.79a.75.75 0 0 1 0 1.06l-.88.88a.75.75 0 1 1-1.06-1.06l.88-.88a.75.75 0 0 1 1.06 0Zm9.14 0a.75.75 0 0 1 1.06 0l.88.88a.75.75 0 1 1-1.06 1.06l-.88-.88a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                <svg class="size-5 fill-current dark:hidden" viewBox="0 0 20 20" aria-hidden="true"><path d="M17.45 11.97a.75.75 0 0 0-.51-.55.75.75 0 0 0-.75.18 6.67 6.67 0 0 1-4.56 1.8 5.92 5.92 0 0 1-5.92-5.92c0-1.56.6-2.97 1.58-4.03a.75.75 0 0 0-.74-1.24A8.46 8.46 0 0 0 1.54 10a8.46 8.46 0 0 0 8.46 8.46c3.93 0 7.23-2.7 8.18-6.33a.75.75 0 0 0-.73-.16Z" /></svg>
            </button>
        </div>
    </main>
@endsection
