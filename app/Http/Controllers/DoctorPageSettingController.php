<?php

namespace App\Http\Controllers;

use App\Models\DoctorPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorPageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.doctors.settings', [
            'title' => __('Doctor Page Settings'),
            'settings' => DoctorPageSetting::current(),
            'backgrounds' => DoctorPageSetting::backgrounds(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $backgrounds = array_keys(DoctorPageSetting::backgrounds());
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'section_eyebrow' => ['required', 'string', 'max:120'],
            'section_title' => ['required', 'string', 'max:180'],
            'hero_background' => ['required', Rule::in($backgrounds)],
            'content_background' => ['required', Rule::in($backgrounds)],
        ]);

        $settings = DoctorPageSetting::query()->first() ?? new DoctorPageSetting();
        $oldImagePath = $settings->hero_image_path;
        $settings->fill(collect($validated)->except(['hero_image', 'remove_hero_image'])->all());

        if ($request->hasFile('hero_image')) {
            $settings->hero_image_path = $request->file('hero_image')->store('doctor-page', 'public');
        } elseif ($request->boolean('remove_hero_image')) {
            $settings->hero_image_path = null;
        }

        $settings->save();

        if ($oldImagePath && $oldImagePath !== $settings->hero_image_path) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin-doctor-settings.edit')->with('status', __('Doctor page settings saved successfully.'));
    }
}
