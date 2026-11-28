<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'eyebrow',
        'title',
        'description',
        'more_label',
        'more_href',
        'empty_title',
        'empty_message',
        'meta',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
    ];
}
