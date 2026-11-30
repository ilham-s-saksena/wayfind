<?php

namespace App\Support;

use App\Models\Internship\InternshipCertificate;
use App\Models\Internship\InternshipParticipant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Issues and updates internship certificates.
 *
 * A certificate snapshots the placement details at issue time and stores the
 * evaluation criteria as normalized rows. Re-issuing updates the existing
 * certificate rather than creating a duplicate, so the certificate number and
 * the applicant's saved email link stay stable.
 */
class InternshipCertificateService
{
    /**
     * Default evaluation criteria offered by the admin form.
     *
     * @return array<int, string>
     */
    public static function defaultCriteria(): array
    {
        return [
            'Kedisiplinan dan kehadiran',
            'Tanggung jawab dan etika kerja',
            'Kemampuan teknis dan keterampilan',
            'Kemampuan komunikasi dan kerja sama',
            'Inisiatif dan kemandirian',
        ];
    }

    /**
     * Create or update the certificate for a participant.
     *
     * @param  array<int, array{criteria: string, score: int}>  $scores
     */
    public function issue(InternshipParticipant $participant, array $data, array $scores, User $issuer): InternshipCertificate
    {
        // Certificates certify a finished placement, so the participant must be
        // marked completed before issuing.
        if ($participant->status !== InternshipParticipant::STATUS_COMPLETED) {
            $reason = $participant->status === InternshipParticipant::STATUS_WITHDRAWN
                ? 'Peserta yang mengundurkan diri tidak dapat menerima sertifikat magang.'
                : 'Sertifikat hanya dapat diterbitkan setelah status peserta ditandai "Selesai". Ubah status peserta terlebih dahulu.';

            throw ValidationException::withMessages(['certificate' => $reason]);
        }

        if ($scores === []) {
            throw ValidationException::withMessages([
                'scores' => 'Isi setidaknya satu kriteria penilaian.',
            ]);
        }

        return DB::transaction(function () use ($participant, $data, $scores, $issuer): InternshipCertificate {
            $certificate = $participant->certificate()->firstOrNew();

            $finalScore = collect($scores)->avg('score');

            $certificate->fill([
                'certificate_number' => $certificate->certificate_number ?? $this->nextNumber(),
                'internship_participant_id' => $participant->id,
                'issued_date' => $data['issued_date'] ?? now()->toDateString(),
                'recipient_name' => $participant->full_name ?? $participant->display_name,
                'institution' => $participant->institution,
                'division_name' => $participant->division?->name ?? '—',
                'start_date' => $participant->start_date,
                'end_date' => $participant->end_date,
                'final_score' => round($finalScore, 2),
                'predicate' => InternshipCertificate::predicateFor($finalScore),
                'achievements' => $data['achievements'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'evaluator_name' => $data['evaluator_name'],
                'issued_by' => $issuer->id,
            ])->save();

            // Replace criteria so edits stay in sync instead of accumulating.
            $certificate->scores()->delete();

            foreach (array_values($scores) as $index => $score) {
                $certificate->scores()->create([
                    'criteria' => $score['criteria'],
                    'score' => (int) $score['score'],
                    'sort_order' => $index,
                ]);
            }

            return $certificate->load('scores');
        });
    }

    /**
     * Sequential reference such as SERT-MAG-2026-0004.
     */
    public function nextNumber(): string
    {
        $year = now()->year;
        $prefix = "SERT-MAG-{$year}-";

        $last = InternshipCertificate::query()
            ->where('certificate_number', 'like', $prefix.'%')
            ->orderByDesc('certificate_number')
            ->lockForUpdate()
            ->value('certificate_number');

        $sequence = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Record a successful certificate email delivery.
     */
    public function markSent(InternshipCertificate $certificate): void
    {
        $certificate->increment('send_count');
        $certificate->forceFill(['last_sent_at' => now()])->save();
    }
}
