@extends('pages.frontend.layout')
@section('title', 'Promosi | Toosmile Dental')
@section('content')
<x-frontend.page-hero
    :eyebrow="$pageSettings->hero_eyebrow"
    :title="$pageSettings->hero_title"
    :description="$pageSettings->hero_description"
    :background="$pageSettings->hero_background"
    :background-image="$pageSettings->hero_image_path"
/>

@php
    $sectionTheme = match ($pageSettings->section_background) {
        'light-yellow' => ['bg-brand-yellow/10', 'text-brand-dark', 'text-brand-blue', 'text-slate-600'],
        'navy' => ['bg-brand-blue', 'text-white', 'text-brand-yellow', 'text-blue-100'],
        'white' => ['bg-white', 'text-brand-dark', 'text-brand-blue', 'text-slate-600'],
        default => ['bg-brand-light', 'text-brand-dark', 'text-brand-blue', 'text-slate-600'],
    };
@endphp

<section class="{{ $sectionTheme[0] }} py-14 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-9"><p class="text-sm font-bold {{ $sectionTheme[2] }}">{{ __($pageSettings->section_eyebrow) }}</p><h2 class="mt-1 text-2xl font-extrabold {{ $sectionTheme[1] }} sm:text-3xl">{{ __($pageSettings->section_title) }}</h2>@if ($pageSettings->section_description)<p class="mt-2 max-w-2xl text-sm leading-6 {{ $sectionTheme[3] }}">{{ __($pageSettings->section_description) }}</p>@endif</div>
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($promotions as $promotion)
                <article class="relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-7 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-brand-yellow"></div>
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-brand-light text-xl text-brand-blue"><i class="fa-solid {{ $promotion->icon_class }}" aria-hidden="true"></i></div>
                    <span class="mt-5 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-brand-dark">{{ __('Penawaran klinik') }}</span>
                    <h3 class="mt-4 text-xl font-extrabold text-brand-dark">{{ __($promotion->title) }}</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-slate-600">{{ __($promotion->description) }}</p>
                    @if ($promotion->starts_at || $promotion->ends_at)<p class="mt-3 text-xs font-medium text-slate-500">{{ $promotion->starts_at?->format('d M Y') ?? __('No start date') }} – {{ $promotion->ends_at?->format('d M Y') ?? __('No end date') }}</p>@endif
                    <div class="mt-5 flex items-center justify-between border-t border-blue-50 pt-4"><p class="font-extrabold text-brand-blue">{{ __($promotion->offer_label) }}</p><a class="inline-flex size-10 items-center justify-center rounded-full bg-brand-blue text-white transition hover:bg-brand-dark" aria-label="{{ __('Ask about :title', ['title' => __($promotion->title)]) }}" href="{{ route('front.booking') }}"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500">{{ __('No promotions are available right now.') }}</p>
            @endforelse
        </div>
        @if ($pageSettings->terms_note)<p class="mt-6 text-xs leading-5 {{ $sectionTheme[3] }}">{{ __($pageSettings->terms_note) }}</p>@endif
    </div>
</section>
@endsection
