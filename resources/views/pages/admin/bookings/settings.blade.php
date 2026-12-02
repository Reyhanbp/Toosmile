@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl">
        <x-common.page-breadcrumb :pageTitle="$title" />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Manage the booking page content and available appointment slot rules.') }}</p>
            </div>

            <form method="POST" action="{{ route('admin-booking-settings.update') }}" class="space-y-5 p-5 sm:p-6">
                @csrf @method('PUT')
                @if ($errors->any())<div><x-ui.alert variant="error" :title="__('Please check the form')"><ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-ui.alert></div>@endif
                @if (session('status'))<div role="status" class="rounded-xl border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700">{{ session('status') }}</div>@endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="hero_eyebrow" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hero eyebrow') }}</label><input id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}" required maxlength="120" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                    <div><label for="hero_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Main title') }}</label><input id="hero_title" name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                </div>
                <div><label for="hero_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }}</label><textarea id="hero_description" name="hero_description" rows="3" required maxlength="2000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('hero_description', $settings->hero_description) }}</textarea></div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="form_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Form title') }}</label><input id="form_title" name="form_title" value="{{ old('form_title', $settings->form_title) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                    <div><label for="form_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Form description') }}</label><input id="form_description" name="form_description" value="{{ old('form_description', $settings->form_description) }}" required maxlength="1000" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                </div>
                <div><label for="notice" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Booking notice') }}</label><textarea id="notice" name="notice" rows="2" maxlength="1000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('notice', $settings->notice) }}</textarea></div>

                <fieldset class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Appointment availability') }}</legend>
                    <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">{{ __('Slots are generated from each doctor’s operating hours, then hidden after a customer books them.') }}</p>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="slot_minutes" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Appointment slot duration') }}</label><select id="slot_minutes" name="slot_minutes" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">@foreach ([15, 30, 45, 60] as $minutes)<option value="{{ $minutes }}" @selected((int) old('slot_minutes', $settings->slot_minutes) === $minutes)>{{ $minutes }} {{ __('minutes') }}</option>@endforeach</select></div>
                        <div><label for="booking_window_days" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Booking window (days)') }}</label><input id="booking_window_days" name="booking_window_days" type="number" min="1" max="365" value="{{ old('booking_window_days', $settings->booking_window_days) }}" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></div>
                    </div>
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-between dark:border-gray-800">
                    <a href="{{ route('front.booking') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Preview booking page') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ __('Save changes') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
