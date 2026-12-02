@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-common.page-breadcrumb :pageTitle="$title" />
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Edit homepage text and hero image. Service, doctor, promotion, article, and review cards are loaded from their active data.') }}</p>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin-homepage-settings.update') }}" class="space-y-6 p-5 sm:p-6">
                @csrf @method('PUT')
                @if ($errors->any())<div><x-ui.alert variant="error" :title="__('Please check the form')"><ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-ui.alert></div>@endif
                @if (session('status'))<div role="status" class="rounded-xl border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700">{{ session('status') }}</div>@endif

                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Homepage hero') }}</legend>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="hero_eyebrow" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hero eyebrow') }}</label><input id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                        <div><label for="hero_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Main title') }}</label><input id="hero_title" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                    </div>
                    <div><label for="hero_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }}</label><textarea id="hero_description" name="hero_description" rows="3" required maxlength="3000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('hero_description', $settings->hero_description) }}</textarea></div>
                    @if ($settings->hero_image_path)<div class="flex flex-wrap items-center gap-4"><img src="{{ asset('storage/'.$settings->hero_image_path) }}" alt="{{ __('Current homepage hero image') }}" class="h-32 w-52 rounded-xl border border-gray-200 object-cover dark:border-gray-700"><label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300"><input type="checkbox" name="remove_hero_image" value="1" class="size-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20">{{ __('Remove current image') }}</label></div>@endif
                    <div><label for="hero_image" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Homepage hero image') }}</label><input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full overflow-hidden rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:me-4 file:border-0 file:bg-gray-50 file:px-4 file:py-3 file:font-medium file:text-gray-700 hover:file:bg-gray-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-300"><p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('JPG, PNG, or WebP. Maximum file size: 5 MB.') }}</p></div>
                </fieldset>

                <fieldset class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Homepage section headings') }}</legend>
                    <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">{{ __('These cards use the current active content from each feature.') }}</p>
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach (['services_heading' => __('Services section title'), 'doctors_heading' => __('Doctors section title'), 'promotion_heading' => __('Promotions section title'), 'articles_heading' => __('Articles section title'), 'reviews_heading' => __('Reviews section title'), 'about_heading' => __('About section title')] as $field => $label)
                            <div><label for="{{ $field }}" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $settings->{$field}) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Booking call to action') }}</legend>
                    <div><label for="cta_heading" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Main title') }}</label><input id="cta_heading" name="cta_heading" value="{{ old('cta_heading', $settings->cta_heading) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                    <div><label for="cta_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }}</label><textarea id="cta_description" name="cta_description" rows="3" required maxlength="2000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('cta_description', $settings->cta_description) }}</textarea></div>
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-between dark:border-gray-800">
                    <a href="{{ route('front.index') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Preview homepage') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ __('Save changes') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
