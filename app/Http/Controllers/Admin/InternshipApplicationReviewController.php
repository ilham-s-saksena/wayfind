<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipApplication;
use App\Services\Email\InternshipEmailNotifier;
use App\Support\InternshipApplicationService;
use App\Support\InternshipReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InternshipApplicationReviewController extends Controller
{
    public function __construct(
        private InternshipReviewService $review,
        private InternshipEmailNotifier $notifier,
    ) {}

    public function updateStatus(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                InternshipApplication::STATUS_UNDER_REVIEW,
                InternshipApplication::STATUS_APPROVED,
                InternshipApplication::STATUS_REJECTED,
            ])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $reviewer = $request->user();
        $notes = $validated['admin_notes'] ?? null;
        $previousStatus = $application->status;

        $application = match ($validated['status']) {
            InternshipApplication::STATUS_UNDER_REVIEW => $this->review->markUnderReview($application, $reviewer, $notes),
            InternshipApplication::STATUS_APPROVED => $this->review->approve($application, $reviewer, $notes),
            InternshipApplication::STATUS_REJECTED => $this->review->reject($application, $reviewer, $notes),
        };

        // Emails are queued outside the transaction and only on an actual change,
        // so repeated clicks cannot produce duplicate notifications.
        if ($previousStatus !== $application->status) {
            match ($application->status) {
                InternshipApplication::STATUS_APPROVED => $this->notifier->approved($application),
                InternshipApplication::STATUS_REJECTED => $this->notifier->rejected($application),
                default => null,
            };
        }

        $message = match ($application->status) {
            InternshipApplication::STATUS_UNDER_REVIEW => 'Pengajuan dipindahkan ke tahap peninjauan.',
            InternshipApplication::STATUS_APPROVED => 'Pengajuan disetujui, peserta magang dibuat, dan email pemberitahuan diantrekan.',
            InternshipApplication::STATUS_REJECTED => 'Pengajuan ditolak dan email pemberitahuan diantrekan.',
        };

        return back()->with('success', $message);
    }

    public function updateNotes(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->review->updateNotes($application, $validated['admin_notes'] ?? null);

        return back()->with('success', 'Catatan internal disimpan.');
    }

    public function destroy(InternshipApplication $application, InternshipApplicationService $documents): RedirectResponse
    {
        $documents->deleteAllDocuments($application);
        $application->delete();

        return redirect()->route('admin.internship.applications')->with('success', 'Pengajuan dihapus.');
    }
}
