<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipDocumentRequirement extends Model
{
    use HasUuids;

    protected $fillable = [
        'internship_division_id',
        'key',
        'label',
        'description',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(InternshipDivision::class, 'internship_division_id');
    }
}
