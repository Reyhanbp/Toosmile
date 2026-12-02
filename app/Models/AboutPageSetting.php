<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageSetting extends Model
{
    protected $fillable = ['hero_eyebrow', 'hero_title', 'hero_description', 'hero_background', 'hero_image_path', 'section_background', 'intro_eyebrow', 'intro_title', 'intro_description', 'cta_label', 'values_title', 'values_content', 'company_name', 'address', 'phone', 'email', 'business_hours'];

    public static function current(): self
    {
        $settings = static::query()->first();
        if ($settings) {
            return $settings;
        }

        $defaults = new static([
            'hero_eyebrow' => 'Tentang Toosmile', 'hero_title' => 'Perawatan gigi yang terasa lebih nyaman',
            'hero_description' => 'Toosmile Dental hadir untuk membantu keluarga menjaga kesehatan gigi melalui layanan yang ramah, penjelasan yang mudah dipahami, dan perawatan yang direncanakan sesuai kebutuhan pasien.',
            'hero_background' => 'white', 'section_background' => 'light-blue',
            'intro_eyebrow' => 'Tentang Klinik Kami', 'intro_title' => 'Mendampingi setiap langkah menuju senyum sehat',
            'intro_description' => 'Kami percaya kunjungan ke dokter gigi bisa menjadi pengalaman yang tenang. Karena itu, tim kami siap mendengarkan kekhawatiranmu dan menjelaskan setiap langkah perawatan.',
            'cta_label' => 'Hubungi kami', 'values_title' => 'Komitmen Kami',
            'values_content' => "Penjelasan perawatan yang terbuka dan mudah dipahami.\nLingkungan klinik yang bersih, steril, dan nyaman.\nRencana perawatan personal berdasarkan hasil pemeriksaan dokter.",
            'company_name' => 'TooSmile Dental Clinic', 'address' => null,
            'phone' => '081224671419', 'email' => null, 'business_hours' => null,
        ]);

        return $defaults;
    }

    public static function backgrounds(): array
    {
        return ['white' => __('White'), 'light-blue' => __('Light blue'), 'light-yellow' => __('Light yellow'), 'navy' => __('Navy')];
    }
}
