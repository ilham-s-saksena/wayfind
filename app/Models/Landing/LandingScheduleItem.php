<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingScheduleItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'landing_schedule_day_id',
        'time',
        'title',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function day()
    {
        return $this->belongsTo(LandingScheduleDay::class, 'landing_schedule_day_id');
    }
}
