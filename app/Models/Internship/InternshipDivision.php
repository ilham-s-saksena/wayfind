<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipDivision extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'slug',
        'name',
        'category',
        'icon',
        'summary',
        'description',
        'duration',
        'quota',
        'is_accepting',
        'closed_note',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'quota' => 'integer',
        'is_accepting' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function activities(): HasMany
    {
        return $this->hasMany(InternshipDivisionActivity::class)->orderBy('sort_order');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(InternshipDivisionRequirement::class)->orderBy('sort_order');
    }

    public function documentRequirements(): HasMany
    {
        return $this->hasMany(InternshipDocumentRequirement::class)->orderBy('sort_order');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(InternshipParticipant::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
