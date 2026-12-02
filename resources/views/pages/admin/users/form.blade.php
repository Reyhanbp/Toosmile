@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-common.page-breadcrumb :pageTitle="$title" />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 sm:px-6 dark:border-gray-800">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $isEditing ? __('Edit Admin Account') : __('Create Admin Account') }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Use this account to sign in to the admin dashboard.') }}</p>
            </div>

            <form method="POST" action="{{ $isEditing ? route('admin-users.update', $user) : route('admin-users.store') }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                @if ($isEditing) @method('PUT') @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-400" role="alert">
                        <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Full name') }} <span class="text-error-500">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Email address') }} <span class="text-error-500">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $isEditing ? __('New password') : __('Password') }} @unless ($isEditing)<span class="text-error-500">*</span>@endunless</label>
                    <input id="password" name="password" type="password" @unless ($isEditing) required @endunless autocomplete="new-password" placeholder="{{ $isEditing ? __('Leave blank to keep the current password') : __('At least 8 characters') }}" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Confirm password') }} @unless ($isEditing)<span class="text-error-500">*</span>@endunless</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @unless ($isEditing) required @endunless autocomplete="new-password" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                    @if ($isEditing)<p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('Leave both password fields blank if you do not want to change it.') }}</p>@endif
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                    <a href="{{ route('admin-users.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ $isEditing ? __('Save changes') : __('Create account') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
