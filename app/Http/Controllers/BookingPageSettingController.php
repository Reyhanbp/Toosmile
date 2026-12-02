<?php

namespace App\Http\Controllers;

use App\Models\BookingPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingPageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.bookings.settings', ['title' => __('Booking Page Settings'), 'settings' => BookingPageSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:2000'],
            'form_title' => ['required', 'string', 'max:255'],
            'form_description' => ['required', 'string', 'max:1000'],
            'notice' => ['nullable', 'string', 'max:1000'],
            'slot_minutes' => ['required', 'integer', 'in:15,30,45,60'],
            'booking_window_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $settings = BookingPageSetting::query()->first() ?? new BookingPageSetting();
        $settings->fill($validated)->save();

        return redirect()->route('admin-booking-settings.edit')->with('status', __('Booking page settings updated successfully.'));
    }
}
