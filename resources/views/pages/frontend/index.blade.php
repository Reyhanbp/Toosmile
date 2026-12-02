@extends('pages.frontend.layout')
@section('title', $homeSettings->hero_title.' | Toosmile Dental')
@section('content')
<x-frontend.page-hero
    :eyebrow="$homeSettings->hero_eyebrow"
    :title="$homeSettings->hero_title"
    :description="$homeSettings->hero_description"
    :background-image="$homeSettings->hero_image_path"
/>

<section class="border-b border-blue-100 bg-white py-8">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 px-5 text-center sm:px-6 md:grid-cols-4">
        @foreach ([['front.layanan', 'fa-tooth', 'Layanan'], ['front.dokter', 'fa-user-doctor', 'Dokter'], ['front.promosi', 'fa-tags', 'Promosi'], ['front.booking', 'fa-calendar-check', 'Booking Online']] as [$routeName, $icon, $label])
            <a href="{{ route($routeName) }}" class="group rounded-2xl border border-blue-100 bg-brand-light px-4 py-5 transition hover:border-brand-blue hover:bg-brand-blue">
                <i class="fa-solid {{ $icon }} mb-2 text-2xl text-brand-blue group-hover:text-brand-yellow" aria-hidden="true"></i>
                <span class="block text-sm font-bold text-brand-dark group-hover:text-white">{{ __($label) }}</span>
            </a>
        @endforeach
    </div>
</section>

@if ($services->isNotEmpty())
<section class="bg-brand-light py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold text-brand-blue">{{ __('Layanan Unggulan') }}</p><h2 class="mt-1 text-2xl font-extrabold text-brand-dark sm:text-3xl">{{ $homeSettings->services_heading }}</h2></div>
            <a href="{{ route('front.layanan') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Lihat Semua Layanan') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($services as $service)
                <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-light text-xl text-brand-blue"><i class="fa-solid {{ $service->icon_class }}" aria-hidden="true"></i></span>
                    <h3 class="mt-4 text-lg font-extrabold text-brand-dark">{{ $service->name }}</h3>
                    <p class="mt-2 line-clamp-3 min-h-12 text-sm leading-6 text-slate-600">{{ $service->description }}</p>
                    @if ($service->price_label)<p class="mt-4 text-sm font-extrabold text-brand-blue">{{ $service->price_label }}</p>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($doctors->isNotEmpty())
<section class="bg-white py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold text-brand-blue">{{ __('Tim Medis') }}</p><h2 class="mt-1 text-2xl font-extrabold text-brand-dark sm:text-3xl">{{ $homeSettings->doctors_heading }}</h2></div>
            <a href="{{ route('front.dokter') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Lihat Semua Dokter') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($doctors as $doctor)
                <article class="overflow-hidden rounded-2xl border border-blue-100 bg-brand-light text-center shadow-sm">
                    @if ($doctor->photo_path)<img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="{{ __('Doctor photo for :name', ['name' => $doctor->name]) }}" class="h-56 w-full object-cover">@else<span class="flex h-56 items-center justify-center text-6xl text-brand-blue"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i></span>@endif
                    <div class="p-5"><h3 class="text-lg font-extrabold text-brand-dark">{{ $doctor->name }}</h3><p class="mt-1 text-sm text-slate-600">{{ $doctor->specialty }}</p><a href="{{ route('front.booking') }}" class="mt-4 inline-flex rounded-lg bg-brand-blue px-4 py-2 text-xs font-bold text-white hover:bg-blue-900">{{ __('Buat janji') }}</a></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($promotions->isNotEmpty())
<section class="bg-brand-dark py-16 text-white lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold text-brand-yellow">{{ __('Penawaran Spesial') }}</p><h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">{{ $homeSettings->promotion_heading }}</h2></div>
            <a href="{{ route('front.promosi') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-yellow hover:underline">{{ __('Lihat Semua Promosi') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($promotions as $promotion)
                <article class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur-sm">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-yellow text-xl text-brand-dark"><i class="fa-solid {{ $promotion->icon_class }}" aria-hidden="true"></i></span>
                    <h3 class="mt-4 text-lg font-extrabold">{{ $promotion->title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-blue-100">{{ $promotion->description }}</p>
                    @if ($promotion->offer_label)<p class="mt-4 inline-flex rounded-full bg-brand-yellow px-3 py-1 text-xs font-extrabold text-brand-dark">{{ $promotion->offer_label }}</p>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($articles->isNotEmpty())
<section class="bg-brand-light py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold text-brand-blue">{{ __('Pusat Informasi') }}</p><h2 class="mt-1 text-2xl font-extrabold text-brand-dark sm:text-3xl">{{ $homeSettings->articles_heading }}</h2></div>
            <a href="{{ route('front.artikel') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Baca Semua Artikel') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($articles as $article)
                <article class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                    @if ($article->cover_image_path)<img src="{{ asset('storage/'.$article->cover_image_path) }}" alt="{{ $article->title }}" class="h-48 w-full object-cover">@else<span class="flex h-48 items-center justify-center bg-white text-5xl text-brand-blue"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>@endif
                    <div class="p-5">
                        @if ($article->categories->isNotEmpty())<p class="text-xs font-bold text-brand-blue">{{ $article->categories->pluck('name')->join(' · ') }}</p>@endif
                        <h3 class="mt-2 text-lg font-extrabold text-brand-dark">{{ $article->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $article->summary }}</p>
                        <a href="{{ route('front.artikel.show', $article->slug) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Baca Selengkapnya') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($reviews->isNotEmpty())
<section class="bg-white py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold text-brand-blue">{{ __('Testimoni Pasien') }}</p><h2 class="mt-1 text-2xl font-extrabold text-brand-dark sm:text-3xl">{{ $homeSettings->reviews_heading }}</h2></div>
            <a href="{{ route('front.ulasan') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:underline">{{ __('Lihat Semua Ulasan') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($reviews as $review)
                <article class="rounded-2xl border border-blue-100 bg-brand-light p-6">
                    <div class="mb-3 flex gap-1 text-sm text-brand-yellow" aria-label="{{ __(':rating out of 5 stars', ['rating' => $review->rating]) }}">@for ($star = 1; $star <= 5; $star++)<i class="fa-solid fa-star {{ $star > $review->rating ? 'opacity-30' : '' }}" aria-hidden="true"></i>@endfor</div>
                    <p class="text-sm leading-6 text-slate-600">“{{ $review->content }}”</p>
                    <p class="mt-4 font-extrabold text-brand-dark">{{ $review->reviewer_name }}</p>
                    @if ($review->reviewer_label)<p class="mt-1 text-xs text-slate-500">{{ $review->reviewer_label }}</p>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bg-brand-light py-16 lg:py-20">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 sm:px-6 md:grid-cols-2 md:items-center">
        <div><p class="text-sm font-bold text-brand-blue">{{ __('Tentang Toosmile') }}</p><h2 class="mt-2 text-2xl font-extrabold text-brand-dark sm:text-3xl">{{ $homeSettings->about_heading }}</h2><p class="mt-4 leading-7 text-slate-600">{{ $aboutSettings->intro_description }}</p><a href="{{ route('front.about') }}" class="mt-5 inline-flex items-center gap-2 font-bold text-brand-blue hover:underline">{{ __('Selengkapnya Tentang Kami') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-extrabold text-brand-dark">{{ $aboutSettings->company_name }}</h3>
            @if ($aboutSettings->address)<p class="mt-3 flex gap-3 text-sm leading-6 text-slate-600"><i class="fa-solid fa-location-dot mt-1 text-brand-blue" aria-hidden="true"></i>{{ $aboutSettings->address }}</p>@endif
            @if ($aboutSettings->business_hours)<p class="mt-3 flex gap-3 text-sm text-slate-600"><i class="fa-regular fa-clock text-brand-blue" aria-hidden="true"></i>{{ $aboutSettings->business_hours }}</p>@endif
            @if ($aboutSettings->phone)<p class="mt-3 flex gap-3 text-sm text-slate-600"><i class="fa-solid fa-phone text-brand-blue" aria-hidden="true"></i>{{ $aboutSettings->phone }}</p>@endif
        </div>
    </div>
</section>

<section class="bg-brand-blue py-16 text-center text-white lg:py-20">
    <div class="mx-auto max-w-3xl px-5 sm:px-6">
        <h2 class="text-2xl font-extrabold sm:text-3xl">{{ $homeSettings->cta_heading }}</h2>
        <p class="mt-3 leading-7 text-blue-100">{{ $homeSettings->cta_description }}</p>
        <a href="{{ route('front.booking') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-brand-yellow px-7 py-3.5 font-extrabold text-brand-dark transition hover:bg-amber-400"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>{{ __('Booking Online') }}</a>
    </div>
</section>
@endsection
