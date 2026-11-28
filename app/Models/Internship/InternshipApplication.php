<?php

namespace App\Models\Internship;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipApplication extends Model
{
    use HasUuids;

    public const STATUS_PENDING = 'pending';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'application_number',
        'internship_division_id',
        'full_name',
        'email',
        'phone_number',
        'gender',
        'date_of_birth',
        'address',
        'institution',
        'education_level',
        'major',
        'semester',
        'student_id_number',
        'start_date',
        'end_date',
        'motivation',
        'skills',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(InternshipDivision::class, 'internship_division_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(InternshipApplicationDocument::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function participant(): HasMany
    {
        return $this->hasMany(InternshipParticipant::class);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_UNDER_REVIEW => 'Ditinjau',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            default => $status,
        };
    }
}
