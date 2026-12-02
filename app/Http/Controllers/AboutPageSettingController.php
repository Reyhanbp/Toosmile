<?php

namespace App\Http\Controllers;

use App\Models\AboutPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AboutPageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.about.settings', ['title' => __('About Page Settings'), 'settings' => AboutPageSetting::current(), 'backgrounds' => AboutPageSetting::backgrounds()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'], 'hero_title' => ['required', 'string', 'max:255'], 'hero_description' => ['required', 'string', 'max:2000'],
            'hero_background' => ['required', Rule::in(array_keys(AboutPageSetting::backgrounds()))], 'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'remove_hero_image' => ['nullable', 'boolean'],
            'section_background' => ['required', Rule::in(array_keys(AboutPageSetting::backgrounds()))], 'intro_eyebrow' => ['required', 'string', 'max:120'],
            'intro_title' => ['required', 'string', 'max:255'], 'intro_description' => ['required', 'string', 'max:2000'], 'cta_label' => ['required', 'string', 'max:120'], 'values_title' => ['required', 'string', 'max:255'],
            'values_content' => ['nullable', 'string', 'max:5000'],
            'company_name' => ['required', 'string', 'max:180'], 'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:40'], 'email' => ['nullable', 'email', 'max:180'],
            'business_hours' => ['nullable', 'string', 'max:255'],
        ]);
        $settings = AboutPageSetting::query()->first() ?? new AboutPageSetting();
        $oldImage = $settings->hero_image_path;
        $settings->fill(collect($validated)->except(['hero_image', 'remove_hero_image'])->all());
        if ($request->hasFile('hero_image')) $settings->hero_image_path = $request->file('hero_image')->store('about-page', 'public');
        elseif ($request->boolean('remove_hero_image')) $settings->hero_image_path = null;
        $settings->save();
        if ($oldImage && $oldImage !== $settings->hero_image_path) Storage::disk('public')->delete($oldImage);
        return redirect()->route('admin-about-settings.edit')->with('status', __('About page settings updated successfully.'));
    }
}
