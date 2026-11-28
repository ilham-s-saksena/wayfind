<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingNewsItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'title',
        'category',
        'excerpt',
        'image_path',
        'fallback_image_path',
        'image_alt',
        'published_at',
        'url',
        'is_lead',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_lead' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
