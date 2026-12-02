@extends('pages.frontend.layout')
@section('title', ($pageSettings->hero_title ?? 'Dokter Kami').' | Toosmile Dental')
@section('content')
<x-frontend.page-hero
    :eyebrow="$pageSettings->hero_eyebrow"
    :title="$pageSettings->hero_title"
    :description="$pageSettings->hero_description"
    :background="$pageSettings->hero_background"
    :background-image="$pageSettings->hero_image_path"
/>

@php
    $contentTheme = match ($pageSettings->content_background) {
        'white' => ['section' => 'bg-white', 'text' => 'text-brand-dark', 'eyebrow' => 'text-brand-blue', 'link' => 'text-brand-blue'],
        'light-yellow' => ['section' => 'bg-brand-yellow/10', 'text' => 'text-brand-dark', 'eyebrow' => 'text-brand-blue', 'link' => 'text-brand-blue'],
        'navy' => ['section' => 'bg-brand-blue', 'text' => 'text-white', 'eyebrow' => 'text-brand-yellow', 'link' => 'text-brand-yellow'],
        default => ['section' => 'bg-brand-light', 'text' => 'text-brand-dark', 'eyebrow' => 'text-brand-blue', 'link' => 'text-brand-blue'],
    };
@endphp

<section class="py-14 lg:py-20 {{ $contentTheme['section'] }}">
    <div class="mx-auto max-w-7xl px-5 sm:px-6">
        <div class="mb-9 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-bold {{ $contentTheme['eyebrow'] }}">{{ __($pageSettings->section_eyebrow) }}</p><h2 class="mt-1 text-2xl font-extrabold {{ $contentTheme['text'] }} sm:text-3xl">{{ __($pageSettings->section_title) }}</h2></div>
            <a href="{{ route('front.booking') }}" class="inline-flex items-center gap-2 text-sm font-extrabold {{ $contentTheme['link'] }} hover:underline">{{ __('Buat janji konsultasi') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($doctors as $doctor)
                <article class="group overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden bg-blue-50">
                        @if ($doctor->photo_path)
                            <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="{{ __('Doctor photo for :name', ['name' => $doctor->name]) }}" class="h-72 w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        @else
                            <div class="flex h-72 w-full items-center justify-center text-6xl text-brand-blue"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i></div>
                        @endif
                        <span class="absolute bottom-4 start-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-brand-blue shadow-sm">{{ $doctor->specialty }}</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-extrabold text-brand-dark">{{ $doctor->name }}</h3>
                        @if ($doctor->bio)<p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $doctor->bio }}</p>@endif
                        <div class="mt-5 space-y-2 border-t border-blue-50 pt-4 text-sm text-slate-600">
                            @if ($doctor->operating_days && $doctor->start_time && $doctor->end_time)
                                <p class="flex items-start gap-2"><i class="fa-regular fa-clock mt-0.5 w-4 text-brand-blue" aria-hidden="true"></i><span>{{ collect($doctor->operating_days)->map(fn ($day) => __(\Illuminate\Support\Str::ucfirst($day)))->join(', ') }} · {{ substr($doctor->start_time, 0, 5) }}–{{ substr($doctor->end_time, 0, 5) }}</span></p>
                            @endif
                            <p class="flex items-center gap-2"><i class="fa-solid fa-phone w-4 text-brand-blue" aria-hidden="true"></i>{{ $doctor->phone }}</p>
                            @if ($doctor->email)<p class="flex items-center gap-2 break-all"><i class="fa-solid fa-envelope w-4 text-brand-blue" aria-hidden="true"></i>{{ $doctor->email }}</p>@endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-12 text-center text-slate-500">{{ __('Belum ada dokter aktif yang dapat ditampilkan.') }}</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
