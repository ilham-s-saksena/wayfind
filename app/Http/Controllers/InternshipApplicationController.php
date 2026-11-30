<?php

namespace App\Http\Controllers;

use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipDivision;
use App\Services\Email\InternshipEmailNotifier;
use App\Support\InternshipApplicationService;
use App\Support\InternshipAvailability;
use App\Support\InternshipContent;
use App\Support\TrackingToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class InternshipApplicationController extends Controller
{
    public const DOCUMENT_RULES = 'mimetypes:application/pdf,image/jpeg,image/png';

    public function create(string $slug, InternshipContent $content, InternshipAvailability $availability): Response|RedirectResponse
    {
        $division = InternshipDivision::query()->where('slug', $slug)->with('documentRequirements')->first();

        if (! $division) {
            abort(404);
        }

        if (! $availability->isAccepting($division)) {
            return redirect()
                ->route('internship.show', $slug)
                ->with('error', 'Divisi ini sedang tidak menerima pendaftaran magang.');
        }

        $context = $content->applicationContext($slug);

        return Inertia::render('Internship/Apply', [
            'content' => $content->portal(),
            'division' => $context['division'],
            'documents' => $context['documents'],
        ]);
    }

    public function store(
        string $slug,
        Request $request,
        InternshipAvailability $availability,
        InternshipApplicationService $service,
        TrackingToken $tokens,
        InternshipEmailNotifier $notifier,
    ): RedirectResponse {
        $division = InternshipDivision::query()->where('slug', $slug)->with('documentRequirements')->firstOrFail();

        if (! $availability->isAccepting($division)) {
            return back()->withErrors(['division' => 'Divisi ini sedang tidak menerima pendaftaran magang.']);
        }

        // Quota is intentionally not enforced here: a full division can still
        // receive applications so applicants may plan for a future start date or
        // an upcoming quota increase. Capacity is checked at approval time.

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{8,30}$/'],
            'gender' => ['nullable', Rule::in(['laki-laki', 'perempuan'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:500'],
            'institution' => ['required', 'string', 'max:200'],
            'education_level' => ['required', Rule::in(['SMA/SMK', 'D3', 'D4/S1', 'S2'])],
            'major' => ['required', 'string', 'max:150'],
            'semester' => ['nullable', 'string', 'max:20'],
            'student_id_number' => ['nullable', 'string', 'max:40'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'motivation' => ['required', 'string', 'min:40', 'max:3000'],
            'skills' => ['nullable', 'string', 'max:1500'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', self::DOCUMENT_RULES, 'max:5120'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Anda harus menyetujui pernyataan kebenaran data.',
            'motivation.min' => 'Uraikan motivasi Anda minimal 40 karakter.',
            'email.email' => 'Format email tidak valid.',
            'phone_number.regex' => 'Nomor telepon tidak valid.',
        ]);

        // Enforce the division's configured document requirements.
        $requiredKeys = $division->documentRequirements->where('is_required', true)->pluck('key');
        $provided = array_keys(array_filter($request->file('documents') ?? []));
        $missing = $requiredKeys->reject(fn (string $key) => in_array($key, $provided, true));

        if ($missing->isNotEmpty()) {
            $labels = $division->documentRequirements
                ->whereIn('key', $missing->all())
                ->pluck('label')
                ->all();

            return back()->withErrors([
                'documents' => 'Dokumen wajib belum lengkap: '.implode(', ', $labels).'.',
            ]);
        }

        // Reject an identical active submission from the same applicant.
        $duplicate = $division->applications()
            ->where('email', $validated['email'])
            ->whereIn('status', ['pending', 'under_review', 'approved'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'email' => 'Anda sudah memiliki pengajuan aktif pada divisi ini. Hubungi koordinator magang bila perlu perubahan.',
            ]);
        }

        $result = $service->create(
            $division,
            [
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'],
                'institution' => $validated['institution'],
                'education_level' => $validated['education_level'],
                'major' => $validated['major'],
                'semester' => $validated['semester'] ?? null,
                'student_id_number' => $validated['student_id_number'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'motivation' => $validated['motivation'],
                'skills' => $validated['skills'] ?? null,
            ],
            $request->file('documents') ?? [],
        );

        $application = $result['application'];
        $trackingToken = $result['trackingToken'];

        if ($request->hasFile('photo')) {
            $service->storeDocument($application, 'foto', $request->file('photo'));
        }

        // Email is queued after the transaction commits, so a transport outage can
        // never fail an application that was already recorded successfully.
        $trackingUrl = $tokens->url($trackingToken);
        $notifier->submitted($application, $trackingUrl);

        return redirect()
            ->route('internship.apply.success')
            ->with('application_confirmation', [
                'number' => $application->application_number,
                'name' => $application->full_name,
                'division' => $division->name,
                'submittedAt' => $application->created_at?->locale('id')->translatedFormat('j F Y, H.i').' WIB',
                'status' => InternshipApplication::STATUS_PENDING,
                'email' => $application->email,
                'trackingUrl' => $trackingUrl,
            ])
            ->with('success', 'Pengajuan magang berhasil dikirim.');
    }

    /**
     * Confirmation is rendered from the submitting session only, so application
     * details are never exposed to a public, guessable lookup.
     */
    public function success(Request $request): Response|RedirectResponse
    {
        $confirmation = $request->session()->get('application_confirmation');

        if (! $confirmation) {
            return redirect()->route('internship.index');
        }

        return Inertia::render('Internship/ApplySuccess', [
            'application' => $confirmation,
        ]);
    }
}
