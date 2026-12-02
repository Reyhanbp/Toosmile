@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl">
        <x-common.page-breadcrumb pageTitle="{{ __('Admin Accounts') }}" />

        @if (session('status'))
            <div class="mb-5"><x-ui.alert variant="success" :title="__('Success')" :message="session('status')" /></div>
        @endif
        @if ($errors->any())
            <div class="mb-5"><x-ui.alert variant="error" :title="__('Could not complete the action')" :message="$errors->first()" /></div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 sm:px-6">
                <div>
                    <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Admin Accounts') }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Manage the accounts used to sign in to the admin dashboard.') }}</p>
                </div>
                <a href="{{ route('admin-users.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <svg class="size-5 stroke-current" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4.167v11.666M4.167 10h11.666" stroke-width="1.5" stroke-linecap="round" /></svg>
                    {{ __('Add Admin') }}
                </a>
            </div>

            <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">
                <form method="GET" action="{{ route('admin-users.index') }}" class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative block w-full sm:max-w-sm">
                        <span class="sr-only">{{ __('Search by name or email') }}</span>
                        <svg class="absolute start-3 top-1/2 size-5 -translate-y-1/2 stroke-current text-gray-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9.167" cy="9.167" r="5.833" stroke-width="1.5"/><path d="m13.5 13.5 3.167 3.167" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <input name="search" value="{{ $search }}" placeholder="{{ __('Search by name or email') }}" class="h-11 w-full rounded-xl border border-gray-300 bg-white py-2 ps-10 pe-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                    </label>
                    <button class="h-11 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>
                    @if ($search !== '')
                        <a href="{{ route('admin-users.index') }}" class="inline-flex h-11 items-center text-sm font-medium text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">{{ __('Clear') }}</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-white/[0.02]"><tr>
                        <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Name') }}</th>
                        <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Email') }}</th>
                        <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Created') }}</th>
                        <th class="px-5 py-3.5 text-end text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="flex size-10 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><p class="font-medium text-gray-800 dark:text-white/90">{{ $user->name }} @if ($user->is(auth()->user()))<span class="ms-1 text-xs text-brand-500">({{ __('You') }})</span>@endif</p><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Admin account') }}</p></div></div></td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 sm:px-6 dark:text-gray-300">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500 sm:px-6 dark:text-gray-400">{{ $user->created_at?->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6"><div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin-users.edit', $user) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Edit') }}</a>
                                    @unless ($user->is(auth()->user()))
                                        <div x-data="{ confirmDelete: false }">
                                            <button type="button" @click="confirmDelete = true" class="rounded-lg border border-error-200 px-3 py-2 text-xs font-medium text-error-600 hover:bg-error-50 dark:border-error-500/30 dark:text-error-400 dark:hover:bg-error-500/10">{{ __('Delete') }}</button>
                                            <div x-show="confirmDelete" x-cloak @keydown.escape.window="confirmDelete = false" class="fixed inset-0 z-99999 flex items-center justify-center p-5" role="dialog" aria-modal="true" aria-labelledby="delete-admin-title-{{ $user->id }}">
                                                <button type="button" aria-label="{{ __('Close confirmation') }}" @click="confirmDelete = false" class="absolute inset-0 size-full bg-gray-900/50 backdrop-blur-sm"></button>
                                                <div class="relative w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                                                    <div class="mb-4 flex size-12 items-center justify-center rounded-full bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400"><svg class="size-6 stroke-current" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m4 4v6m6-6v6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                                                    <h2 id="delete-admin-title-{{ $user->id }}" class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Delete admin account?') }}</h2>
                                                    <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400">{{ __('This will permanently remove the account for :name.', ['name' => $user->name]) }}</p>
                                                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                                        <button type="button" @click="confirmDelete = false" class="h-11 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</button>
                                                        <form method="POST" action="{{ route('admin-users.destroy', $user) }}">@csrf @method('DELETE')<button type="submit" class="h-11 rounded-xl bg-error-500 px-4 text-sm font-medium text-white transition hover:bg-error-600">{{ __('Yes, delete account') }}</button></form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endunless
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('No admin accounts found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">{{ $users->links() }}</div>
            @endif
        </section>
    </div>
@endsection
