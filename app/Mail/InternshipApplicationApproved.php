<?php

namespace App\Mail;

use App\Models\Internship\InternshipParticipant;

/**
 * Sent when an administrator approves an application.
 *
 * Includes the placement details an accepted intern needs: division, period,
 * reporting information, what to bring, and how to confirm acceptance.
 */
class InternshipApplicationApproved extends InternshipApplicationMail
{
    protected function subjectLine(): string
    {
        return 'Selamat! Pengajuan Magang '.$this->application->application_number.' Disetujui';
    }

    protected function viewName(): string
    {
        return 'emails.internship.status-mail';
    }

    protected function textViewName(): string
    {
        return 'emails.internship.status-mail-text';
    }

    protected function emailTitle(): string
    {
        return 'Pengajuan Disetujui';
    }

    protected function heading(): string
    {
        return 'Selamat, pengajuan magang Anda disetujui';
    }

    protected function preheader(): string
    {
        return 'Pengajuan magang '.$this->application->application_number.' telah disetujui. Periksa detail penempatan Anda.';
    }

    protected function ctaLabel(): string
    {
        return 'Lihat Status Pengajuan';
    }

    protected function paragraphs(): array
    {
        $application = $this->application;
        $division = $application->division?->name ?? 'divisi yang Anda pilih';

        return [
            'Halo <strong style="color:#14243B;">'.e($application->full_name).'</strong>,',
            'Kami dengan senang hati menginformasikan bahwa pengajuan magang Anda di <strong style="color:#14243B;">'.$division.'</strong> telah <strong style="color:#16834A;">disetujui</strong> oleh koordinator magang TVRI Kalimantan Barat.',
            'Harap simpan email ini sebagai bukti penerimaan resmi. Pada hari pertama, silakan datang ke kantor TVRI Kalimantan Barat di Pontianak dan melapor kepada koordinator magang dengan membawa dokumen asli yang Anda unggah saat mendaftar.',
            'Selama masa magang, Anda diharapkan mengikuti seluruh ketentuan yang berlaku di lingkungan TVRI Kalimantan Barat, menjaga kerahasiaan informasi internal, serta mematuhi jadwal yang ditetapkan oleh pembimbing divisi.',
            'Jika terdapat perubahan rencana periode magang atau Anda perlu mengonfirmasi kehadiran, silakan menghubungi koordinator magang melalui informasi kontak resmi TVRI Kalimantan Barat.',
        ];
    }

    /**
     * Placement specifics that matter most after acceptance.
     *
     * @return array<string, string>
     */
    protected function extraInfoRows(): array
    {
        $application = $this->application;
        $participant = InternshipParticipant::query()
            ->where('internship_application_id', $application->id)
            ->first();

        return array_filter([
            'Periode magang' => $application->start_date && $application->end_date
                ? $application->start_date->locale('id')->translatedFormat('j F Y')
                    .' – '.$application->end_date->locale('id')->translatedFormat('j F Y')
                : null,
            'Divisi penempatan' => $application->division?->name,
            'Status peserta' => $participant
                ? InternshipParticipant::statusLabel($participant->status)
                : null,
            'Tanggal keputusan' => $application->reviewed_at
                ?->locale('id')
                ->translatedFormat('j F Y'),
            'Lokasi' => 'Kantor TVRI Kalimantan Barat, Pontianak',
        ]);
    }
}
