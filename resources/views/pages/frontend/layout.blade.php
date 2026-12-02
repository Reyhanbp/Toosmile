<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B409C">
    <title>@yield('title', 'Toosmile Dental')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: {
                            light: '#F2F7FF',
                            blue: '#0B409C',
                            dark: '#10316B',
                            yellow: '#FDBE34',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-brand-light font-sans text-brand-dark antialiased selection:bg-brand-yellow selection:text-brand-dark">
    @php
        $frontendNav = [
            ['route' => 'front.index', 'label' => 'Beranda'],
            ['route' => 'front.layanan', 'label' => 'Layanan'],
            ['route' => 'front.dokter', 'label' => 'Dokter'],
            ['route' => 'front.promosi', 'label' => 'Promosi'],
            ['route' => 'front.artikel', 'label' => 'Artikel'],
            ['route' => 'front.ulasan', 'label' => 'Ulasan'],
            ['route' => 'front.about', 'label' => 'Tentang Kami'],
        ];
    @endphp

    <header class="sticky top-0 z-50 border-b border-blue-100 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-6">
            <a href="{{ route('front.index') }}" class="flex shrink-0 items-center gap-3" aria-label="Toosmile Dental home">
                <img src="{{ asset('images/logo/toosmile.jpg') }}" alt="" width="40" height="40" class="size-10 rounded-xl object-cover shadow-md">
                <span class="text-xl font-extrabold tracking-tight text-brand-dark sm:text-2xl">Too<span class="text-brand-blue">smile</span><span class="text-brand-yellow">.</span></span>
            </a>

            <nav class="hidden items-center gap-5 font-semibold text-slate-600 lg:flex" aria-label="Main navigation">
                @foreach ($frontendNav as $item)
                    <a href="{{ route($item['route']) }}" @class(['text-sm transition hover:text-brand-blue', 'font-extrabold text-brand-blue' => request()->routeIs($item['route']), 'font-semibold' => !request()->routeIs($item['route'])]) @if(request()->routeIs($item['route'])) aria-current="page" @endif>{{ __($item['label']) }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('front.booking') }}" class="hidden items-center gap-2 rounded-xl bg-brand-yellow px-4 py-2.5 text-sm font-extrabold text-brand-dark shadow-sm transition hover:-translate-y-0.5 hover:bg-amber-400 sm:inline-flex">
                    <i class="fa-solid fa-calendar-check" aria-hidden="true"></i> {{ __('Booking Online') }}
                </a>
                <details class="relative lg:hidden">
                    <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-xl border border-blue-100 text-brand-blue hover:bg-brand-light" aria-label="{{ __('Open navigation menu') }}"><i class="fa-solid fa-bars" aria-hidden="true"></i></summary>
                    <nav class="absolute end-0 top-14 z-50 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl" aria-label="{{ __('Mobile navigation') }}">
                        @foreach ($frontendNav as $item)
                            <a href="{{ route($item['route']) }}" @class(['block rounded-xl px-4 py-3 text-sm transition hover:bg-brand-light hover:text-brand-blue', 'bg-brand-light font-bold text-brand-blue' => request()->routeIs($item['route']), 'font-medium text-slate-600' => !request()->routeIs($item['route'])])>{{ __($item['label']) }}</a>
                        @endforeach
                        <a href="{{ route('front.booking') }}" class="mt-1 block rounded-xl bg-brand-yellow px-4 py-3 text-sm font-extrabold text-brand-dark">{{ __('Booking Online') }}</a>
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="border-t border-blue-900 bg-brand-dark py-10 text-blue-100">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-5 text-center sm:px-6 md:flex-row md:text-start">
            <div>
                <a href="{{ route('front.index') }}" class="inline-flex items-center gap-2 text-xl font-extrabold text-white"><i class="fa-solid fa-tooth text-brand-yellow" aria-hidden="true"></i> Toosmile Dental</a>
                <p class="mt-1 text-sm text-blue-100/80">{{ __('Klinik gigi modern untuk senyum yang lebih sehat.') }}</p>
                <p class="mt-3 text-xs text-blue-200/70">&copy; {{ date('Y') }} {{ __('Toosmile Dental Clinic. All rights reserved.') }}</p>
            </div>
            <nav class="flex flex-wrap justify-center gap-x-5 gap-y-2 text-sm" aria-label="Footer navigation">
                @foreach (array_slice($frontendNav, 1) as $item)
                    <a href="{{ route($item['route']) }}" class="transition hover:text-brand-yellow">{{ __($item['label']) }}</a>
                @endforeach
                <a href="{{ route('front.booking') }}" class="transition hover:text-brand-yellow">{{ __('Booking') }}</a>
            </nav>
        </div>
    </footer>
</body>
</html>
