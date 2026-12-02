@extends('pages.frontend.layout')
@section('title', __($pageSettings->hero_title).' | Toosmile Dental')
@section('content')
<x-frontend.page-hero :eyebrow="$pageSettings->hero_eyebrow" :title="$pageSettings->hero_title" :description="$pageSettings->hero_description" :background="$pageSettings->hero_background" :background-image="$pageSettings->hero_image_path" />
@php
    $sectionTheme = match ($pageSettings->section_background) {
        'light-yellow' => ['bg-brand-yellow/10', 'text-brand-dark', 'text-brand-blue'],
        'navy' => ['bg-brand-blue', 'text-white', 'text-brand-yellow'],
        'white' => ['bg-white', 'text-brand-dark', 'text-brand-blue'],
        default => ['bg-brand-light', 'text-brand-dark', 'text-brand-blue'],
    };
@endphp
<section class="{{ $sectionTheme[0] }} py-14 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-9"><p class="text-sm font-bold {{ $sectionTheme[2] }}">{{ __($pageSettings->section_eyebrow) }}</p><h2 class="mt-1 text-2xl font-extrabold {{ $sectionTheme[1] }} sm:text-3xl">{{ __($pageSettings->section_title) }}</h2></div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($reviews as $review)
                <figure class="flex h-full flex-col rounded-2xl border border-blue-100 bg-white p-7 shadow-sm">
                    <div class="flex items-center gap-1 text-amber-400" role="img" aria-label="{{ __(':rating out of 5 stars', ['rating' => $review->rating]) }}">@for ($star = 1; $star <= 5; $star++)<i class="fa-{{ $star <= $review->rating ? 'solid' : 'regular' }} fa-star" aria-hidden="true"></i>@endfor</div>
                    <blockquote class="mt-5 flex-1 text-base leading-7 text-slate-600">“{{ $review->content }}”</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3 border-t border-blue-50 pt-5"><span class="flex size-11 items-center justify-center rounded-full bg-brand-light font-extrabold text-brand-blue">{{ mb_strtoupper(mb_substr($review->reviewer_name, 0, 1)) }}</span><span class="font-extrabold text-brand-dark">{{ $review->reviewer_name }}</span><span class="ms-auto text-xs font-semibold text-slate-400">{{ $review->reviewer_label }}</span></figcaption>
                </figure>
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500">{{ __('No reviews have been published yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-10 rounded-2xl bg-brand-blue px-6 py-8 text-center text-white sm:px-10"><h2 class="text-2xl font-extrabold">{{ __($pageSettings->cta_title) }}</h2><p class="mt-2 text-sm text-blue-100">{{ __($pageSettings->cta_description) }}</p><a href="{{ route('front.booking') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-yellow px-5 py-3 text-sm font-extrabold text-brand-dark hover:bg-amber-400">{{ __('Buat janji') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
    </div>
</section>
@endsection
