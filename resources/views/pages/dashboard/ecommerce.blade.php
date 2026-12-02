@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <x-common.page-breadcrumb :pageTitle="$title" />

        <section class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90">{{ __('Clinic overview') }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Your bookings and website content at a glance.') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin-bookings.index') }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5"><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ __('View bookings') }}</a>
                <a href="{{ route('front.booking') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center gap-2 rounded-xl bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>{{ __('Open booking page') }}</a>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => __('Bookings today'), 'value' => $todayBookings, 'icon' => 'fa-calendar-day', 'tone' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/10'],
                ['label' => __('Appointments in the next 7 days'), 'value' => $upcomingBookingsCount, 'icon' => 'fa-calendar-check', 'tone' => 'bg-success-50 text-success-600 dark:bg-success-500/10'],
                ['label' => __('Total booking requests'), 'value' => $totalBookings, 'icon' => 'fa-clipboard-list', 'tone' => 'bg-orange-50 text-orange-600 dark:bg-orange-500/10'],
                ['label' => __('Active doctors'), 'value' => $activeDoctors, 'icon' => 'fa-user-doctor', 'tone' => 'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/10'],
            ] as $metric)
                <article class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-start justify-between gap-3"><p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $metric['label'] }}</p><span class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $metric['tone'] }}"><i class="fa-solid {{ $metric['icon'] }}" aria-hidden="true"></i></span></div>
                    <p class="mt-4 text-3xl font-bold text-gray-800 dark:text-white/90">{{ number_format($metric['value']) }}</p>
                </article>
            @endforeach
        </section>

        <div class="grid gap-6 xl:grid-cols-5">
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 xl:col-span-3">
                <div class="flex flex-col gap-2 border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div><h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Upcoming appointments') }}</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Scheduled from today through the next 7 days.') }}</p></div>
                    <a href="{{ route('admin-bookings.index') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">{{ __('View all') }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($upcomingBookings as $booking)
                        <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-11 shrink-0 flex-col items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400"><span class="text-[10px] font-semibold uppercase">{{ $booking->preferred_date->translatedFormat('M') }}</span><span class="text-sm font-bold">{{ $booking->preferred_date->format('d') }}</span></span>
                                <div class="min-w-0"><p class="truncate font-medium text-gray-800 dark:text-white/90">{{ $booking->name }}</p><p class="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">{{ $booking->service }} · {{ $booking->doctor?->name ?? __('Doctor not available') }}</p></div>
                            </div>
                            <div class="flex shrink-0 items-center gap-3 ps-14 sm:ps-0"><span class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $booking->preferred_time ? substr($booking->preferred_time, 0, 5) : __('Time not set') }}</span><a href="{{ route('admin-bookings.index') }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Details') }}</a></div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center"><span class="mx-auto flex size-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-800"><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i></span><p class="mt-3 font-medium text-gray-700 dark:text-gray-300">{{ __('No upcoming appointments') }}</p><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('New customer bookings will appear here.') }}</p></div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900 sm:p-6 xl:col-span-2">
                <div class="flex items-start justify-between gap-3"><div><h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Website content') }}</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Active content currently shown to visitors.') }}</p></div><a href="{{ route('admin-homepage-settings.edit') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">{{ __('Homepage settings') }}</a></div>
                <div class="mt-5 space-y-2">
                    @foreach ($contentCounts as $item)
                        <a href="{{ route($item['route']) }}" class="flex items-center justify-between rounded-xl border border-gray-100 px-4 py-3 transition hover:border-brand-200 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.03]">
                            <span class="flex items-center gap-3 text-sm font-medium text-gray-700 dark:text-gray-300"><i class="fa-solid {{ $item['icon'] }} w-5 text-center text-gray-400" aria-hidden="true"></i>{{ $item['label'] }}</span>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ number_format($item['count']) }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6"><div><h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Recent bookings') }}</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Latest booking requests from customers.') }}</p></div><a href="{{ route('admin-bookings.index') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">{{ __('View all') }} <span aria-hidden="true">→</span></a></div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-white/[0.02]"><tr>
                        @foreach ([__('Customer'), __('Service'), __('Doctor'), __('Preferred date'), __('Received')] as $heading)<th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ $heading }}</th>@endforeach
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($recentBookings as $booking)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6"><p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $booking->name }}</p><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $booking->phone }}</p></td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $booking->service }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $booking->doctor?->name ?? __('Doctor not available') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $booking->preferred_date->format('d M Y') }}{{ $booking->preferred_time ? ' · '.substr($booking->preferred_time, 0, 5) : '' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $booking->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('No bookings found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
