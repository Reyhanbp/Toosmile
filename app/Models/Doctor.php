<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    public static function weekdays(): array
    {
        return [
            'monday' => __('Monday'), 'tuesday' => __('Tuesday'), 'wednesday' => __('Wednesday'),
            'thursday' => __('Thursday'), 'friday' => __('Friday'), 'saturday' => __('Saturday'), 'sunday' => __('Sunday'),
        ];
    }

    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'phone',
        'email',
        'photo_path',
        'bio',
        'is_active',
        'operating_days',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'operating_days' => 'array',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
