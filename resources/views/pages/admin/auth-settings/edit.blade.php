@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-common.page-breadcrumb :pageTitle="$title" />
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Customize the sign-in page and choose what happens after signing out.') }}</p>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin-auth-settings.update') }}" class="space-y-6 p-5 sm:p-6">
                @csrf @method('PUT')
                @if ($errors->any())<div><x-ui.alert variant="error" :title="__('Please check the form')"><ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-ui.alert></div>@endif
                @if (session('status'))<div role="status" class="rounded-xl border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700">{{ session('status') }}</div>@endif

                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Login page branding') }}</legend>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="login_brand_name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Clinic name') }}</label><input id="login_brand_name" name="login_brand_name" value="{{ old('login_brand_name', $settings->login_brand_name) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                        <div><label for="login_eyebrow" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Login brand label') }}</label><input id="login_eyebrow" name="login_eyebrow" value="{{ old('login_eyebrow', $settings->login_eyebrow) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="login_heading" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Login heading') }}</label><input id="login_heading" name="login_heading" value="{{ old('login_heading', $settings->login_heading) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                        <div><label for="login_footer" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Login footer note') }}</label><input id="login_footer" name="login_footer" value="{{ old('login_footer', $settings->login_footer) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                    </div>
                    <div><label for="login_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Login description') }}</label><textarea id="login_description" name="login_description" rows="2" required maxlength="2000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('login_description', $settings->login_description) }}</textarea></div>
                    @if ($settings->logo_path)<div class="flex flex-wrap items-center gap-4"><img src="{{ asset('storage/'.$settings->logo_path) }}" alt="{{ __('Current login logo') }}" class="size-20 rounded-xl border border-gray-200 bg-white object-contain p-2 dark:border-gray-700"><label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300"><input type="checkbox" name="remove_logo" value="1" class="size-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20">{{ __('Remove current image') }}</label></div>@endif
                    <div><label for="logo" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Login logo') }}</label><input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="w-full overflow-hidden rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:me-4 file:border-0 file:bg-gray-50 file:px-4 file:py-3 file:font-medium file:text-gray-700 hover:file:bg-gray-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-300"><p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('JPG, PNG, or WebP. Maximum file size: 3 MB.') }}</p></div>
                </fieldset>

                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Login information panel') }}</legend>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="panel_badge" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Panel badge') }}</label><input id="panel_badge" name="panel_badge" value="{{ old('panel_badge', $settings->panel_badge) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                        <div><label for="panel_heading" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Panel heading') }}</label><input id="panel_heading" name="panel_heading" value="{{ old('panel_heading', $settings->panel_heading) }}" required maxlength="255" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                    </div>
                    <div><label for="panel_description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Panel description') }}</label><textarea id="panel_description" name="panel_description" rows="2" required maxlength="2000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('panel_description', $settings->panel_description) }}</textarea></div>
                </fieldset>

                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Logout behavior') }}</legend>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div><label for="logout_title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Logout confirmation title') }}</label><input id="logout_title" name="logout_title" value="{{ old('logout_title', $settings->logout_title) }}" required maxlength="180" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"></div>
                        <div><label for="logout_redirect" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('After logout, go to') }}</label><select id="logout_redirect" name="logout_redirect" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"><option value="home" @selected(old('logout_redirect', $settings->logout_redirect) === 'home')>{{ __('Public homepage') }}</option><option value="login" @selected(old('logout_redirect', $settings->logout_redirect) === 'login')>{{ __('Login page') }}</option></select></div>
                    </div>
                    <div><label for="logout_message" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Logout confirmation message') }}</label><textarea id="logout_message" name="logout_message" rows="2" required maxlength="1000" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('logout_message', $settings->logout_message) }}</textarea></div>
                </fieldset>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-between dark:border-gray-800">
                    <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Preview login page') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ __('Save changes') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
