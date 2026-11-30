@php
    $body = '';

    foreach ($paragraphs as $paragraph) {
        $body .= view('emails.components.paragraph', ['html' => $paragraph])->render();
    }

    $body .= view('emails.components.status-badge', ['status' => $status, 'label' => $statusLabel])->render();

    $body .= view('emails.components.info-card', [
        'title' => 'Rincian Pengajuan',
        'rows' => $infoRows,
    ])->render();

    if (! empty($extraInfoRows)) {
        $body .= view('emails.components.info-card', [
            'title' => 'Informasi Selanjutnya',
            'rows' => $extraInfoRows,
        ])->render();
    }
@endphp
@include('emails.layouts.master', [
    'emailTitle' => $emailTitle,
    'emailType' => $emailType,
    'preheader' => $preheader,
    'heading' => $heading,
    'body' => $body,
    'ctaUrl' => $ctaUrl,
    'ctaLabel' => $ctaLabel,
    'footerNote' => $footerNote,
])
