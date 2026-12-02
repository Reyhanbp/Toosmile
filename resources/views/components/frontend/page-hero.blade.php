@props(['eyebrow' => '', 'title' => '', 'description' => '', 'background' => 'white', 'backgroundImage' => null])

@php
    $hasImage = filled($backgroundImage);
    $isNavy = $background === 'navy' || $hasImage;
    $backgroundClass = match ($background) {
        'light-blue' => 'bg-brand-light',
        'light-yellow' => 'bg-brand-yellow/10',
        'navy' => 'bg-brand-blue',
        default => 'bg-white',
    };
@endphp

<section class="relative isolate overflow-hidden border-b border-blue-100 {{ $hasImage ? 'bg-brand-blue' : $backgroundClass }}">
    @if ($hasImage)
        <img src="{{ asset('storage/'.$backgroundImage) }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover" />
        <div class="absolute inset-0 bg-brand-dark/65" aria-hidden="true"></div>
    @else
        <div class="pointer-events-none absolute -end-24 -top-28 -z-10 size-80 rounded-full bg-brand-yellow/20 blur-3xl"></div>
        <div class="pointer-events-none absolute end-40 top-20 -z-10 size-64 rounded-full bg-blue-100/70 blur-3xl"></div>
    @endif
    <div class="relative z-10 mx-auto max-w-7xl px-5 py-14 sm:px-6 lg:py-20">
        <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-extrabold uppercase tracking-wider {{ $isNavy ? 'border-white/20 bg-white/10 text-white' : 'border-blue-100 bg-brand-light text-brand-blue' }}">
            <span class="size-2 rounded-full bg-brand-yellow"></span>{{ __($eyebrow) }}
        </span>
        <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-tight tracking-tight {{ $isNavy ? 'text-white' : 'text-brand-dark' }} sm:text-5xl lg:text-6xl">{{ __($title) }}</h1>
        <p class="mt-5 max-w-2xl text-base leading-7 {{ $isNavy ? 'text-blue-100' : 'text-slate-600' }} sm:text-lg">{{ __($description) }}</p>
    </div>
</section>
