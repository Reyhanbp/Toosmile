@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl">
    <x-common.page-breadcrumb :pageTitle="$title" />
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
            <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $isEditing ? __('Edit Service') : __('Add Service') }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Service details appear on the public services page when active.') }}</p>
        </div>
        <form method="POST" action="{{ $isEditing ? route('admin-services.update', $service) : route('admin-services.store') }}" class="space-y-5 p-5 sm:p-6">
            @csrf @if ($isEditing) @method('PUT') @endif
            @if ($errors->any())<div><x-ui.alert variant="error" :title="__('Please check the form')"><ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-ui.alert></div>@endif
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Service name') }} <span class="text-error-500">*</span></label>
                <input id="name" name="name" value="{{ old('name', $service->name) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
            </div>
            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }} <span class="text-error-500">*</span></label>
                <textarea id="description" name="description" rows="4" required maxlength="2000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('description', $service->description) }}</textarea>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="icon_key" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Service icon') }}</label>
                    <select id="icon_key" name="icon_key" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">
                        @foreach (\App\Models\Service::icons() as $key => $icon)<option value="{{ $key }}" @selected(old('icon_key', $service->icon_key ?: 'tooth') === $key)>{{ $icon['label'] }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label for="price_label" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Price label') }}</label>
                    <input id="price_label" name="price_label" value="{{ old('price_label', $service->price_label) }}" maxlength="120" placeholder="{{ __('Example: Starting from Rp 250,000') }}" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>
            </div>
            <div>
                <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Status') }}</label>
                <select id="is_active" name="is_active" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">
                    <option value="1" @selected((string) old('is_active', (int) ($service->exists ? $service->is_active : true)) === '1')>{{ __('Active') }}</option>
                    <option value="0" @selected((string) old('is_active', (int) ($service->exists ? $service->is_active : true)) === '0')>{{ __('Inactive') }}</option>
                </select>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                <a href="{{ route('admin-services.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</a>
                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ $isEditing ? __('Save changes') : __('Add Service') }}</button>
            </div>
        </form>
    </section>
</div>
@endsection
