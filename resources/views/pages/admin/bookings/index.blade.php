@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl">
        <x-common.page-breadcrumb :pageTitle="__('Booking Data')" />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-gray-800 sm:px-6">
                <h1 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Booking Data') }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Review customer booking requests and contact them on WhatsApp.') }}</p>
            </div>

            <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">
                <form method="GET" action="{{ route('admin-bookings.index') }}" class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative block w-full sm:max-w-sm">
                        <span class="sr-only">{{ __('Search bookings') }}</span>
                        <svg class="absolute start-3 top-1/2 size-5 -translate-y-1/2 stroke-current text-gray-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9.167" cy="9.167" r="5.833" stroke-width="1.5"/><path d="m13.5 13.5 3.167 3.167" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <input name="search" value="{{ $search }}" placeholder="{{ __('Search by customer, WhatsApp, or service') }}" class="h-11 w-full rounded-xl border border-gray-300 bg-white py-2 ps-10 pe-4 text-sm text-gray-800 outline-hidden placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90" />
                    </label>
                    <button class="h-11 rounded-xl border border-gray-300 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Search') }}</button>
                    @if ($search !== '')
                        <a href="{{ route('admin-bookings.index') }}" class="inline-flex h-11 items-center text-sm font-medium text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">{{ __('Clear') }}</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-white/[0.02]">
                        <tr>
                            <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Customer') }}</th>
                            <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Service') }}</th>
                            <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Preferred date') }}</th>
                            <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Doctor and time') }}</th>
                            <th class="px-5 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Notes') }}</th>
                            <th class="px-5 py-3.5 text-end text-xs font-semibold uppercase tracking-wider text-gray-500 sm:px-6">{{ __('Contact') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($bookings as $booking)
                            @php
                                $customerNumber = preg_replace('/\D+/', '', $booking->phone);
                                if (str_starts_with($customerNumber, '0')) {
                                    $customerNumber = '62'.substr($customerNumber, 1);
                                } elseif (str_starts_with($customerNumber, '8')) {
                                    $customerNumber = '62'.$customerNumber;
                                }
                                $chatMessage = __('Halo :name, kami dari Toosmile Dental ingin mengonfirmasi booking :service dengan dokter :doctor pada tanggal :date pukul :time. Kapan waktu yang cocok untuk dihubungi?', [
                                    'name' => $booking->name,
                                    'service' => $booking->service,
                                    'doctor' => $booking->doctor?->name ?? __('Doctor not available'),
                                    'date' => $booking->preferred_date->format('d-m-Y'),
                                    'time' => $booking->preferred_time ? substr($booking->preferred_time, 0, 5) : '-',
                                ]);
                            @endphp
                            <tr class="align-top hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                    <p class="font-medium text-gray-800 dark:text-white/90">{{ $booking->name }}</p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $booking->phone }}</p>
                                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">{{ __('Received :date', ['date' => $booking->created_at->format('d M Y, H:i')]) }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ __($booking->service) }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ $booking->preferred_date->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300"><span class="font-medium">{{ $booking->doctor?->name ?? __('Doctor not available') }}</span><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $booking->preferred_time ? substr($booking->preferred_time, 0, 5) : '—' }}</p></td>
                                <td class="max-w-xs px-5 py-4 text-sm text-gray-600 sm:px-6 dark:text-gray-400">{{ $booking->notes ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-end sm:px-6">
                                    <a href="https://wa.me/{{ $customerNumber }}?text={{ rawurlencode($chatMessage) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-lg bg-success-500 px-3 py-2 text-xs font-medium text-white transition hover:bg-success-600">
                                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>{{ __('Chat customer') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">{{ __('No bookings found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">{{ $bookings->links() }}</div>
            @endif
        </section>
    </div>
@endsection
