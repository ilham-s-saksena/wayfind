<?php

namespace App\Services\Email;

use App\Models\EmailLog;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Central entry point for every outgoing message in the application.
 *
 * Responsibilities:
 *  - create an EmailLog row before dispatch so queued mail is always traceable
 *  - send synchronously or queue the mailable
 *  - record delivery outcome without claiming the recipient's inbox accepted it
 *
 * Callers never touch Mail or EmailLog directly, so future admin mail features
 * (bulk announcements, custom emails) reuse this same path.
 */
class EmailService
{
    /**
     * Queue a mailable for delivery and record the attempt.
     */
    public function queue(Mailable $mailable, EmailLog $log): EmailLog
    {
        $log->update([
            'status' => EmailLog::STATUS_QUEUED,
            'queued_at' => now(),
        ]);

        Mail::to($log->recipient_email, $log->recipient_name)->queue($mailable);

        return $log;
    }

    /**
     * Send a mailable immediately and record the outcome.
     * Returns false when the transport rejects the message so callers can decide
     * whether to retry, without failing the surrounding business operation.
     */
    public function sendNow(Mailable $mailable, EmailLog $log): bool
    {
        return $this->attempt($mailable, $log, fn () => Mail::to($log->recipient_email, $log->recipient_name)->send($mailable));
    }

    /**
     * Record a successful delivery reported by the mail transport.
     */
    public function markSent(EmailLog $log): void
    {
        $log->update([
            'status' => EmailLog::STATUS_SENT,
            'sent_at' => now(),
            'attempts' => $log->attempts + 1,
            'error_message' => null,
        ]);
    }

    /**
     * Record a failed delivery attempt, including the exception message.
     */
    public function markFailed(EmailLog $log, Throwable|string $error): void
    {
        $log->update([
            'status' => EmailLog::STATUS_FAILED,
            'attempts' => $log->attempts + 1,
            'error_message' => is_string($error) ? $error : $this->trimError($error->getMessage()),
        ]);
    }

    /**
     * Prepare a log entry without dispatching. Used by queued mailables that
     * create their own record, and by tests that assert on the log.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function log(string $type, string $recipientEmail, ?string $recipientName, string $subject, array $attributes = []): EmailLog
    {
        return EmailLog::create([
            'recipient_email' => $recipientEmail,
            'recipient_name' => $recipientName,
            'email_type' => $type,
            'subject' => $subject,
            'status' => EmailLog::STATUS_QUEUED,
            'queued_at' => now(),
            ...$attributes,
        ]);
    }

    protected function attempt(Mailable $mailable, EmailLog $log, callable $send): bool
    {
        try {
            $send();
            $this->markSent($log);

            return true;
        } catch (Throwable $exception) {
            $this->markFailed($log, $exception);
            report($exception);

            return false;
        }
    }

    protected function trimError(string $message): string
    {
        return mb_substr($message, 0, 1000);
    }
}
