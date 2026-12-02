<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticlePageSetting extends Model
{
    protected $fillable = ['hero_eyebrow', 'hero_title', 'hero_description', 'hero_background', 'hero_image_path', 'section_eyebrow', 'section_title', 'section_description', 'section_background'];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Pusat Informasi', 'hero_title' => 'Artikel Kesehatan Gigi',
            'hero_description' => 'Informasi sederhana dari tim Toosmile untuk membantu kamu merawat gigi setiap hari.',
            'hero_background' => 'white', 'section_eyebrow' => 'Baca dan Pelajari',
            'section_title' => 'Panduan untuk Senyum Sehat',
            'section_description' => null, 'section_background' => 'light-blue',
        ]);
    }

    public static function backgrounds(): array
    {
        return ['white' => __('White'), 'light-blue' => __('Light blue'), 'light-yellow' => __('Light yellow'), 'navy' => __('Navy')];
    }
}
