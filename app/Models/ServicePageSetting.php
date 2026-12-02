<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePageSetting extends Model
{
    protected $fillable = [
        'hero_eyebrow', 'hero_title', 'hero_description', 'hero_background', 'hero_image_path',
        'section_eyebrow', 'section_title', 'section_description', 'section_background',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Layanan Kami',
            'hero_title' => 'Perawatan lengkap untuk setiap senyum',
            'hero_description' => 'Pilih perawatan yang sesuai dengan kebutuhanmu. Tim kami akan membantu menjelaskan pilihan dan langkah perawatan sebelum tindakan dimulai.',
            'hero_background' => 'white',
            'section_eyebrow' => 'Pilihan perawatan',
            'section_title' => 'Temukan layanan yang tepat',
            'section_description' => 'Semua tindakan diawali pemeriksaan dan penjelasan dari dokter.',
            'section_background' => 'light-blue',
        ]);
    }

    public static function backgrounds(): array
    {
        return [
            'white' => __('White'),
            'light-blue' => __('Light blue'),
            'light-yellow' => __('Light yellow'),
            'navy' => __('Navy'),
        ];
    }
}
