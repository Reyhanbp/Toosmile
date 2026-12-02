<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'summary', 'content', 'cover_image_path', 'category', 'read_minutes', 'is_published', 'published_at'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function scopeVisibleOnWebsite(Builder $query): Builder
    {
        $clinicNow = now(config('clinic.timezone', 'Asia/Jakarta'))->format('Y-m-d H:i:s');

        return $query->where('is_published', true)
            ->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', $clinicNow));
    }

    public function getIsVisibleOnWebsiteAttribute(): bool
    {
        $publishedAt = $this->published_at?->format('Y-m-d H:i:s');

        return $this->is_published && (! $publishedAt || $publishedAt <= now(config('clinic.timezone', 'Asia/Jakarta'))->format('Y-m-d H:i:s'));
    }

    public function getPublicationStatusAttribute(): string
    {
        if (! $this->is_published) {
            return __('Draft');
        }

        $publishedAt = $this->published_at?->format('Y-m-d H:i:s');

        return $publishedAt && $publishedAt > now(config('clinic.timezone', 'Asia/Jakarta'))->format('Y-m-d H:i:s')
            ? __('Scheduled')
            : __('Published');
    }
}
