<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipDivisionRequirement extends Model
{
    use HasUuids;

    protected $fillable = ['internship_division_id', 'description', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(InternshipDivision::class, 'internship_division_id');
    }
}
