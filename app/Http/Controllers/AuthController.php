<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuthPageSetting;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.signin', ['title' => 'Login', 'settings' => AuthPageSetting::current()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $destination = AuthPageSetting::current()->logout_redirect;

        return redirect()->route($destination === 'login' ? 'login' : 'front.index');
    }
}
