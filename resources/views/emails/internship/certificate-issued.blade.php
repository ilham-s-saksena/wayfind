@php
    $body = '';

    foreach ($paragraphs as $paragraph) {
        $body .= view('emails.components.paragraph', ['html' => $paragraph])->render();
    }

    $body .= view('emails.components.info-card', [
        'title' => 'Rincian Sertifikat',
        'rows' => $infoRows,
    ])->render();

    $extra = view('emails.components.score-table', [
        'title' => 'Kriteria Penilaian',
        'rows' => array_map(fn (array $row): array => [
            'label' => $row['criteria'],
            'value' => $row['score'].' / 100',
        ], $scoreRows),
    ])->render();

    $extra .= view('emails.components.info-card', [
        'title' => 'Hasil Evaluasi',
        'rows' => $resultRows,
    ])->render();

    if (! empty($extraInfoRows)) {
        $extra .= view('emails.components.info-card', [
            'title' => 'Keterangan Tambahan',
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
    'extra' => $extra,
    'ctaUrl' => $ctaUrl,
    'ctaLabel' => $ctaLabel,
    'footerNote' => $footerNote,
])
