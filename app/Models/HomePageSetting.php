<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $fillable = [
        'hero_eyebrow', 'hero_title', 'hero_description', 'hero_image_path',
        'services_heading', 'doctors_heading', 'promotion_heading', 'articles_heading',
        'reviews_heading', 'about_heading', 'cta_heading', 'cta_description',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Klinik Gigi Modern & Steril',
            'hero_title' => 'Senyum Percaya Diri Bersama Toosmile',
            'hero_description' => 'Nikmati perawatan gigi yang nyaman bersama tim dokter kami. Pilih layanan dan jadwalkan kunjungan dengan mudah.',
            'services_heading' => 'Perawatan Gigi Pilihan',
            'doctors_heading' => 'Dokter yang Merawat Senyummu',
            'promotion_heading' => 'Promo Klinik',
            'articles_heading' => 'Artikel Gigi Terbaru',
            'reviews_heading' => 'Cerita dari Pasien Kami',
            'about_heading' => 'Tentang Toosmile',
            'cta_heading' => 'Siap Mendapatkan Senyum Sehat?',
            'cta_description' => 'Buat janji temu online dan tim kami akan membantu mengonfirmasi jadwal kunjunganmu.',
        ]);
    }
}
