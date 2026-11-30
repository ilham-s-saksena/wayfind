<?php

namespace App\Services\Email;

use App\Jobs\SendInternshipEmail;
use App\Mail\InternshipApplicationApproved;
use App\Mail\InternshipApplicationMail;
use App\Mail\InternshipApplicationRejected;
use App\Mail\InternshipApplicationSubmitted;
use App\Mail\InternshipCertificateIssued;
use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipCertificate;
use App\Support\InternshipCertificateService;
use App\Support\TrackingToken;

/**
 * Maps internship events to their transactional email.
 *
 * Keeps the choice of template and subject in one place so controllers and the
 * review service never hard-code mailable classes or duplicate log metadata.
 */
class InternshipEmailNotifier
{
    public function __construct(
        private EmailService $emails,
        private TrackingToken $tokens,
        private InternshipCertificateService $certificates,
    ) {}

    /**
     * Confirmation email after a successful submission.
     */
    public function submitted(InternshipApplication $application, string $trackingUrl): void
    {
        $this->dispatch($application, InternshipApplicationSubmitted::class, $trackingUrl, 'internship.application_submitted');
    }

    /**
     * Notify the applicant that their application was approved.
     */
    public function approved(InternshipApplication $application): void
    {
        $this->dispatch($application, InternshipApplicationApproved::class, $this->trackingUrl($application), 'internship.application_approved');
    }

    /**
     * Notify the applicant that their application was rejected.
     */
    public function rejected(InternshipApplication $application): void
    {
        $this->dispatch($application, InternshipApplicationRejected::class, $this->trackingUrl($application), 'internship.application_rejected');
    }

    /**
     * Send an issued certificate to the participant's email.
     *
     * Repeatable by design: each send creates its own log row and increments the
     * certificate send counter, so administrators can resend when needed.
     */
    public function certificateIssued(InternshipCertificate $certificate): void
    {
        $certificate->loadMissing(['participant.application', 'scores']);

        $email = $certificate->participant?->application?->email;

        if (! $email) {
            return;
        }

        $subject = (new InternshipCertificateIssued($certificate))->envelope()->subject;

        $log = $this->emails->log(
            type: 'internship.certificate_issued',
            recipientEmail: $email,
            recipientName: $certificate->recipient_name,
            subject: $subject,
            attributes: [
                'related_type' => InternshipCertificate::class,
                'related_id' => $certificate->id,
            ],
        );

        SendInternshipEmail::dispatch($log->id, InternshipCertificateIssued::class, null, $certificate->id);

        $this->certificates->markSent($certificate);
    }

    /**
     * Queue a status email and record it before the worker runs.
     *
     * @param  class-string<InternshipApplicationMail>  $mailable
     */
    protected function dispatch(InternshipApplication $application, string $mailable, ?string $trackingUrl, string $type): void
    {
        $application->loadMissing('division');

        // Reuse the subject the mailable will actually send so the log matches.
        $probe = new $mailable($application, $trackingUrl);
        $subject = $probe->envelope()->subject;

        $log = $this->emails->log(
            type: $type,
            recipientEmail: $application->email,
            recipientName: $application->full_name,
            subject: $subject,
            attributes: [
                'related_type' => InternshipApplication::class,
                'related_id' => $application->id,
            ],
        );

        SendInternshipEmail::dispatch($log->id, $mailable, $application->id, null, $trackingUrl);
    }

    /**
     * Status emails reuse the original tracking link so the applicant keeps one URL.
     */
    protected function trackingUrl(InternshipApplication $application): ?string
    {
        return $this->tokens->urlFor($application);
    }
}
