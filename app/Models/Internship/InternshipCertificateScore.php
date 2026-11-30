<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One evaluated criterion on a certificate, scored 1-100.
 */
class InternshipCertificateScore extends Model
{
    use HasUuids;

    protected $fillable = [
        'internship_certificate_id',
        'criteria',
        'score',
        'sort_order',
    ];

    protected $casts = [
        'score' => 'integer',
        'sort_order' => 'integer',
    ];

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(InternshipCertificate::class, 'internship_certificate_id');
    }
}
