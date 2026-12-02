<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthPageSetting extends Model
{
    protected $fillable = [
        'login_brand_name', 'login_eyebrow', 'login_heading', 'login_description', 'login_footer',
        'panel_badge', 'panel_heading', 'panel_description', 'logo_path',
        'logout_title', 'logout_message', 'logout_redirect',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'login_brand_name' => 'TooSmile Dental Clinic',
            'login_eyebrow' => 'TooSmile Dental Clinic',
            'login_heading' => 'Welcome back',
            'login_description' => 'Enter your email and password to sign in to your account.',
            'login_footer' => 'Secure access for TooSmile Dental Clinic staff',
            'panel_badge' => 'Care that makes you smile',
            'panel_heading' => 'Your clinic, at a glance.',
            'panel_description' => 'TooSmile Dental Clinic · Bikin Kamu Nggak Bisa Berhenti Senyum!',
            'logout_title' => 'Sign out?',
            'logout_message' => 'Are you sure you want to sign out of the admin dashboard?',
            'logout_redirect' => 'home',
        ]);
    }
}
