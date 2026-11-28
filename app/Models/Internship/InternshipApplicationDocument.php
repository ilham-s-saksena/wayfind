<?php

namespace App\Models\Internship;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipApplicationDocument extends Model
{
    use HasUuids;

    protected $fillable = [
        'internship_application_id',
        'document_type',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
    ];

    protected $casts = ['file_size' => 'integer'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class, 'internship_application_id');
    }

    public function humanSize(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        return number_format(max($bytes, 0) / 1024, 0).' KB';
    }
}
