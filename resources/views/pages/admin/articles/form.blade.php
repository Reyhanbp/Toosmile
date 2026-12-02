@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl">
        <x-common.page-breadcrumb :pageTitle="$title" />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    {{ $isEditing ? __('Edit Article') : __('Add Article') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Published articles can be read by visitors from the public article page.') }}
                </p>
            </div>

            <form
                method="POST"
                enctype="multipart/form-data"
                action="{{ $isEditing ? route('admin-articles.update', $article) : route('admin-articles.store') }}"
                class="space-y-5 p-5 sm:p-6"
            >
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div>
                        <x-ui.alert variant="error" :title="__('Please check the form')">
                            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-gray-600 dark:text-gray-300">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-ui.alert>
                    </div>
                @endif

                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Article title') }} <span class="text-error-500">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        value="{{ old('title', $article->title) }}"
                        required
                        maxlength="255"
                        class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                    />
                </div>

                @php($selectedCategoryIds = old('category_ids', $article->exists ? $article->categories->pluck('id')->all() : []))

                <fieldset>
                    <legend class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Categories') }} <span class="text-error-500">*</span>
                    </legend>
                    <p class="mb-3 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Select one or more categories for this article.') }}
                    </p>

                    @if ($categories->isNotEmpty())
                        <div
                            x-data="{
                                open: false,
                                query: '',
                                options: @js($categories->map(fn ($category) => ['id' => $category->id, 'name' => $category->name])->values()),
                                selected: @js(array_map('intval', (array) $selectedCategoryIds)),
                                get selectedOptions() {
                                    return this.options.filter(option => this.selected.includes(option.id))
                                },
                                get filteredOptions() {
                                    return this.options.filter(option => option.name.toLowerCase().includes(this.query.toLowerCase()))
                                },
                                toggle(id) {
                                    this.selected = this.selected.includes(id) ? this.selected.filter(selectedId => selectedId !== id) : [...this.selected, id]
                                },
                                remove(id) {
                                    this.selected = this.selected.filter(selectedId => selectedId !== id)
                                }
                            }"
                            class="relative"
                            @keydown.escape.window="open = false"
                        >
                            <button
                                type="button"
                                @click="open = !open"
                                :aria-expanded="open"
                                class="flex min-h-12 w-full flex-wrap items-center gap-2 rounded-xl border border-gray-300 bg-white px-3 py-2 text-start text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                            >
                                <template x-if="selectedOptions.length === 0">
                                    <span class="px-1 text-gray-400">{{ __('Select categories') }}</span>
                                </template>

                                <template x-for="option in selectedOptions" :key="option.id">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                                        <span x-text="option.name"></span>
                                        <span
                                            role="button"
                                            tabindex="0"
                                            :aria-label="'{{ __('Remove category') }} ' + option.name"
                                            @click.stop="remove(option.id)"
                                            @keydown.enter.stop="remove(option.id)"
                                            @keydown.space.prevent.stop="remove(option.id)"
                                            class="cursor-pointer text-brand-600 hover:text-error-500 dark:text-brand-400"
                                        >&times;</span>
                                    </span>
                                </template>

                                <svg
                                    class="ms-auto size-4 shrink-0 stroke-current text-gray-400"
                                    :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <path d="m5 7.5 5 5 5-5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                class="absolute z-50 mt-2 w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-theme-lg dark:border-gray-700 dark:bg-gray-900"
                            >
                                <div class="border-b border-gray-200 p-2 dark:border-gray-800">
                                    <input
                                        type="search"
                                        x-model="query"
                                        @click.stop
                                        placeholder="{{ __('Search categories') }}"
                                        class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                                    />
                                </div>

                                <ul class="max-h-56 overflow-y-auto p-1.5" role="listbox" aria-multiselectable="true">
                                    <template x-for="option in filteredOptions" :key="option.id">
                                        <li>
                                            <button
                                                type="button"
                                                @click="toggle(option.id)"
                                                class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-start text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5"
                                            >
                                                <span x-text="option.name"></span>
                                                <svg
                                                    x-show="selected.includes(option.id)"
                                                    class="size-4 stroke-current text-brand-500"
                                                    viewBox="0 0 20 20"
                                                    fill="none"
                                                    aria-hidden="true"
                                                >
                                                    <path d="m4 10 4 4 8-8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                        </li>
                                    </template>

                                    <li x-show="filteredOptions.length === 0" class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('No matching categories.') }}
                                    </li>
                                </ul>
                            </div>

                            <template x-for="id in selected" :key="id">
                                <input type="hidden" name="category_ids[]" :value="id" />
                            </template>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ __('No active categories found. Create a category first.') }}
                        </p>
                    @endif

                    @error('category_ids')
                        <p class="mt-2 text-sm text-error-500">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label for="read_minutes" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Estimated reading time (minutes)') }}
                    </label>
                    <input
                        id="read_minutes"
                        name="read_minutes"
                        type="number"
                        min="1"
                        max="120"
                        value="{{ old('read_minutes', $article->read_minutes ?: 5) }}"
                        required
                        class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                    />
                </div>

                <div>
                    <label for="summary" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Short summary') }}
                    </label>
                    <textarea
                        id="summary"
                        name="summary"
                        rows="3"
                        maxlength="1000"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                    >{{ old('summary', $article->summary) }}</textarea>
                </div>

                <div x-data="{ imagePreview: @js($isEditing && $article->cover_image_path ? asset('storage/'.$article->cover_image_path) : null) }">
                    <label for="cover_image" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Cover photo') }}
                    </label>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div x-show="imagePreview" x-cloak class="h-32 w-full overflow-hidden rounded-xl border border-gray-200 sm:w-56 dark:border-gray-700">
                            <img :src="imagePreview" alt="{{ __('Article cover preview') }}" class="size-full object-cover" />
                        </div>

                        <div class="min-w-0 flex-1">
                            <input
                                id="cover_image"
                                name="cover_image"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                @change="imagePreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : imagePreview"
                                class="w-full overflow-hidden rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:me-4 file:border-0 file:bg-gray-50 file:px-4 file:py-3 file:font-medium file:text-gray-700 hover:file:bg-gray-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-300"
                            />
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('JPG, PNG, or WebP. Maximum file size: 5 MB.') }}
                                @if ($isEditing)
                                    {{ __('Leave empty to keep the current photo.') }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="content" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Article content') }} <span class="text-error-500">*</span>
                    </label>
                    <textarea
                        id="content"
                        name="content"
                        rows="16"
                        maxlength="50000"
                        required
                        placeholder="{{ __('Write the full article here. Separate paragraphs with a blank line.') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm leading-7 text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                    >{{ old('content', $article->content) }}</textarea>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Use a blank line to start a new paragraph. The full text will be visible on the article detail page.') }}
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="published_at" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Publish date') }}
                        </label>
                        <input
                            id="published_at"
                            name="published_at"
                            type="datetime-local"
                            value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                            class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                        />
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ __('If left empty, a published article appears immediately. A future date schedules publication.') }}</p>
                    </div>

                    <div>
                        <label for="is_published" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Publication status') }}
                        </label>
                        <select
                            id="is_published"
                            name="is_published"
                            required
                            class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90"
                        >
                            <option value="1" @selected((string) old('is_published', (int) ($article->exists ? $article->is_published : true)) === '1')>
                                {{ __('Published') }}
                            </option>
                            <option value="0" @selected((string) old('is_published', (int) ($article->exists ? $article->is_published : true)) === '0')>
                                {{ __('Draft') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                    <a
                        href="{{ route('admin-articles.index') }}"
                        class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5"
                    >
                        {{ __('Cancel') }}
                    </a>
                    <button
                        type="submit"
                        class="inline-flex h-11 items-center justify-center rounded-xl bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                    >
                        {{ $isEditing ? __('Save changes') : __('Publish article') }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
