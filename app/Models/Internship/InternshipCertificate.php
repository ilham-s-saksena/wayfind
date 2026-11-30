<?php

namespace App\Models\Internship;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An issued internship certificate for a completed placement.
 *
 * The recipient, institution, division and period are snapshotted at issue time
 * so later edits to the participant record cannot alter an already-issued
 * certificate. Scores are stored as normalized rows for reporting.
 */
class InternshipCertificate extends Model
{
    use HasUuids;

    /**
     * Predicates ordered from highest to lowest. Minimum score is inclusive.
     */
    public const PREDICATES = [
        'Sangat Baik' => 90,
        'Baik' => 80,
        'Cukup' => 70,
        'Kurang' => 0,
    ];

    protected $fillable = [
        'internship_participant_id',
        'certificate_number',
        'issued_date',
        'recipient_name',
        'institution',
        'division_name',
        'start_date',
        'end_date',
        'final_score',
        'predicate',
        'achievements',
        'remarks',
        'evaluator_name',
        'issued_by',
        'last_sent_at',
        'send_count',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'final_score' => 'decimal:2',
        'last_sent_at' => 'datetime',
        'send_count' => 'integer',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(InternshipParticipant::class, 'internship_participant_id');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(InternshipCertificateScore::class)->orderBy('sort_order');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Determine the predicate for a numeric average.
     */
    public static function predicateFor(float $score): string
    {
        foreach (self::PREDICATES as $predicate => $minimum) {
            if ($score >= $minimum) {
                return $predicate;
            }
        }

        return 'Kurang';
    }

    /**
     * Format the placement period for display.
     */
    public function periodLabel(): string
    {
        return $this->start_date?->locale('id')->translatedFormat('j F Y')
            .' – '.$this->end_date?->locale('id')->translatedFormat('j F Y');
    }
}
