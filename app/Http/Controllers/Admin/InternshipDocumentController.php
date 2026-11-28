<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipApplicationDocument;
use App\Support\InternshipApplicationService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams private applicant documents to authenticated administrators only.
 * Files live on the private disk and are never exposed via storage URLs.
 */
class InternshipDocumentController extends Controller
{
    public function show(InternshipApplicationDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk(InternshipApplicationService::DISK)->exists($document->file_path), 404);

        return Storage::disk(InternshipApplicationService::DISK)->download(
            $document->file_path,
            $this->safeName($document),
            ['Content-Type' => $document->mime_type],
        );
    }

    public function preview(InternshipApplicationDocument $document): StreamedResponse
    {
        abort_unless(Storage::disk(InternshipApplicationService::DISK)->exists($document->file_path), 404);

        return Storage::disk(InternshipApplicationService::DISK)->response(
            $document->file_path,
            $this->safeName($document),
            ['Content-Type' => $document->mime_type, 'Content-Disposition' => 'inline'],
        );
    }

    protected function safeName(InternshipApplicationDocument $document): string
    {
        $base = preg_replace('/[^A-Za-z0-9._-]/', '-', $document->original_filename) ?: 'dokumen';

        return $document->document_type.'-'.$base;
    }
}
