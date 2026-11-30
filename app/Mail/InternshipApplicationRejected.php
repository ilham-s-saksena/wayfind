<?php

namespace App\Mail;

/**
 * Sent when an administrator rejects an application.
 *
 * The tone stays respectful and factual: it thanks the applicant, explains that
 * capacity and requirements were considered, and leaves the door open for a
 * future application. Internal notes are never included.
 */
class InternshipApplicationRejected extends InternshipApplicationMail
{
    protected function subjectLine(): string
    {
        return 'Informasi Hasil Seleksi Magang '.$this->application->application_number;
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
        return 'Hasil Seleksi Magang';
    }

    protected function heading(): string
    {
        return 'Informasi hasil seleksi pengajuan magang';
    }

    protected function preheader(): string
    {
        return 'Kami telah meninjau pengajuan magang '.$this->application->application_number.'. Berikut informasi selengkapnya.';
    }

    protected function ctaLabel(): string
    {
        return 'Lihat Status Pengajuan';
    }

    protected function footerNote(): ?string
    {
        return 'Email ini merupakan informasi resmi hasil seleksi. Mohon tidak membalas email ini; gunakan kontak resmi TVRI Kalimantan Barat untuk pertanyaan lebih lanjut.';
    }

    protected function paragraphs(): array
    {
        $application = $this->application;
        $division = $application->division?->name ?? 'divisi yang Anda pilih';

        return [
            'Halo <strong style="color:#14243B;">'.e($application->full_name).'</strong>,',
            'Terima kasih atas minat dan waktu Anda untuk mengikuti program magang di TVRI Kalimantan Barat, khususnya pada divisi <strong style="color:#14243B;">'.$division.'</strong>.',
            'Setelah melalui proses peninjauan yang mempertimbangkan antrean pengajuan, kelengkapan persyaratan, serta ketersediaan kapasitas divisi, kami sampaikan bahwa pengajuan Anda <strong style="color:#A02E2E;">belum dapat kami setujui</strong> pada periode ini.',
            'Keputusan ini tidak mencerminkan penilaian terhadap kemampuan Anda. Kami mendorong Anda untuk tetap mengembangkan keterampilan dan mempertimbangkan untuk mengajukan kembali pada periode pendaftaran berikutnya.',
            'Terima kasih atas perhatian dan partisipasi Anda. Kami mendoakan yang terbaik untuk langkah Anda selanjutnya.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function extraInfoRows(): array
    {
        return array_filter([
            'Divisi yang dilamar' => $this->application->division?->name,
            'Tanggal keputusan' => $this->application->reviewed_at
                ?->locale('id')
                ->translatedFormat('j F Y'),
            'Pendaftaran berikutnya' => 'Pantau pengumuman resmi TVRI Kalimantan Barat',
        ]);
    }
}
