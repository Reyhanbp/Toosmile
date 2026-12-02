<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description', 'icon_key', 'price_label', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public static function icons(): array
    {
        return [
            'stethoscope' => ['label' => __('Consultation'), 'class' => 'fa-stethoscope'],
            'sparkles' => ['label' => __('Cleaning'), 'class' => 'fa-sparkles'],
            'tooth' => ['label' => __('Tooth treatment'), 'class' => 'fa-tooth'],
            'wand' => ['label' => __('Cosmetic treatment'), 'class' => 'fa-wand-magic-sparkles'],
            'braces' => ['label' => __('Orthodontics'), 'class' => 'fa-teeth'],
            'extraction' => ['label' => __('Extraction'), 'class' => 'fa-teeth-open'],
        ];
    }

    public function getIconClassAttribute(): string
    {
        return self::icons()[$this->icon_key]['class'] ?? 'fa-tooth';
    }
}
