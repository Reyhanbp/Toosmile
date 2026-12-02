<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionPageSetting extends Model
{
    protected $fillable = ['hero_eyebrow', 'hero_title', 'hero_description', 'hero_background', 'hero_image_path', 'section_eyebrow', 'section_title', 'section_description', 'section_background', 'terms_note'];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Penawaran Spesial',
            'hero_title' => 'Promosi Toosmile',
            'hero_description' => 'Temukan penawaran perawatan yang tersedia. Konfirmasi syarat dan jadwal promosi kepada tim kami saat membuat janji.',
            'hero_background' => 'white',
            'section_eyebrow' => 'Manfaatkan penawaran kami',
            'section_title' => 'Perawatan pilihan dengan lebih nyaman',
            'section_description' => null,
            'section_background' => 'light-blue',
            'terms_note' => '* Ketersediaan dan ketentuan penawaran dapat dikonfirmasi kepada tim klinik.',
        ]);
    }

    public static function backgrounds(): array
    {
        return ['white' => __('White'), 'light-blue' => __('Light blue'), 'light-yellow' => __('Light yellow'), 'navy' => __('Navy')];
    }
}
