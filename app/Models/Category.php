<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function articles()
    {
        return $this->belongsToMany(Article::class)->withTimestamps();
    }

    protected static function booted(): void
    {
        static::saving(function (self $category) {
            if (! $category->slug || $category->isDirty('name')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
