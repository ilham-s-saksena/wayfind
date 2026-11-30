<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    use HasUuids;

    public const STATUS_QUEUED = 'queued';

    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'recipient_email',
        'recipient_name',
        'email_type',
        'subject',
        'related_type',
        'related_id',
        'status',
        'attempts',
        'error_message',
        'queued_at',
        'sent_at',
    ];

    protected $casts = [
        'attempts' => 'integer',
        'queued_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Human readable label used by future admin email history screens.
     */
    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_QUEUED => 'Dalam antrean',
            self::STATUS_SENT => 'Terkirim ke server email',
            self::STATUS_FAILED => 'Gagal',
            default => $status,
        };
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_QUEUED);
    }
}
