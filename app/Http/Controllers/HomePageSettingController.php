<?php

namespace App\Http\Controllers;

use App\Models\HomePageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomePageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.homepage-settings.edit', [
            'title' => __('Homepage Settings'),
            'settings' => HomePageSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:180'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:3000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'services_heading' => ['required', 'string', 'max:255'],
            'doctors_heading' => ['required', 'string', 'max:255'],
            'promotion_heading' => ['required', 'string', 'max:255'],
            'articles_heading' => ['required', 'string', 'max:255'],
            'reviews_heading' => ['required', 'string', 'max:255'],
            'about_heading' => ['required', 'string', 'max:255'],
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:2000'],
            'remove_hero_image' => ['nullable', 'boolean'],
        ]);

        $settings = HomePageSetting::query()->first() ?? new HomePageSetting();
        unset($validated['hero_image'], $validated['remove_hero_image']);

        if ($request->boolean('remove_hero_image') && $settings->hero_image_path) {
            Storage::disk('public')->delete($settings->hero_image_path);
            $validated['hero_image_path'] = null;
        }
        if ($request->hasFile('hero_image')) {
            if ($settings->hero_image_path) {
                Storage::disk('public')->delete($settings->hero_image_path);
            }
            $validated['hero_image_path'] = $request->file('hero_image')->store('homepage', 'public');
        }

        $settings->fill($validated)->save();

        return redirect()->route('admin-homepage-settings.edit')->with('status', __('Homepage settings updated successfully.'));
    }
}
