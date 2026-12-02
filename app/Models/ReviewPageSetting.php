<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewPageSetting extends Model
{
    protected $fillable = ['hero_eyebrow', 'hero_title', 'hero_description', 'hero_background', 'hero_image_path', 'section_eyebrow', 'section_title', 'section_background', 'cta_title', 'cta_description'];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Cerita Pasien', 'hero_title' => 'Senyum dan pengalaman mereka',
            'hero_description' => 'Kami berusaha memberikan pengalaman perawatan yang nyaman dan jelas di setiap kunjungan.',
            'hero_background' => 'white', 'section_eyebrow' => 'Cerita dari pasien kami',
            'section_title' => 'Pengalaman yang membuat kami tersenyum', 'section_background' => 'light-blue',
            'cta_title' => 'Kami siap menyambut kunjunganmu', 'cta_description' => 'Jadwalkan konsultasi dan rasakan sendiri layanan Toosmile.',
        ]);
    }

    public static function backgrounds(): array
    {
        return ['white' => __('White'), 'light-blue' => __('Light blue'), 'light-yellow' => __('Light yellow'), 'navy' => __('Navy')];
    }
}
