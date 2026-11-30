<?php

namespace App\Services\Certificate;

use App\Models\Internship\InternshipCertificate;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;

/**
 * Renders an internship certificate to PDF with dompdf.
 *
 * Kept separate from the email HTML: the certificate is a printable document
 * (A4 landscape, serif branding, signature block) rather than a transactional
 * email. Output is generated on demand so nothing stale is stored on disk.
 */
class CertificatePdfRenderer
{
    /**
     * Render the certificate to raw PDF bytes.
     */
    public function render(InternshipCertificate $certificate): string
    {
        $certificate->loadMissing(['scores', 'participant.division', 'issuer']);

        $html = View::make('pdf.internship-certificate', [
            'certificate' => $certificate,
            'scores' => $certificate->scores,
            'logoSvg' => $this->logoMarkup(),
        ])->render();

        $options = new Options([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'chroot' => public_path(),
        ]);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return (string) $dompdf->output();
    }

    /**
     * Suggested download filename.
     */
    public function filename(InternshipCertificate $certificate): string
    {
        $slug = preg_replace('/[^A-Za-z0-9]+/', '-', $certificate->certificate_number);

        return 'Sertifikat-Magang-'.trim($slug, '-').'.pdf';
    }

    /**
     * Inline the official logo as a data URI so the PDF does not depend on
     * network access or a publicly reachable URL.
     */
    protected function logoMarkup(): string
    {
        $path = public_path('images/TVRI.svg');

        if (! is_file($path)) {
            return '';
        }

        return 'data:image/svg+xml;base64,'.base64_encode((string) file_get_contents($path));
    }
}
