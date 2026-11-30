<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InternshipParticipant extends Model
{
    use HasUuids;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_WITHDRAWN = 'withdrawn';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_COMPLETED,
        self::STATUS_WITHDRAWN,
    ];

    protected $fillable = [
        'internship_division_id',
        'internship_application_id',
        'display_name',
        'full_name',
        'institution',
        'major',
        'start_date',
        'end_date',
        'photo_path',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(InternshipDivision::class, 'internship_division_id');
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class, 'internship_application_id');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(InternshipCertificate::class);
    }

    /**
     * Participants committing a division slot. A slot is reserved from the
     * moment an application is approved, so this includes participants whose
     * placement has not started yet but whose end date has not passed.
     */
    public function scopeOccupying($query, ?string $date = null)
    {
        $date ??= now()->toDateString();

        return $query->where('status', self::STATUS_ACTIVE)
            ->whereDate('end_date', '>=', $date);
    }

    /** Participants physically on placement today (used for public listings). */
    public function scopePresent($query, ?string $date = null)
    {
        $date ??= now()->toDateString();

        return $query->where('status', self::STATUS_ACTIVE)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_ACTIVE => 'Aktif',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_WITHDRAWN => 'Mengundurkan diri',
            default => $status,
        };
    }
}
