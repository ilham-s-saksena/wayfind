<?php

namespace App\Jobs;

use App\Mail\InternshipApplicationMail;
use App\Mail\InternshipCertificateIssued;
use App\Models\EmailLog;
use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipCertificate;
use App\Services\Email\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

/**
 * Delivers internship mailables on the queue.
 *
 * Supports both application status emails and certificate emails, so every
 * outbound message shares retry, logging and failure handling. Dispatched via
 * afterCommit so a rolled-back operation never sends mail.
 */
class SendInternshipEmail implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    /**
     * @param  class-string<InternshipApplicationMail|InternshipCertificateIssued>  $mailable
     */
    public function __construct(
        public string $emailLogId,
        public string $mailable,
        public ?string $applicationId = null,
        public ?string $certificateId = null,
        public ?string $trackingUrl = null,
    ) {
        $this->afterCommit();
    }

    public function handle(EmailService $emails): void
    {
        $log = EmailLog::find($this->emailLogId);

        if (! $log) {
            return;
        }

        $mail = $this->buildMailable($log);

        if (! $mail) {
            return;
        }

        $emails->sendNow($mail, $log);
    }

    /**
     * Resolve the mailable from the stored identifiers. Returns null when the
     * underlying record was removed between dispatch and delivery.
     */
    protected function buildMailable(EmailLog $log): InternshipApplicationMail|InternshipCertificateIssued|null
    {
        if ($this->certificateId) {
            $certificate = InternshipCertificate::with('scores')->find($this->certificateId);

            return $certificate ? new $this->mailable($certificate, $log) : null;
        }

        $application = InternshipApplication::with('division')->find($this->applicationId);

        return $application ? new $this->mailable($application, $this->trackingUrl, $log) : null;
    }

    /**
     * Called by the queue worker when this job fails permanently.
     */
    public function failed(?Throwable $exception): void
    {
        $log = EmailLog::find($this->emailLogId);

        if ($log && $log->status !== EmailLog::STATUS_SENT) {
            app(EmailService::class)->markFailed($log, $exception ?? 'Pengiriman email gagal setelah beberapa percobaan.');
        }
    }
}
