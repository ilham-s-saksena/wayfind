<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingLabel extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'label',
        'group',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
