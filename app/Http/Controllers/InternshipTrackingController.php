<?php

namespace App\Http\Controllers;

use App\Models\Internship\InternshipApplication;
use App\Support\InternshipContent;
use App\Support\TrackingToken;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Public, token-based application tracking.
 *
 * The token is exchanged for the application server-side; the record's UUID is
 * never used as an authorization mechanism and never appears in the URL.
 */
class InternshipTrackingController extends Controller
{
    /**
     * Bahasa Indonesia explanations shown on the tracking page.
     */
    public const STATUS_MESSAGES = [
        InternshipApplication::STATUS_PENDING => [
            'title' => 'Pengajuan sedang menunggu',
            'description' => 'Pengajuan Anda telah berhasil diterima dan sedang menunggu proses peninjauan.',
        ],
        InternshipApplication::STATUS_UNDER_REVIEW => [
            'title' => 'Pengajuan sedang ditinjau',
            'description' => 'Pengajuan Anda sedang ditinjau oleh tim administrasi TVRI Kalimantan Barat.',
        ],
        InternshipApplication::STATUS_APPROVED => [
            'title' => 'Pengajuan disetujui',
            'description' => 'Selamat! Pengajuan magang Anda telah disetujui. Silakan perhatikan informasi dan instruksi selanjutnya.',
        ],
        InternshipApplication::STATUS_REJECTED => [
            'title' => 'Pengajuan belum dapat disetujui',
            'description' => 'Terima kasih atas minat Anda untuk mengikuti program magang TVRI Kalimantan Barat. Setelah melalui proses peninjauan, pengajuan Anda belum dapat kami setujui.',
        ],
    ];

    public function show(string $token, TrackingToken $tokens, InternshipContent $content): Response
    {
        $application = $tokens->resolve($token);

        if (! $application) {
            // Render a neutral not-found state; no application data is disclosed.
            return Inertia::render('Internship/Track', [
                'content' => $content->portal(),
                'application' => null,
            ]);
        }

        $application->load('division:id,name,slug');

        return Inertia::render('Internship/Track', [
            'content' => $content->portal(),
            'application' => [
                'number' => $application->application_number,
                'name' => $application->full_name,
                'division' => $application->division?->name,
                'institution' => $application->institution,
                'submittedAt' => $application->created_at?->locale('id')->translatedFormat('j F Y'),
                'periodStart' => $application->start_date?->locale('id')->translatedFormat('j F Y'),
                'periodEnd' => $application->end_date?->locale('id')->translatedFormat('j F Y'),
                'status' => $application->status,
                'statusLabel' => InternshipApplication::statusLabel($application->status),
                'statusTitle' => self::STATUS_MESSAGES[$application->status]['title'] ?? 'Status pengajuan',
                'statusDescription' => self::STATUS_MESSAGES[$application->status]['description'] ?? '',
                'lastUpdated' => ($application->status_updated_at ?? $application->updated_at)
                    ?->locale('id')->translatedFormat('j F Y, H.i').' WIB',
                'reviewedAt' => $application->reviewed_at?->locale('id')->translatedFormat('j F Y'),
            ],
        ]);
    }
}
