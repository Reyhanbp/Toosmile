@extends('pages.frontend.layout')
@section('title', __($pageSettings->hero_title).' | Toosmile Dental')
@section('content')
<x-frontend.page-hero :eyebrow="$pageSettings->hero_eyebrow" :title="$pageSettings->hero_title" :description="$pageSettings->hero_description" :background="$pageSettings->hero_background" :background-image="$pageSettings->hero_image_path" />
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
        <div class="mb-9"><p class="text-sm font-bold tracking-wide {{ $sectionTheme[2] }}">{{ __($pageSettings->section_eyebrow) }}</p><h2 class="mt-1 text-2xl font-extrabold {{ $sectionTheme[1] }} sm:text-3xl">{{ __($pageSettings->section_title) }}</h2>@if ($pageSettings->section_description)<p class="mt-2 max-w-2xl text-sm leading-6 {{ $sectionTheme[3] }}">{{ __($pageSettings->section_description) }}</p>@endif</div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <a href="{{ route('front.artikel.show', $article->slug) }}" class="block">
                        @if ($article->cover_image_path)
                            <img src="{{ asset('storage/'.$article->cover_image_path) }}" alt="{{ $article->title }}" class="h-48 w-full object-cover transition duration-300 group-hover:scale-[1.02]" />
                        @else
                            <div class="flex h-48 items-center justify-center bg-gradient-to-br from-blue-50 to-amber-50 text-5xl text-brand-blue"><i class="fa-solid fa-tooth transition-transform duration-300 group-hover:scale-110" aria-hidden="true"></i></div>
                        @endif
                    </a>
                    <div class="flex flex-1 flex-col p-6">
                        <span class="flex flex-wrap gap-1.5">@foreach ($article->categories as $category)<span class="inline-flex rounded-full bg-brand-light px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-brand-blue">{{ __($category->name) }}</span>@endforeach</span>
                        <h3 class="mt-4 text-xl font-extrabold leading-snug text-brand-dark transition-colors group-hover:text-brand-blue"><a href="{{ route('front.artikel.show', $article->slug) }}">{{ __($article->title) }}</a></h3>
                        <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ __($article->summary) }}</p>
                        <div class="mt-5 flex items-center justify-between border-t border-blue-50 pt-4"><span class="flex items-center gap-1.5 text-xs font-semibold text-slate-500"><i class="fa-regular fa-clock text-brand-blue" aria-hidden="true"></i>{{ __(':minutes min read', ['minutes' => $article->read_minutes]) }}</span><a href="{{ route('front.artikel.show', $article->slug) }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-brand-blue">{{ __('Read article') }} <i class="fa-solid fa-arrow-right text-brand-yellow" aria-hidden="true"></i></a></div>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500">{{ __('No articles have been published yet.') }}</p>
            @endforelse
        </div>
        @if ($articles->hasPages())<div class="mt-10">{{ $articles->links() }}</div>@endif
    </div>
</section>
@endsection
