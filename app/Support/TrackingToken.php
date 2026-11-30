<?php

namespace App\Support;

use App\Models\Internship\InternshipApplication;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * Issues and verifies public application tracking tokens.
 *
 * Two values are persisted:
 *  - tracking_token_hash: SHA-256 of the token, used for constant-time lookup
 *    so a database leak cannot reveal a usable token.
 *  - tracking_token_encrypted: Laravel-encrypted copy, letting later status
 *    emails reuse the same tracking URL without re-issuing a token.
 *
 * The raw token is only ever exposed to the applicant via email.
 */
class TrackingToken
{
    /**
     * Generate a new token for the application and persist both representations.
     * Returns the raw token that should be emailed to the applicant.
     */
    public function issue(InternshipApplication $application): string
    {
        $token = Str::random(64);

        $application->forceFill([
            'tracking_token_hash' => $this->hash($token),
            'tracking_token_encrypted' => Crypt::encryptString($token),
        ])->save();

        return $token;
    }

    /**
     * Resolve an application from a raw token. Returns null for unknown tokens.
     */
    public function resolve(string $token): ?InternshipApplication
    {
        if ($token === '' || strlen($token) > 128) {
            return null;
        }

        return InternshipApplication::query()
            ->where('tracking_token_hash', $this->hash($token))
            ->first();
    }

    /**
     * Recover the tracking URL for an application that already has a token.
     * Used by status-change emails so applicants keep a single stable link.
     */
    public function urlFor(InternshipApplication $application): ?string
    {
        $encrypted = $application->tracking_token_encrypted;

        if (! $encrypted) {
            return null;
        }

        try {
            return $this->url(Crypt::decryptString($encrypted));
        } catch (\Throwable) {
            // A rotated APP_KEY makes the old value undecryptable; the applicant
            // still has the original link, so we simply omit the CTA.
            return null;
        }
    }

    /**
     * Build the absolute tracking URL for the given raw token.
     */
    public function url(string $token): string
    {
        return route('internship.track', ['token' => $token]);
    }

    public function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
