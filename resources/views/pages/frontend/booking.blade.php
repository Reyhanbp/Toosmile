@extends('pages.frontend.layout')
@section('title', __('Booking Online').' | Toosmile Dental')
@section('content')
<x-frontend.page-hero
    :eyebrow="$pageSettings->hero_eyebrow"
    :title="$pageSettings->hero_title"
    :description="$pageSettings->hero_description"
/>

<section class="bg-brand-light py-12 lg:py-16">
    <div class="mx-auto max-w-3xl px-5 sm:px-6">
        <div class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-white px-6 py-6 sm:px-9">
                <div class="flex items-center gap-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-brand-light text-xl text-brand-blue"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                    <div>
                        <h2 class="text-xl font-extrabold text-brand-dark">{{ $pageSettings->form_title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $pageSettings->form_description }}</p>
                    </div>
                </div>
            </div>

            <form id="booking-form" class="space-y-5 p-6 sm:p-9" method="POST" action="{{ route('front.booking.store') }}">
                @csrf
                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Nama lengkap') }} <span class="text-brand-blue">*</span></label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition placeholder:text-slate-400 focus:border-brand-blue focus:ring-4 focus:ring-blue-100" placeholder="{{ __('Nama kamu') }}">
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Nomor WhatsApp') }} <span class="text-brand-blue">*</span></label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition placeholder:text-slate-400 focus:border-brand-blue focus:ring-4 focus:ring-blue-100" placeholder="08xxxxxxxxxx">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="service" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Layanan') }} <span class="text-brand-blue">*</span></label>
                        <select id="service" name="service" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-blue-100">
                            <option value="">{{ __('Pilih layanan') }}</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->name }}" @selected(old('service') === $service->name)>{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="doctor_id" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Pilih dokter') }} <span class="text-brand-blue">*</span></label>
                        <select id="doctor_id" name="doctor_id" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-blue-100">
                            <option value="">{{ __('Pilih dokter') }}</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" @selected((string) old('doctor_id') === (string) $doctor->id)>{{ $doctor->name }} — {{ $doctor->specialty }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="preferred_date" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Tanggal pilihan') }} <span class="text-brand-blue">*</span></label>
                        <input id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays($pageSettings->booking_window_days)->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="preferred_time" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Pilih jam') }} <span class="text-brand-blue">*</span></label>
                        <select id="preferred_time" name="preferred_time" required disabled data-placeholder="{{ __('Pilih dokter dan tanggal dahulu') }}" data-loading="{{ __('Memuat jam tersedia...') }}" data-empty="{{ __('Tidak ada jam tersedia') }}" data-select="{{ __('Pilih jam') }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition focus:border-brand-blue focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-400">
                            <option value="">{{ __('Pilih dokter dan tanggal dahulu') }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="notes" class="mb-2 block text-sm font-bold text-brand-dark">{{ __('Catatan') }} <span class="font-normal text-slate-400">({{ __('opsional') }})</span></label>
                    <textarea id="notes" name="notes" rows="3" maxlength="2000" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-brand-dark outline-none transition placeholder:text-slate-400 focus:border-brand-blue focus:ring-4 focus:ring-blue-100" placeholder="{{ __('Ceritakan kebutuhan atau waktu yang diinginkan') }}">{{ old('notes') }}</textarea>
                </div>

                @if ($pageSettings->notice)<p class="rounded-xl bg-brand-light px-4 py-3 text-sm leading-6 text-slate-600">{{ $pageSettings->notice }}</p>@endif
                <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-yellow px-6 py-4 text-sm font-extrabold text-brand-dark shadow-sm transition hover:-translate-y-0.5 hover:bg-amber-400" type="submit">
                    <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i>{{ __('Kirim booking & lanjut ke WhatsApp') }}
                </button>
                <p class="text-center text-xs leading-5 text-slate-500">{{ __('Data booking akan disimpan. Jadwal terkonfirmasi setelah tim klinik membalas pesan WhatsApp.') }}</p>
            </form>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const doctor = document.getElementById('doctor_id');
        const date = document.getElementById('preferred_date');
        const time = document.getElementById('preferred_time');
        const oldTime = @js(old('preferred_time', ''));
        const endpoint = @js(route('front.booking.slots'));
        let requestNumber = 0;

        const showPlaceholder = (message, disabled = true) => {
            time.replaceChildren(new Option(message, ''));
            time.disabled = disabled;
        };

        const loadSlots = async () => {
            const currentRequest = ++requestNumber;
            showPlaceholder(time.dataset.loading);
            if (!doctor.value || !date.value) {
                showPlaceholder(time.dataset.placeholder);
                return;
            }

            try {
                const query = new URLSearchParams({ doctor_id: doctor.value, date: date.value });
                const response = await fetch(`${endpoint}?${query}`, { headers: { Accept: 'application/json' } });
                const result = await response.json();
                if (currentRequest !== requestNumber) return;

                if (!response.ok || !Array.isArray(result.slots) || result.slots.length === 0) {
                    showPlaceholder(time.dataset.empty);
                    return;
                }

                showPlaceholder(time.dataset.select, false);
                result.slots.forEach((slot) => time.add(new Option(slot, slot)));
                if (result.slots.includes(oldTime)) time.value = oldTime;
            } catch (error) {
                if (currentRequest === requestNumber) showPlaceholder(time.dataset.empty);
            }
        };

        doctor.addEventListener('change', loadSlots);
        date.addEventListener('change', loadSlots);
        if (doctor.value && date.value) loadSlots();
    });
</script>
@endsection
