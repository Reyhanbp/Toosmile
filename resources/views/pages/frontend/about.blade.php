@extends('pages.frontend.layout')
@section('title', __($pageSettings->hero_title).' | Toosmile Dental')
@section('content')
<x-frontend.page-hero :eyebrow="$pageSettings->hero_eyebrow" :title="$pageSettings->hero_title" :description="$pageSettings->hero_description" :background="$pageSettings->hero_background" :background-image="$pageSettings->hero_image_path" />
@php
    $sectionTheme = match ($pageSettings->section_background) {
        'light-yellow' => 'bg-brand-yellow/10',
        'navy' => 'bg-brand-blue',
        'white' => 'bg-white',
        default => 'bg-brand-light',
    };
    $mapQuery = $pageSettings->address ?: $pageSettings->company_name;
    $phoneLink = preg_replace('/[^0-9+]/', '', (string) $pageSettings->phone);
    $commitments = array_values(array_filter(array_map('trim', preg_split('/\\r\\n|\\r|\\n/', (string) $pageSettings->values_content))));
@endphp
<section class="{{ $sectionTheme }} py-14 lg:py-20">
    <div class="mx-auto max-w-7xl space-y-8 px-5 sm:px-6">
        <article class="rounded-3xl border border-blue-100 bg-white p-7 shadow-sm sm:p-10">
            <p class="text-sm font-bold tracking-wide text-brand-blue uppercase">{{ __($pageSettings->intro_eyebrow) }}</p>
            <h2 class="mt-2 text-2xl font-extrabold leading-tight text-brand-dark sm:text-3xl">{{ $pageSettings->company_name }}</h2>
            <h3 class="mt-2 text-lg font-bold text-brand-dark sm:text-xl">{{ __($pageSettings->intro_title) }}</h3>
            <p class="mt-5 max-w-4xl whitespace-pre-line leading-relaxed text-slate-600">{{ __($pageSettings->intro_description) }}</p>
        </article>

        <div class="grid gap-8 lg:grid-cols-2">
            <article class="rounded-3xl border border-blue-100 bg-white p-7 shadow-sm sm:p-9">
                <div class="inline-flex size-12 items-center justify-center rounded-2xl bg-brand-light text-xl text-brand-blue"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></div>
                <h2 class="mt-5 text-2xl font-extrabold text-brand-dark">{{ __('Clinic information') }}</h2>
                <dl class="mt-6 space-y-5 text-sm">
                    @if ($pageSettings->address)<div><dt class="font-bold text-brand-dark">{{ __('Address') }}</dt><dd class="mt-1 leading-6 text-slate-600">{{ $pageSettings->address }}</dd></div>@endif
                    @if ($pageSettings->phone)<div><dt class="font-bold text-brand-dark">{{ __('Phone') }}</dt><dd class="mt-1"><a href="tel:{{ $phoneLink }}" class="text-brand-blue hover:underline">{{ $pageSettings->phone }}</a></dd></div>@endif
                    @if ($pageSettings->email)<div><dt class="font-bold text-brand-dark">{{ __('Email') }}</dt><dd class="mt-1"><a href="mailto:{{ $pageSettings->email }}" class="text-brand-blue hover:underline">{{ $pageSettings->email }}</a></dd></div>@endif
                    @if ($pageSettings->business_hours)<div><dt class="font-bold text-brand-dark">{{ __('Operating hours') }}</dt><dd class="mt-1 leading-6 text-slate-600">{{ $pageSettings->business_hours }}</dd></div>@endif
                </dl>
                <a href="{{ route('front.booking') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-brand-blue px-6 py-3.5 text-sm font-extrabold text-white transition hover:bg-blue-900"><span>{{ __($pageSettings->cta_label) }}</span><i class="fa-solid fa-arrow-right text-brand-yellow" aria-hidden="true"></i></a>
            </article>

            <article class="rounded-3xl bg-brand-dark p-7 text-white shadow-xl sm:p-9">
                <div class="inline-flex size-12 items-center justify-center rounded-2xl bg-white/10 text-xl text-brand-yellow"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></div>
                <h2 class="mt-5 text-2xl font-extrabold tracking-tight">{{ __($pageSettings->values_title) }}</h2>
                <ul class="mt-6 space-y-4 text-sm leading-relaxed text-blue-50">@forelse ($commitments as $commitment)<li class="flex items-start gap-3"><i class="fa-solid fa-circle-check mt-1 shrink-0 text-brand-yellow" aria-hidden="true"></i><span>{{ __($commitment) }}</span></li>@empty<li>{{ __('Our team is committed to caring for every smile.') }}</li>@endforelse</ul>
            </article>
        </div>

        <section class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-sm">
            <div class="flex flex-col gap-3 p-6 sm:flex-row sm:items-end sm:justify-between sm:p-8"><div><p class="text-sm font-bold text-brand-blue">{{ __('Visit us') }}</p><h2 class="mt-1 text-2xl font-extrabold text-brand-dark">{{ __('Find our clinic') }}</h2>@if ($pageSettings->address)<p class="mt-2 text-sm text-slate-600">{{ $pageSettings->address }}</p>@else<p class="mt-2 text-sm text-slate-500">{{ __('Add the clinic address in About settings to show its map location.') }}</p>@endif</div>@if ($pageSettings->address)<a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($pageSettings->address) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Open in Google Maps') }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>@endif</div>
            @if ($pageSettings->address)
                <iframe title="{{ __('Map to :clinic', ['clinic' => $pageSettings->company_name]) }}" src="https://maps.google.com/maps?q={{ urlencode($pageSettings->address) }}&amp;output=embed" class="h-80 w-full border-0 sm:h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            @else
                <div class="flex h-64 flex-col items-center justify-center gap-3 bg-brand-light px-6 text-center text-brand-blue sm:h-80"><i class="fa-solid fa-map-location-dot text-4xl" aria-hidden="true"></i><p class="max-w-md text-sm leading-6 text-slate-600">{{ __('The clinic map will appear here after its address is added in About settings.') }}</p></div>
            @endif
        </section>
    </div>
</section>
@endsection
