<?php

namespace App\Support;

use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipApplicationDocument;
use App\Models\Internship\InternshipDivision;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Handles guest internship application storage, including private document
 * uploads. Files are written to the private disk and are never web-accessible.
 */
class InternshipApplicationService
{
    public const DISK = 'local';

    public const DIRECTORY = 'internship-applications';

    /**
     * Create the application plus its documents in one transaction.
     *
     * Returns the application together with the raw tracking token, which is the
     * only moment the usable token exists. Controllers must email it, never store it.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, UploadedFile|null>  $documents
     * @return array{application: InternshipApplication, trackingToken: string}
     */
    public function create(InternshipDivision $division, array $data, array $documents): array
    {
        return DB::transaction(function () use ($division, $data, $documents): array {
            $application = InternshipApplication::create([
                ...$data,
                'internship_division_id' => $division->id,
                'application_number' => $this->nextApplicationNumber(),
                'status' => InternshipApplication::STATUS_PENDING,
                'status_updated_at' => now(),
            ]);

            foreach ($documents as $type => $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $this->storeDocument($application, $type, $file);
            }

            $trackingToken = app(TrackingToken::class)->issue($application);

            return [
                'application' => $application,
                'trackingToken' => $trackingToken,
            ];
        });
    }

    /**
     * Persist one uploaded document. Filenames are randomised to avoid leaking
     * applicant-supplied names or allowing traversal.
     */
    public function storeDocument(InternshipApplication $application, string $type, UploadedFile $file): InternshipApplicationDocument
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $path = $file->storeAs(
            self::DIRECTORY.'/'.$application->id,
            Str::uuid()->toString().'.'.$extension,
            self::DISK,
        );

        return $application->documents()->create([
            'document_type' => $type,
            'original_filename' => Str::limit($file->getClientOriginalName(), 250),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize(),
        ]);
    }

    public function deleteDocument(InternshipApplicationDocument $document): void
    {
        if ($document->file_path && Storage::disk(self::DISK)->exists($document->file_path)) {
            Storage::disk(self::DISK)->delete($document->file_path);
        }

        $document->delete();
    }

    public function deleteAllDocuments(InternshipApplication $application): void
    {
        foreach ($application->documents as $document) {
            if ($document->file_path && Storage::disk(self::DISK)->exists($document->file_path)) {
                Storage::disk(self::DISK)->delete($document->file_path);
            }
        }
    }

    /**
     * Sequential, human-readable reference such as MAG-2026-0007.
     * Wrapped in a transaction by the caller; the unique index is the final guard.
     * Ordering uses application_number because primary keys are UUIDs.
     */
    public function nextApplicationNumber(): string
    {
        $year = now()->year;
        $prefix = "MAG-{$year}-";

        // Ordering by the zero-padded number (not the UUID) yields the highest sequence.
        $last = InternshipApplication::query()
            ->where('application_number', 'like', $prefix.'%')
            ->orderByDesc('application_number')
            ->lockForUpdate()
            ->value('application_number');

        $sequence = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
