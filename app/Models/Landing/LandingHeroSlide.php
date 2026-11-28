<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingHeroSlide extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'eyebrow',
        'title',
        'description',
        'image_path',
        'image_alt',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function actions()
    {
        return $this->hasMany(LandingHeroAction::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
