<?php

namespace App\Http\Controllers;

use App\Models\AuthPageSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthPageSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.auth-settings.edit', [
            'title' => __('Login and Logout Settings'),
            'settings' => AuthPageSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login_brand_name' => ['required', 'string', 'max:180'],
            'login_eyebrow' => ['required', 'string', 'max:180'],
            'login_heading' => ['required', 'string', 'max:255'],
            'login_description' => ['required', 'string', 'max:2000'],
            'login_footer' => ['required', 'string', 'max:255'],
            'panel_badge' => ['required', 'string', 'max:180'],
            'panel_heading' => ['required', 'string', 'max:255'],
            'panel_description' => ['required', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_logo' => ['nullable', 'boolean'],
            'logout_title' => ['required', 'string', 'max:180'],
            'logout_message' => ['required', 'string', 'max:1000'],
            'logout_redirect' => ['required', 'in:home,login'],
        ]);

        $settings = AuthPageSetting::query()->first() ?? new AuthPageSetting();
        unset($validated['logo'], $validated['remove_logo']);

        if ($request->boolean('remove_logo') && $settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
            $validated['logo_path'] = null;
        }
        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('auth', 'public');
        }

        $settings->fill($validated)->save();

        return redirect()->route('admin-auth-settings.edit')->with('status', __('Login and logout settings updated successfully.'));
    }
}
