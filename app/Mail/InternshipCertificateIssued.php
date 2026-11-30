<?php

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\Internship\InternshipCertificate;
use App\Services\Certificate\CertificatePdfRenderer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

/**
 * Delivers an issued internship certificate to the participant.
 *
 * Reuses the shared master layout and content components; only the content
 * variables differ from the application status emails.
 */
class InternshipCertificateIssued extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public InternshipCertificate $certificate,
        public ?EmailLog $log = null,
    ) {
        $this->afterCommit();
    }

    /**
     * Signed download URL so the recipient can fetch the PDF without an account.
     */
    protected function downloadUrl(): string
    {
        return URL::temporarySignedRoute(
            'internship.certificate.download',
            now()->addDays(30),
            ['certificate' => $this->certificate->id],
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sertifikat Magang '.$this->certificate->certificate_number,
        );
    }

    public function content(): Content
    {
        $certificate = $this->certificate;

        return new Content(
            view: 'emails.internship.certificate-issued',
            text: 'emails.internship.certificate-issued-text',
            with: [
                'emailType' => 'Sertifikat Magang',
                'emailTitle' => 'Sertifikat Magang',
                'preheader' => 'Sertifikat magang '.$certificate->certificate_number.' telah diterbitkan untuk Anda.',
                'heading' => 'Sertifikat magang Anda telah diterbitkan',
                'applicantName' => $certificate->recipient_name,
                'paragraphs' => $this->paragraphs($certificate),
                'infoRows' => [
                    'Nomor sertifikat' => $certificate->certificate_number,
                    'Nama peserta' => $certificate->recipient_name,
                    'Institusi' => $certificate->institution,
                    'Divisi' => $certificate->division_name,
                    'Periode magang' => $certificate->periodLabel(),
                    'Tanggal terbit' => $certificate->issued_date
                        ?->locale('id')
                        ->translatedFormat('j F Y'),
                ],
                'scoreRows' => $certificate->scores
                    ->map(fn ($score): array => [
                        'criteria' => $score->criteria,
                        'score' => $score->score,
                    ])->all(),
                'resultRows' => [
                    'Nilai akhir' => number_format((float) $certificate->final_score, 2, ',', '.'),
                    'Predikat' => $certificate->predicate,
                    'Penilai' => $certificate->evaluator_name,
                ],
                'extraInfoRows' => $this->extraInfoRows($certificate),
                'footerNote' => 'Sertifikat juga dilampirkan pada email ini dalam format PDF. Email ini merupakan dokumen resmi elektronik; simpan untuk keperluan administrasi Anda.',
                'ctaUrl' => $this->downloadUrl(),
                'ctaLabel' => 'Unduh Sertifikat (PDF)',
            ],
        );
    }

    /**
     * @return array<int, string>
     */
    protected function paragraphs(InternshipCertificate $certificate): array
    {
        return [
            'Halo <strong style="color:#14243B;">'.e($certificate->recipient_name).'</strong>,',
            'Selamat! Program magang Anda di <strong style="color:#14243B;">'.$certificate->division_name.'</strong> telah selesai. Sebagai apresiasi atas partisipasi dan kerja Anda, TVRI Kalimantan Barat telah menerbitkan sertifikat magang resmi.',
            'Rincian penilaian dan hasil evaluasi selama masa magang tercantum pada tabel di bawah ini. Sertifikat ini diterbitkan berdasarkan penilaian pembimbing divisi.',
            'Apabila Anda memerlukan salinan fisik atau surat keterangan tambahan, silakan menghubungi koordinator magang TVRI Kalimantan Barat melalui informasi kontak resmi.',
            'Terima kasih atas dedikasi Anda. Kami mendoakan kesuksesan pada langkah berikutnya.',
        ];
    }

    /**
     * Only include optional narrative fields when they contain content.
     *
     * @return array<string, string>
     */
    protected function extraInfoRows(InternshipCertificate $certificate): array
    {
        return array_filter([
            'Capaian dan proyek' => $certificate->achievements,
            'Catatan pembimbing' => $certificate->remarks,
        ]);
    }

    /**
     * Attach the certificate as a PDF so recipients can save it immediately.
     * Also linked via the CTA button for clients that strip attachments.
     */
    public function attachments(): array
    {
        $renderer = app(CertificatePdfRenderer::class);

        return [
            Attachment::fromData(
                fn () => $renderer->render($this->certificate),
                $renderer->filename($this->certificate),
            )->withMime('application/pdf'),
        ];
    }
}
