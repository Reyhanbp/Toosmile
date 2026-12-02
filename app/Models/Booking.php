<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const SERVICES = [
        'Pemeriksaan & Konsultasi',
        'Scaling Gigi',
        'Tambal Gigi',
        'Bleaching',
        'Konsultasi Behel',
    ];

    protected $fillable = [
        'name',
        'phone',
        'service',
        'doctor_id',
        'preferred_date',
        'preferred_time',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
