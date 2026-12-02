@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl">
    <x-common.page-breadcrumb :pageTitle="__('Service Data')" />
    @if (session('status'))<div class="mb-5"><x-ui.alert variant="success" :title="__('Success')" :message="session('status')" /></div>@endif
    @if ($errors->any())<div class="mb-5"><x-ui.alert variant="error" :title="__('Could not complete the action')" :message="$errors->first()" /></div>@endif
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 sm:px-6">
            <div><h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Service Data') }}</h1><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Manage services displayed on the clinic website.') }}</p></div>
            <a href="{{ route('admin-services.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">＋ {{ __('Add Service') }}</a>
        </div>
        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">
            <form method="GET" action="{{ route('admin-services.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <label class="block w-full sm:max-w-sm"><span class="sr-only">{{ __('Search services') }}</span><input name="search" value="{{ $search }}" placeholder="{{ __('Search services') }}" class="h-11 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></label>
                <button class="h-11 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>
                @if ($search !== '')<a href="{{ route('admin-services.index') }}" class="inline-flex h-11 items-center text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Clear') }}</a>@endif
            </form>
        </div>
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-white/[0.02]"><tr><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Service') }}</th><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Price label') }}</th><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Status') }}</th><th class="px-5 py-3.5 text-end text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Actions') }}</th></tr></thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($services as $service)
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]"><td class="px-5 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400"><i class="fa-solid {{ $service->icon_class }}" aria-hidden="true"></i></span><div><p class="font-medium text-gray-800 dark:text-white/90">{{ $service->name }}</p><p class="mt-0.5 max-w-xl truncate text-xs text-gray-500 dark:text-gray-400">{{ $service->description }}</p></div></div></td><td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ $service->price_label ?: '—' }}</td><td class="whitespace-nowrap px-5 py-4 sm:px-6"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $service->is_active ? 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">{{ $service->is_active ? __('Active') : __('Inactive') }}</span></td><td class="whitespace-nowrap px-5 py-4 sm:px-6"><div class="flex items-center justify-end gap-2"><a href="{{ route('admin-services.edit', $service) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Edit') }}</a><form method="POST" action="{{ route('admin-services.destroy', $service) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this service?') }}')">@csrf @method('DELETE')<button type="submit" class="rounded-lg border border-error-200 px-3 py-2 text-xs font-medium text-error-600 hover:bg-error-50 dark:border-error-500/30 dark:text-error-400 dark:hover:bg-error-500/10">{{ __('Delete') }}</button></form></div></td></tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('No services found.') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if ($services->hasPages())<div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">{{ $services->links() }}</div>@endif
    </section>
</div>
@endsection
