@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-common.page-breadcrumb :pageTitle="$title" />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 sm:px-6 dark:border-gray-800">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $isEditing ? __('Edit Doctor') : __('Add Doctor') }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Doctor details and photo will be shown on the public doctor page when active.') }}</p>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ $isEditing ? route('admin-doctors.update', $doctor) : route('admin-doctors.store') }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                @if ($isEditing) @method('PUT') @endif

                @if ($errors->any())<div><x-ui.alert variant="error" :title="__('Please check the form')"><ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-ui.alert></div>@endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Full name') }} <span class="text-error-500">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $doctor->name) }}" required autocomplete="name" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>

                <div>
                    <label for="specialty" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Specialty') }} <span class="text-error-500">*</span></label>
                    <input id="specialty" name="specialty" type="text" value="{{ old('specialty', $doctor->specialty) }}" required placeholder="{{ __('Example: General Dentist, Orthodontist') }}" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Phone number') }} <span class="text-error-500">*</span></label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $doctor->phone) }}" required autocomplete="tel" placeholder="{{ __('Example: +62 812 3456 7890') }}" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Email address') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $doctor->email) }}" autocomplete="email" class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                    </div>
                </div>

                <div x-data="{ photoPreview: @js($isEditing && $doctor->photo_path ? asset('storage/'.$doctor->photo_path) : null) }">
                    <label for="photo" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Doctor photo') }} @unless ($isEditing)<span class="text-error-500">*</span>@endunless</label>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div x-show="photoPreview" x-cloak class="size-20 shrink-0 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700"><img :src="photoPreview" alt="{{ __('Doctor photo preview') }}" class="size-full object-cover" /></div>
                        <div class="min-w-0 flex-1">
                            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" @change="photoPreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : photoPreview" @unless ($isEditing) required @endunless class="w-full overflow-hidden rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:me-4 file:border-0 file:bg-gray-50 file:px-4 file:py-3 file:font-medium file:text-gray-700 hover:file:bg-gray-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-300" />
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('JPEG, PNG, or WebP. Maximum file size: 3 MB.') }} @if ($isEditing){{ __('Leave empty to keep the current photo.') }}@endif</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="bio" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Short bio') }}</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="2000" placeholder="{{ __('Write a short introduction about the doctor') }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">{{ old('bio', $doctor->bio) }}</textarea>
                </div>

                <fieldset class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800">
                    <legend class="px-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ __('Doctor operating hours') }}</legend>
                    <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">{{ __('Select the days and daily hours when customers can book this doctor.') }}</p>
                    @php($selectedDays = old('operating_days', $doctor->operating_days ?? []))
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach (\App\Models\Doctor::weekdays() as $day => $label)
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300"><input type="checkbox" name="operating_days[]" value="{{ $day }}" @checked(in_array($day, (array) $selectedDays, true)) class="size-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20 dark:border-gray-700" />{{ $label }}</label>
                        @endforeach
                    </div>
                    @error('operating_days')<p class="mt-2 text-sm text-error-500">{{ $message }}</p>@enderror
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div><label for="start_time" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Start time') }}</label><input id="start_time" name="start_time" type="time" value="{{ old('start_time', $doctor->start_time ? substr($doctor->start_time, 0, 5) : '') }}" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />@error('start_time')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror</div>
                        <div><label for="end_time" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('End time') }}</label><input id="end_time" name="end_time" type="time" value="{{ old('end_time', $doctor->end_time ? substr($doctor->end_time, 0, 5) : '') }}" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />@error('end_time')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror</div>
                    </div>
                </fieldset>

                <div>
                    <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Status') }}</label>
                    <select id="is_active" name="is_active" required class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90">
                        <option value="1" @selected((string) old('is_active', (int) ($doctor->exists ? $doctor->is_active : true)) === '1')>{{ __('Active') }}</option>
                        <option value="0" @selected((string) old('is_active', (int) ($doctor->exists ? $doctor->is_active : true)) === '0')>{{ __('Inactive') }}</option>
                    </select>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                    <a href="{{ route('admin-doctors.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">{{ $isEditing ? __('Save changes') : __('Add Doctor') }}</button>
                </div>
            </form>
        </section>
    </div>
@endsection
