<?php

namespace App\Mail;

/**
 * Confirmation email sent after a successful submission.
 */
class InternshipApplicationSubmitted extends InternshipApplicationMail
{
    protected function subjectLine(): string
    {
        return 'Pengajuan Magang '.$this->application->application_number.' Telah Kami Terima';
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
        return 'Pengajuan Magang Diterima';
    }

    protected function heading(): string
    {
        return 'Pengajuan magang Anda telah kami terima';
    }

    protected function preheader(): string
    {
        return 'Pengajuan magang Anda telah diterima dengan nomor '.$this->application->application_number.'.';
    }

    protected function paragraphs(): array
    {
        return [
            'Halo <strong style="color:#14243B;">'.e($this->application->full_name).'</strong>,',
            'Pengajuan magang Anda telah berhasil kami terima dan tercatat dalam sistem TVRI Kalimantan Barat. Simpan email ini sebagai bukti pendaftaran Anda.',
            'Pengajuan Anda saat ini <strong style="color:#14243B;">menunggu peninjauan administrasi</strong>. Proses peninjauan mempertimbangkan antrean pengajuan, kelengkapan persyaratan, serta ketersediaan kapasitas pada divisi yang Anda pilih.',
            'Perlu kami sampaikan bahwa pengiriman pengajuan <strong style="color:#14243B;">tidak otomatis menjamin penerimaan</strong>. Keputusan akhir ditetapkan oleh koordinator magang TVRI Kalimantan Barat.',
            'Anda dapat memantau status pengajuan kapan saja melalui tombol di bawah ini. Simpan tautan tersebut karena bersifat pribadi dan tidak boleh dibagikan.',
        ];
    }
}
