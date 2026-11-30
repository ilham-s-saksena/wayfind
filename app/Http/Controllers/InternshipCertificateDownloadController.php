<?php

namespace App\Http\Controllers;

use App\Models\Internship\InternshipCertificate;
use App\Services\Certificate\CertificatePdfRenderer;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves certificate PDFs.
 *
 * Public access requires a valid signed URL (as sent in the certificate email);
 * administrators reach the same endpoints through authenticated admin routes.
 */
class InternshipCertificateDownloadController extends Controller
{
    public function download(InternshipCertificate $certificate, CertificatePdfRenderer $renderer): Response
    {
        $this->authorizeAccess($certificate);

        return response($renderer->render($certificate), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$renderer->filename($certificate).'"',
        ]);
    }

    public function preview(InternshipCertificate $certificate, CertificatePdfRenderer $renderer): Response
    {
        $this->authorizeAccess($certificate);

        return response($renderer->render($certificate), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$renderer->filename($certificate).'"',
        ]);
    }

    /**
     * Allow either a signed URL (public, from the email) or an authenticated
     * administrator. An unsigned URL with no session is rejected.
     */
    protected function authorizeAccess(InternshipCertificate $certificate): void
    {
        if (auth()->check()) {
            return;
        }

        if (request()->hasValidSignature()) {
            return;
        }

        abort(403, 'Tautan sertifikat tidak valid atau sudah kedaluwarsa.');
    }
}
