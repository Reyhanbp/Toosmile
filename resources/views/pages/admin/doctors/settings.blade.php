@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-common.page-breadcrumb :pageTitle="__('Doctor Page Settings')" />

        @if (session('status'))
            <div class="mb-5"><x-ui.alert variant="success" :title="__('Success')" :message="session('status')" /></div>
        @endif
        @if ($errors->any())
            <div class="mb-5"><x-ui.alert variant="error" :title="__('Please check the form')" :message="$errors->first()" /></div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Doctor Page Settings') }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Edit the headings and background colors used on the public doctor page.') }}</p>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin-doctor-settings.update') }}" class="space-y-6 p-5 sm:p-6">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="hero_eyebrow" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hero eyebrow') }}</label>
                        <input id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" required maxlength="100" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                        @error('hero_eyebrow') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="hero_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Main title') }}</label>
                        <input id="hero_title" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                        @error('hero_title') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="hero_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }}</label>
                    <textarea id="hero_description" name="hero_description" rows="3" required maxlength="1000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('hero_description', $settings->hero_description) }}</textarea>
                    @error('hero_description') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ imagePreview: @js($settings->hero_image_path ? asset('storage/'.$settings->hero_image_path) : null) }">
                    <label for="hero_image" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hero background photo') }}</label>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div x-show="imagePreview" x-cloak class="h-32 w-full overflow-hidden rounded-xl border border-gray-200 sm:w-56 dark:border-gray-700">
                            <img :src="imagePreview" alt="{{ __('Hero background preview') }}" class="size-full object-cover" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" @change="imagePreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : imagePreview" class="w-full overflow-hidden rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:me-4 file:border-0 file:bg-gray-50 file:px-4 file:py-3 file:font-medium file:text-gray-700 hover:file:bg-gray-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-300" />
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('JPG, PNG, or WebP. Maximum file size: 5 MB. The image will be darkened slightly so the text stays readable.') }}</p>
                            @error('hero_image') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                            @if ($settings->hero_image_path)
                                <label class="mt-3 inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                    <input type="checkbox" name="remove_hero_image" value="1" class="size-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20 dark:border-gray-700" />
                                    {{ __('Remove current background photo') }}
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="section_eyebrow" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Doctor section label') }}</label>
                        <input id="section_eyebrow" name="section_eyebrow" value="{{ old('section_eyebrow', $settings->section_eyebrow) }}" required maxlength="120" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                        @error('section_eyebrow') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="section_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Doctor section title') }}</label>
                        <input id="section_title" name="section_title" value="{{ old('section_title', $settings->section_title) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                        @error('section_title') <p class="mt-1 text-sm text-error-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="hero_background" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hero background') }}</label>
                        <select id="hero_background" name="hero_background" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">
                            @foreach ($backgrounds as $value => $label)
                                <option value="{{ $value }}" @selected(old('hero_background', $settings->hero_background) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="content_background" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Doctor list background') }}</label>
                        <select id="content_background" name="content_background" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">
                            @foreach ($backgrounds as $value => $label)
                                <option value="{{ $value }}" @selected(old('content_background', $settings->content_background) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                    <a href="{{ route('front.dokter') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Preview doctor page') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ __('Save changes') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
