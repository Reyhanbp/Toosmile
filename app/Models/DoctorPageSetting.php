<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorPageSetting extends Model
{
    protected $table = 'doctor_page_settings';

    protected $fillable = [
        'hero_eyebrow',
        'hero_title',
        'hero_description',
        'hero_image_path',
        'section_eyebrow',
        'section_title',
        'hero_background',
        'content_background',
    ];

    public static function defaults(): array
    {
        return [
            'hero_eyebrow' => 'Tim Medis',
            'hero_title' => 'Kenali dokter kami',
            'hero_description' => 'Dokter kami siap mendampingi perjalanan perawatan gigimu dengan pendekatan yang ramah dan profesional.',
            'hero_image_path' => null,
            'section_eyebrow' => 'Dokter profesional',
            'section_title' => 'Tim yang merawat senyummu',
            'hero_background' => 'white',
            'content_background' => 'light-blue',
        ];
    }

    public static function backgrounds(): array
    {
        return [
            'white' => __('White'),
            'light-blue' => __('Light blue'),
            'light-yellow' => __('Light yellow'),
            'navy' => __('Navy blue'),
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static(static::defaults());
    }
}
