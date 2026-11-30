<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipParticipant;
use App\Models\Landing\LandingSection;
use App\Support\InternshipAvailability;
use App\Support\InternshipCertificateService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Renders internship administration screens. Write actions live in the
 * Application, Division and Participant controllers.
 */
class InternshipCmsController extends Controller
{
    public function dashboard(InternshipAvailability $availability): Response
    {
        $divisions = InternshipDivision::query()->ordered()->withCount([
            'participants as active_participants_count' => fn ($query) => $query->occupying(),
        ])->get();

        return Inertia::render('Admin/Internship/Index', [
            'counts' => [
                'divisions' => $divisions->count(),
                'pending' => InternshipApplication::whereIn('status', ['pending', 'under_review'])->count(),
                'participants' => InternshipParticipant::count(),
                'quota' => $divisions->sum('quota'),
            ],
            'recent' => InternshipApplication::query()
                ->with('division:id,name')
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (InternshipApplication $application): array => [
                    'id' => $application->id,
                    'number' => $application->application_number,
                    'name' => $application->full_name,
                    'division' => $application->division?->name,
                    'status' => $application->status,
                    'statusLabel' => InternshipApplication::statusLabel($application->status),
                    'createdAt' => $application->created_at?->locale('id')->translatedFormat('j M Y'),
                ])->all(),
        ]);
    }

    public function applications(Request $request, InternshipAvailability $availability): Response
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', ''),
            'division' => (string) $request->query('division', ''),
            'from' => (string) $request->query('from', ''),
            'to' => (string) $request->query('to', ''),
        ];

        $query = InternshipApplication::query()->with('division:id,name');

        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($builder) use ($search): void {
                $builder->where('full_name', 'ILIKE', "%{$search}%")
                    ->orWhere('application_number', 'ILIKE', "%{$search}%")
                    ->orWhere('institution', 'ILIKE', "%{$search}%")
                    ->orWhere('email', 'ILIKE', "%{$search}%");
            });
        }

        if (in_array($filters['status'], InternshipApplication::STATUSES, true)) {
            $query->where('status', $filters['status']);
        }

        if ($filters['division'] !== '') {
            $query->where('internship_division_id', $filters['division']);
        }

        if ($filters['from'] !== '') {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if ($filters['to'] !== '') {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $applications = $query->latest()->paginate(20)->withQueryString();

        return Inertia::render('Admin/Internship/Applications', [
            'applications' => $applications->through(fn (InternshipApplication $application): array => [
                'id' => $application->id,
                'number' => $application->application_number,
                'name' => $application->full_name,
                'email' => $application->email,
                'institution' => $application->institution,
                'major' => $application->major,
                'division' => $application->division?->name,
                'divisionId' => $application->internship_division_id,
                'status' => $application->status,
                'statusLabel' => InternshipApplication::statusLabel($application->status),
                'createdAt' => $application->created_at?->locale('id')->translatedFormat('j M Y'),
            ]),
            'filters' => $filters,
            'statuses' => collect(InternshipApplication::STATUSES)->map(fn (string $status): array => [
                'value' => $status,
                'label' => InternshipApplication::statusLabel($status),
            ])->all(),
            'divisions' => InternshipDivision::query()->ordered()->get(['id', 'name'])->toArray(),
        ]);
    }

    public function application(InternshipApplication $application): Response
    {
        // is_active and is_accepting are required by InternshipAvailability::available(),
        // otherwise they resolve to null and capacity is reported as 0.
        $application->load(['division:id,name,slug,quota,is_active,is_accepting', 'documents', 'reviewer:id,name', 'participant']);

        $division = $application->division;

        return Inertia::render('Admin/Internship/Application', [
            'application' => [
                'id' => $application->id,
                'number' => $application->application_number,
                'status' => $application->status,
                'statusLabel' => InternshipApplication::statusLabel($application->status),
                'fullName' => $application->full_name,
                'email' => $application->email,
                'phoneNumber' => $application->phone_number,
                'gender' => $application->gender,
                'dateOfBirth' => $application->date_of_birth?->locale('id')->translatedFormat('j F Y'),
                'address' => $application->address,
                'institution' => $application->institution,
                'educationLevel' => $application->education_level,
                'major' => $application->major,
                'semester' => $application->semester,
                'studentIdNumber' => $application->student_id_number,
                'startDate' => $application->start_date?->locale('id')->translatedFormat('j F Y'),
                'endDate' => $application->end_date?->locale('id')->translatedFormat('j F Y'),
                'motivation' => $application->motivation,
                'skills' => $application->skills,
                'adminNotes' => $application->admin_notes,
                'submittedAt' => $application->created_at?->locale('id')->translatedFormat('j F Y, H.i').' WIB',
                'reviewedAt' => $application->reviewed_at?->locale('id')->translatedFormat('j F Y, H.i').' WIB',
                'reviewerName' => $application->reviewer?->name,
                'division' => $division ? [
                    'id' => $division->id,
                    'name' => $division->name,
                ] : null,
                'participantId' => $application->participant->first()?->id,
            ],
            'documents' => $application->documents->map(fn ($document): array => [
                'id' => $document->id,
                'type' => $document->document_type,
                'name' => $document->original_filename,
                'size' => $document->humanSize(),
                'mime' => $document->mime_type,
                'isPdf' => str_contains($document->mime_type, 'pdf'),
            ])->all(),
            'capacity' => $division ? [
                'quota' => $division->quota,
                'occupied' => InternshipParticipant::query()->where('internship_division_id', $division->id)->occupying()->count(),
                'available' => app(InternshipAvailability::class)->available($division),
            ] : null,
        ]);
    }

    public function divisions(InternshipAvailability $availability): Response
    {
        $divisions = InternshipDivision::query()
            ->ordered()
            ->with(['activities', 'requirements', 'documentRequirements'])
            ->withCount([
                'participants as active_participants_count' => fn ($query) => $query->occupying(),
                'applications as pending_applications_count' => fn ($query) => $query->whereIn('status', ['pending', 'under_review']),
            ])
            ->get();

        return Inertia::render('Admin/Internship/Divisions', [
            'divisions' => $divisions->map(fn (InternshipDivision $division): array => [
                'id' => $division->id,
                'slug' => $division->slug,
                'name' => $division->name,
                'category' => $division->category,
                'icon' => $division->icon,
                'summary' => $division->summary,
                'description' => $division->description,
                'duration' => $division->duration,
                'quota' => $division->quota,
                'occupied' => $division->active_participants_count,
                'available' => $availability->available($division),
                'isAccepting' => $division->is_accepting,
                'isActive' => $division->is_active,
                'closedNote' => $division->closed_note,
                'pendingApplications' => $division->pending_applications_count,
                'sortOrder' => $division->sort_order,
                'activities' => $division->activities->pluck('description')->all(),
                'requirements' => $division->requirements->pluck('description')->all(),
                'documents' => $division->documentRequirements->map(fn ($document): array => [
                    'key' => $document->key,
                    'label' => $document->label,
                    'description' => $document->description,
                    'required' => $document->is_required,
                ])->all(),
            ])->all(),
        ]);
    }

    public function participants(Request $request): Response
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'division' => (string) $request->query('division', ''),
            'status' => (string) $request->query('status', ''),
        ];

        $query = InternshipParticipant::query()->with(['division:id,name', 'certificate.scores']);

        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($builder) use ($search): void {
                $builder->where('display_name', 'ILIKE', "%{$search}%")
                    ->orWhere('full_name', 'ILIKE', "%{$search}%")
                    ->orWhere('institution', 'ILIKE', "%{$search}%");
            });
        }

        if ($filters['division'] !== '') {
            $query->where('internship_division_id', $filters['division']);
        }

        if (in_array($filters['status'], InternshipParticipant::STATUSES, true)) {
            $query->where('status', $filters['status']);
        }

        $participants = $query->orderBy('start_date')->paginate(20)->withQueryString();

        return Inertia::render('Admin/Internship/Participants', [
            'participants' => $participants->through(fn (InternshipParticipant $participant): array => [
                'id' => $participant->id,
                'displayName' => $participant->display_name,
                'fullName' => $participant->full_name,
                'institution' => $participant->institution,
                'major' => $participant->major,
                'division' => $participant->division?->name,
                'divisionId' => $participant->internship_division_id,
                'startDate' => $participant->start_date?->locale('id')->translatedFormat('j M Y'),
                'endDate' => $participant->end_date?->locale('id')->translatedFormat('j M Y'),
                'startDateRaw' => $participant->start_date?->toDateString(),
                'endDateRaw' => $participant->end_date?->toDateString(),
                'status' => $participant->status,
                'statusLabel' => InternshipParticipant::statusLabel($participant->status),
                'photoPath' => $participant->photo_path,
                'applicationId' => $participant->internship_application_id,
                'certificate' => $participant->certificate ? [
                    'id' => $participant->certificate->id,
                    'number' => $participant->certificate->certificate_number,
                    'previewUrl' => route('admin.internship.certificates.preview', $participant->certificate->id),
                    'downloadUrl' => route('admin.internship.certificates.download', $participant->certificate->id),
                    'finalScore' => (float) $participant->certificate->final_score,
                    'predicate' => $participant->certificate->predicate,
                    'issuedDate' => $participant->certificate->issued_date?->locale('id')->translatedFormat('j M Y'),
                    'sendCount' => $participant->certificate->send_count,
                    'lastSentAt' => $participant->certificate->last_sent_at?->locale('id')->translatedFormat('j M Y, H.i'),
                    'evaluatorName' => $participant->certificate->evaluator_name,
                    'achievements' => $participant->certificate->achievements,
                    'remarks' => $participant->certificate->remarks,
                    'scores' => $participant->certificate->scores->map(fn ($score): array => [
                        'criteria' => $score->criteria,
                        'score' => $score->score,
                    ])->all(),
                ] : null,
                'isActive' => $participant->status === InternshipParticipant::STATUS_ACTIVE
                    && $participant->start_date?->lte(now())
                    && $participant->end_date?->gte(now()),
            ]),
            'filters' => $filters,
            'divisions' => InternshipDivision::query()->ordered()->get(['id', 'name'])->toArray(),
            'statuses' => collect(InternshipParticipant::STATUSES)->map(fn (string $status): array => [
                'value' => $status,
                'label' => InternshipParticipant::statusLabel($status),
            ])->all(),
            'criteria' => InternshipCertificateService::defaultCriteria(),
        ]);
    }

    public function settings(): Response
    {
        return Inertia::render('Admin/Internship/Settings', [
            'section' => LandingSection::query()->where('key', 'internship')->first(),
        ]);
    }
}
