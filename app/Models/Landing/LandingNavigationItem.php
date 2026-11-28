<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingNavigationItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'label',
        'url',
        'group',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeForGroup($query, string $group)
    {
        return $query->where('group', $group)->where('is_active', true);
    }
}
