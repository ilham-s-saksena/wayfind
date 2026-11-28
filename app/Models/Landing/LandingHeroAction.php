<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingHeroAction extends Model
{
    use HasUuids;

    protected $fillable = [
        'landing_hero_slide_id',
        'label',
        'url',
        'variant',
        'icon',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function slide()
    {
        return $this->belongsTo(LandingHeroSlide::class, 'landing_hero_slide_id');
    }
}
