<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPageSetting;
use App\Models\Doctor;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $settings = BookingPageSetting::current();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\\+?[0-9\\s().-]{8,30}$/'],
            'service' => ['required', 'string', Rule::exists('services', 'name')->where(fn ($query) => $query->where('is_active', true))],
            'doctor_id' => ['required', 'integer', Rule::exists('doctors', 'id')->where(fn ($query) => $query->where('is_active', true))],
            'preferred_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays($settings->booking_window_days)->toDateString()],
            'preferred_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $doctor = Doctor::query()->where('is_active', true)->findOrFail($validated['doctor_id']);
        if (! in_array($validated['preferred_time'], $this->availableTimes($doctor, $validated['preferred_date'], $settings->slot_minutes), true)) {
            return back()->withInput()->withErrors(['preferred_time' => __('The selected time is no longer available. Please choose another time.')]);
        }

        try {
            $booking = Booking::create($validated);
        } catch (QueryException $exception) {
            if (! in_array((string) $exception->getCode(), ['23000', '23505'], true)
                && ! str_contains(strtolower($exception->getMessage()), 'unique')
                && ! str_contains(strtolower($exception->getMessage()), 'duplicate')) {
                throw $exception;
            }
            return back()->withInput()->withErrors(['preferred_time' => __('The selected time was just booked. Please choose another time.')]);
        }

        $message = implode("\n", [
            'Halo Toosmile Dental, saya sudah mengisi formulir booking.',
            'Kode booking: #'.$booking->id,
            'Nama: '.$booking->name,
            'WhatsApp: '.$booking->phone,
            'Layanan: '.$booking->service,
            'Dokter pilihan: '.$doctor->name,
            'Tanggal pilihan: '.$booking->preferred_date->format('d-m-Y'),
            'Jam pilihan: '.substr($booking->preferred_time, 0, 5),
            'Catatan: '.($booking->notes ?: '-'),
            'Mohon bantu konfirmasi jadwalnya. Terima kasih.',
        ]);

        $clinicNumber = preg_replace('/\\D+/', '', (string) config('clinic.whatsapp_number'));
        $whatsappUrl = 'https://wa.me/'.($clinicNumber ?: '').'?text='.rawurlencode($message);

        return redirect()->away($whatsappUrl);
    }

    public function availableSlots(Request $request): JsonResponse
    {
        $settings = BookingPageSetting::current();
        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', Rule::exists('doctors', 'id')->where(fn ($query) => $query->where('is_active', true))],
            'date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays($settings->booking_window_days)->toDateString()],
        ]);
        $doctor = Doctor::query()->where('is_active', true)->findOrFail($validated['doctor_id']);

        return response()->json(['slots' => $this->availableTimes($doctor, $validated['date'], $settings->slot_minutes)]);
    }

    private function availableTimes(Doctor $doctor, string $dateString, int $slotMinutes): array
    {
        $date = CarbonImmutable::parse($dateString);
        $weekday = strtolower($date->englishDayOfWeek);
        if (! in_array($weekday, $doctor->operating_days ?? [], true) || ! $doctor->start_time || ! $doctor->end_time) {
            return [];
        }

        $cursor = CarbonImmutable::parse($dateString.' '.$doctor->start_time);
        $close = CarbonImmutable::parse($dateString.' '.$doctor->end_time);
        $bookedTimes = Booking::query()->where('doctor_id', $doctor->id)->whereDate('preferred_date', $dateString)->pluck('preferred_time')
            ->map(fn ($time) => substr((string) $time, 0, 5))->all();
        $slots = [];

        while ($cursor->addMinutes($slotMinutes)->lessThanOrEqualTo($close)) {
            $time = $cursor->format('H:i');
            if (! in_array($time, $bookedTimes, true) && (! $date->isToday() || $cursor->isFuture())) {
                $slots[] = $time;
            }
            $cursor = $cursor->addMinutes($slotMinutes);
        }

        return $slots;
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $bookings = Booking::query()->with('doctor')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('service', 'like', "%{$search}%")
                        ->orWhereHas('doctor', fn ($query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('pages.admin.bookings.index', [
            'title' => __('Booking Data'),
            'bookings' => $bookings,
            'search' => $search,
        ]);
    }
}
