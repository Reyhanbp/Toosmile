<?php

namespace App\Http\Controllers;

use App\Models\ReviewPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewPageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.reviews.settings', ['title' => __('Review Page Settings'), 'settings' => ReviewPageSetting::current(), 'backgrounds' => ReviewPageSetting::backgrounds()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'], 'hero_title' => ['required', 'string', 'max:255'], 'hero_description' => ['required', 'string', 'max:2000'],
            'hero_background' => ['required', Rule::in(array_keys(ReviewPageSetting::backgrounds()))], 'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'remove_hero_image' => ['nullable', 'boolean'],
            'section_eyebrow' => ['required', 'string', 'max:120'], 'section_title' => ['required', 'string', 'max:255'], 'section_background' => ['required', Rule::in(array_keys(ReviewPageSetting::backgrounds()))],
            'cta_title' => ['required', 'string', 'max:255'], 'cta_description' => ['required', 'string', 'max:1000'],
        ]);
        $settings = ReviewPageSetting::query()->first() ?? new ReviewPageSetting();
        $oldImage = $settings->hero_image_path;
        $settings->fill(collect($validated)->except(['hero_image', 'remove_hero_image'])->all());
        if ($request->hasFile('hero_image')) $settings->hero_image_path = $request->file('hero_image')->store('review-page', 'public');
        elseif ($request->boolean('remove_hero_image')) $settings->hero_image_path = null;
        $settings->save();
        if ($oldImage && $oldImage !== $settings->hero_image_path) Storage::disk('public')->delete($oldImage);
        return redirect()->route('admin-review-settings.edit')->with('status', __('Review page settings updated successfully.'));
    }
}
