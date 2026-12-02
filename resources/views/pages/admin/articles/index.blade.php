@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl">
    <x-common.page-breadcrumb :pageTitle="__('Article Data')" />
    @if (session('status'))<div class="mb-5"><x-ui.alert variant="success" :title="__('Success')" :message="session('status')" /></div>@endif
    @if ($errors->any())<div class="mb-5"><x-ui.alert variant="error" :title="__('Could not complete the action')" :message="$errors->first()" /></div>@endif
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 sm:px-6">
            <div><h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Article Data') }}</h1><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Write and publish articles for clinic visitors.') }}</p></div>
            <a href="{{ route('admin-articles.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">+ {{ __('Add Article') }}</a>
        </div>
        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6"><form method="GET" action="{{ route('admin-articles.index') }}" class="flex flex-col gap-3 sm:flex-row"><label class="block w-full sm:max-w-sm"><span class="sr-only">{{ __('Search articles') }}</span><input name="search" value="{{ $search }}" placeholder="{{ __('Search articles') }}" class="h-11 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" /></label><button class="h-11 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>@if ($search !== '')<a href="{{ route('admin-articles.index') }}" class="inline-flex h-11 items-center text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Clear') }}</a>@endif</form></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-white/[0.02]"><tr><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Article') }}</th><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Categories') }}</th><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Publish date') }}</th><th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Status') }}</th><th class="px-5 py-3.5 text-end text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Actions') }}</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                            <td class="px-5 py-4 sm:px-6"><div class="flex items-center gap-3">@if ($article->cover_image_path)<img src="{{ asset('storage/'.$article->cover_image_path) }}" alt="" class="size-12 rounded-xl object-cover" />@else<span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400"><i class="fa-solid fa-tooth" aria-hidden="true"></i></span>@endif<div><p class="font-medium text-gray-800 dark:text-white/90">{{ $article->title }}</p><p class="mt-0.5 max-w-xl truncate text-xs text-gray-500 dark:text-gray-400">{{ $article->summary }}</p></div></div></td>
                            <td class="px-5 py-4 sm:px-6"><div class="flex max-w-xs flex-wrap gap-1.5">@forelse ($article->categories as $category)<span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">{{ $category->name }}</span>@empty<span class="text-xs text-gray-500">—</span>@endforelse</div></td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 sm:px-6 dark:text-gray-300">{{ $article->published_at?->format('d M Y H:i') ?? __('Publish immediately') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $article->publication_status === __('Scheduled') ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/10 dark:text-warning-400' : ($article->publication_status === __('Draft') ? 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' : 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400') }}">{{ $article->publication_status }}</span></td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6"><div class="flex items-center justify-end gap-2">@if ($article->is_visible_on_website)<a href="{{ route('front.artikel.show', $article->slug) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">{{ __('View') }}</a>@endif<a href="{{ route('admin-articles.edit', $article) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Edit') }}</a><form method="POST" action="{{ route('admin-articles.destroy', $article) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this article?') }}')">@csrf @method('DELETE')<button type="submit" class="rounded-lg border border-error-200 px-3 py-2 text-xs font-medium text-error-600 hover:bg-error-50 dark:border-error-500/30 dark:text-error-400 dark:hover:bg-error-500/10">{{ __('Delete') }}</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('No articles found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())<div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">{{ $articles->links() }}</div>@endif
    </section>
</div>
@endsection
