<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingPageSetting extends Model
{
    protected $fillable = ['hero_eyebrow', 'hero_title', 'hero_description', 'form_title', 'form_description', 'notice', 'slot_minutes', 'booking_window_days'];

    protected function casts(): array
    {
        return ['slot_minutes' => 'integer', 'booking_window_days' => 'integer'];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hero_eyebrow' => 'Reservasi Praktis',
            'hero_title' => 'Buat janji temu',
            'hero_description' => 'Pilih layanan, dokter, dan waktu yang sesuai. Tim kami akan menghubungimu untuk mengonfirmasi booking.',
            'form_title' => 'Informasi kunjungan',
            'form_description' => 'Lengkapi detail di bawah ini untuk menghubungi tim kami.',
            'notice' => 'Jadwal yang dipilih akan dikonfirmasi oleh tim klinik melalui WhatsApp.',
            'slot_minutes' => 30,
            'booking_window_days' => 60,
        ]);
    }
}
