<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['reviewer_name', 'reviewer_label', 'content', 'rating', 'is_active'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_active' => 'boolean'];
    }
}
