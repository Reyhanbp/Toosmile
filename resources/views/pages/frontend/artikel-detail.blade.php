@extends('pages.frontend.layout')
@section('title', __($article->title).' | Toosmile Dental')
@section('content')
<article class="bg-white">
    <div class="mx-auto max-w-4xl px-5 pb-16 pt-10 sm:px-6 lg:pb-24 lg:pt-14">
        <a href="{{ route('front.artikel') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:text-brand-dark"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>{{ __('Back to articles') }}</a>
        <div class="mt-8"><div class="flex flex-wrap gap-2">@foreach ($article->categories as $category)<span class="inline-flex rounded-full bg-brand-light px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-brand-blue">{{ __($category->name) }}</span>@endforeach</div><h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-brand-dark sm:text-4xl lg:text-5xl">{{ __($article->title) }}</h1><p class="mt-5 text-lg leading-8 text-slate-600">{{ __($article->summary) }}</p><div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500"><span>{{ __('Published :date', ['date' => ($article->published_at ?? $article->created_at)->translatedFormat('d F Y')]) }}</span><span class="flex items-center gap-2"><i class="fa-regular fa-clock text-brand-blue" aria-hidden="true"></i>{{ __(':minutes min read', ['minutes' => $article->read_minutes]) }}</span></div></div>
        @if ($article->cover_image_path)<img src="{{ asset('storage/'.$article->cover_image_path) }}" alt="{{ $article->title }}" class="mt-8 max-h-[28rem] w-full rounded-3xl object-cover shadow-theme-md" />@endif
        <div class="prose prose-slate mt-10 max-w-none text-base leading-8 text-slate-700 sm:text-lg">{!! nl2br(e($article->content)) !!}</div>
        <div class="mt-12 rounded-2xl bg-brand-light p-6 sm:flex sm:items-center sm:justify-between sm:p-8"><div><h2 class="text-xl font-extrabold text-brand-dark">{{ __('Need a dental consultation?') }}</h2><p class="mt-1 text-sm text-slate-600">{{ __('Our team is ready to help you choose the right care.') }}</p></div><a href="{{ route('front.booking') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-yellow px-5 py-3 text-sm font-extrabold text-brand-dark transition hover:bg-amber-400 sm:mt-0">{{ __('Book an appointment') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
    </div>
</article>
@endsection
