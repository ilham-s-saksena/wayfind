<?php

namespace App\Mail;

use App\Models\EmailLog;
use App\Models\Internship\InternshipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Shared base for internship status emails.
 *
 * Subclasses only supply the subject, view pair, heading, body copy and CTA
 * label, so branding and the common application summary stay consistent across
 * every message the applicant receives.
 */
abstract class InternshipApplicationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public InternshipApplication $application,
        public ?string $trackingUrl = null,
        public ?EmailLog $log = null,
    ) {
        $this->afterCommit();
    }

    /**
     * Subject line for this specific status message.
     */
    abstract protected function subjectLine(): string;

    /**
     * Blade view pair and the shared content variables.
     */
    abstract protected function viewName(): string;

    abstract protected function textViewName(): string;

    abstract protected function heading(): string;

    abstract protected function emailTitle(): string;

    abstract protected function preheader(): string;

    /**
     * Status-specific paragraphs, already escaped where user data is used.
     *
     * @return array<int, string>
     */
    abstract protected function paragraphs(): array;

    protected function ctaLabel(): string
    {
        return 'Lacak Status Pengajuan';
    }

    protected function footerNote(): ?string
    {
        return 'Tautan pelacakan bersifat pribadi. Jangan bagikan kepada orang lain karena memuat informasi pengajuan Anda.';
    }

    /**
     * Extra rows rendered below the standard application summary.
     *
     * @return array<string, string>
     */
    protected function extraInfoRows(): array
    {
        return [];
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine());
    }

    public function content(): Content
    {
        $application = $this->application;
        $division = $application->division;

        return new Content(
            view: $this->viewName(),
            text: $this->textViewName(),
            with: [
                'emailType' => 'Program Magang',
                'emailTitle' => $this->emailTitle(),
                'preheader' => $this->preheader(),
                'heading' => $this->heading(),
                'applicantName' => $application->full_name,
                'status' => $application->status,
                'statusLabel' => InternshipApplication::statusLabel($application->status),
                'paragraphs' => $this->paragraphs(),
                'infoRows' => $this->infoRows(),
                'extraInfoRows' => $this->extraInfoRows(),
                'ctaUrl' => $this->trackingUrl,
                'ctaLabel' => $this->trackingUrl ? $this->ctaLabel() : null,
                'footerNote' => $this->footerNote(),
            ],
        );
    }

    /**
     * @return array<string, string>
     */
    protected function infoRows(): array
    {
        $application = $this->application;

        return [
            'Nomor pendaftaran' => $application->application_number,
            'Nama pelamar' => $application->full_name,
            'Divisi tujuan' => $application->division?->name ?? '—',
            'Tanggal pengajuan' => $application->created_at
                ?->locale('id')
                ->translatedFormat('j F Y, H.i').' WIB',
        ];
    }

    /**
     * Applicant documents never leave the private disk.
     */
    public function attachments(): array
    {
        return [];
    }
}
