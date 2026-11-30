<?php

namespace App\Support;

use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipParticipant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Owns the application review lifecycle. Approvals create the official
 * participant record and are guarded by a row lock so concurrent approvals
 * can never exceed the division quota.
 */
class InternshipReviewService
{
    public function __construct(protected InternshipAvailability $availability) {}

    public function markUnderReview(InternshipApplication $application, User $reviewer, ?string $notes = null): InternshipApplication
    {
        return DB::transaction(function () use ($application, $reviewer, $notes): InternshipApplication {
            $application->refresh();

            if ($application->status === InternshipApplication::STATUS_APPROVED) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan yang sudah disetujui tidak dapat diubah menjadi ditinjau.',
                ]);
            }

            $application->update([
                'status' => InternshipApplication::STATUS_UNDER_REVIEW,
                'status_updated_at' => now(),
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'admin_notes' => $notes ?? $application->admin_notes,
            ]);

            return $application;
        });
    }

    /**
     * Approve an application and create the official participant record.
     * Locking the division row serialises concurrent approvals.
     */
    public function approve(InternshipApplication $application, User $reviewer, ?string $notes = null): InternshipApplication
    {
        return DB::transaction(function () use ($application, $reviewer, $notes): InternshipApplication {
            /** @var InternshipDivision $division */
            $division = InternshipDivision::query()
                ->whereKey($application->internship_division_id)
                ->lockForUpdate()
                ->firstOrFail();

            $application->refresh();

            if ($application->status === InternshipApplication::STATUS_APPROVED) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah disetujui sebelumnya.',
                ]);
            }

            if (! $this->availability->isAccepting($division)) {
                throw ValidationException::withMessages([
                    'status' => 'Divisi ini sedang tidak menerima peserta. Persetujuan tidak dapat dilakukan.',
                ]);
            }

            $alreadyLinked = InternshipParticipant::query()
                ->where('internship_application_id', $application->id)
                ->exists();

            if (! $alreadyLinked && $this->availability->available($division) < 1) {
                throw ValidationException::withMessages([
                    'status' => 'Kuota divisi ini sudah penuh. Tolak pengajuan atau tambah kuota terlebih dahulu.',
                ]);
            }

            $application->update([
                'status' => InternshipApplication::STATUS_APPROVED,
                'status_updated_at' => now(),
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'admin_notes' => $notes ?? $application->admin_notes,
            ]);

            InternshipParticipant::updateOrCreate(
                ['internship_application_id' => $application->id],
                [
                    'internship_division_id' => $division->id,
                    'display_name' => $this->displayName($application->full_name),
                    'full_name' => $application->full_name,
                    'institution' => $application->institution,
                    'major' => $application->major,
                    'start_date' => $application->start_date,
                    'end_date' => $application->end_date,
                    'status' => InternshipParticipant::STATUS_ACTIVE,
                ],
            );

            return $application;
        });
    }

    /**
     * Reject an application. Never creates a participant and never consumes quota.
     * Reversing a prior approval also removes the linked participant.
     */
    public function reject(InternshipApplication $application, User $reviewer, ?string $notes = null): InternshipApplication
    {
        return DB::transaction(function () use ($application, $reviewer, $notes): InternshipApplication {
            $application->refresh();

            InternshipParticipant::query()
                ->where('internship_application_id', $application->id)
                ->delete();

            $application->update([
                'status' => InternshipApplication::STATUS_REJECTED,
                'status_updated_at' => now(),
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'admin_notes' => $notes ?? $application->admin_notes,
            ]);

            return $application;
        });
    }

    public function updateNotes(InternshipApplication $application, ?string $notes): InternshipApplication
    {
        $application->update(['admin_notes' => $notes]);

        return $application;
    }

    /**
     * Public display name keeps participants privacy-conscious: first name plus
     * an initial, matching the seeded records.
     */
    public function displayName(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];
        $first = $parts[0] ?? $fullName;
        $lastInitial = count($parts) > 1 ? mb_substr(end($parts), 0, 1).'.' : '';

        return trim($first.' '.$lastInitial);
    }
}
