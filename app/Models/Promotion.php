<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = ['title', 'description', 'offer_label', 'icon_key', 'starts_at', 'ends_at', 'is_active'];

    protected function casts(): array
    {
        return ['starts_at' => 'date', 'ends_at' => 'date', 'is_active' => 'boolean'];
    }

    public static function icons(): array
    {
        return [
            'tooth' => ['label' => __('Dental care'), 'class' => 'fa-tooth'],
            'braces' => ['label' => __('Orthodontics'), 'class' => 'fa-teeth'],
            'family' => ['label' => __('Family'), 'class' => 'fa-people-group'],
            'sparkles' => ['label' => __('Special offer'), 'class' => 'fa-sparkles'],
        ];
    }

    public function getIconClassAttribute(): string
    {
        return self::icons()[$this->icon_key]['class'] ?? 'fa-tooth';
    }
}
