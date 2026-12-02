@extends('pages.frontend.layout')
@section('title', 'Layanan Perawatan Gigi | Toosmile Dental')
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
        'light-yellow' => ['bg-brand-yellow/10', 'text-brand-dark', 'text-brand-blue', 'text-slate-500'],
        'navy' => ['bg-brand-blue', 'text-white', 'text-brand-yellow', 'text-blue-100'],
        'white' => ['bg-white', 'text-brand-dark', 'text-brand-blue', 'text-slate-500'],
        default => ['bg-brand-light', 'text-brand-dark', 'text-brand-blue', 'text-slate-500'],
    };
@endphp
<section class="{{ $sectionTheme[0] }} py-14 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-9 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold {{ $sectionTheme[2] }}">{{ __($pageSettings->section_eyebrow) }}</p><h2 class="mt-1 text-2xl font-extrabold {{ $sectionTheme[1] }} sm:text-3xl">{{ __($pageSettings->section_title) }}</h2></div>
            @if ($pageSettings->section_description)<p class="max-w-md text-sm leading-6 {{ $sectionTheme[3] }}">{{ __($pageSettings->section_description) }}</p>@endif
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <article class="group rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg sm:p-7">
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-blue-50 text-xl text-brand-blue transition group-hover:bg-brand-blue group-hover:text-brand-yellow"><i class="fa-solid {{ $service->icon_class }}" aria-hidden="true"></i></div>
                    <h3 class="mt-5 text-xl font-extrabold text-brand-dark">{{ __($service->name) }}</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-slate-600">{{ __($service->description) }}</p>
                    @if ($service->price_label)<div class="mt-5 flex items-center justify-between border-t border-blue-50 pt-4"><span class="text-sm font-extrabold text-brand-blue">{{ __($service->price_label) }}</span><i class="fa-solid fa-arrow-right text-sm text-brand-yellow" aria-hidden="true"></i></div>@endif
                </article>
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500">{{ __('No services are available yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-10 rounded-2xl bg-brand-blue p-6 text-white sm:flex sm:items-center sm:justify-between sm:p-8">
            <div><h2 class="text-xl font-extrabold">{{ __('Masih bingung memilih perawatan?') }}</h2><p class="mt-1 text-sm text-blue-100">{{ __('Konsultasikan kebutuhanmu bersama tim kami.') }}</p></div>
            <a href="{{ route('front.booking') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-yellow px-5 py-3 text-sm font-extrabold text-brand-dark transition hover:bg-amber-400 sm:mt-0">{{ __('Konsultasi & Buat Janji') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
@endsection
