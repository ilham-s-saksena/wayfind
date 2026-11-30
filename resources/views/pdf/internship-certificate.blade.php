@php
    $rows = $scores->values();
    $half = (int) ceil(max($rows->count(), 1) / 2);
    $left = $rows->take($half);
    $right = $rows->slice($half)->values();
    $formatScore = fn ($value) => number_format((float) $value, 2, ',', '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat Magang {{ $certificate->certificate_number }}</title>
    <style>
        @page {
            margin: 7mm 9mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Serif', Georgia, serif;
            color: #14243B;
            background: #ffffff;
            line-height: 1.35;
        }

        .frame {
            border: 2px solid #102B55;
            padding: 5mm 10mm;
        }

        .header {
            width: 100%;
            border-bottom: 1px solid #DCE3EC;
            padding-bottom: 2.5mm;
        }

        .header td {
            vertical-align: middle;
        }

        .lockup {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            line-height: 1.15;
        }

        .lockup-brand {
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 1.2px;
            color: #102B55;
        }

        .lockup-brand span {
            color: #0759A5;
        }

        .lockup-region {
            font-size: 7.5pt;
            letter-spacing: 2.4px;
            text-transform: uppercase;
            color: #53647A;
        }

        .lockup-legal {
            font-size: 6.4pt;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #718096;
        }

        .doc-meta {
            text-align: right;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 6.8pt;
            color: #718096;
            line-height: 1.6;
        }

        .doc-meta strong {
            color: #102B55;
            font-size: 8pt;
        }

        .title-block {
            text-align: center;
            margin-top: 3.5mm;
        }

        .title-eyebrow {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7pt;
            letter-spacing: 3.4px;
            text-transform: uppercase;
            color: #0759A5;
        }

        .title-main {
            margin: 1.5mm 0 0 0;
            font-size: 20pt;
            letter-spacing: 1.8px;
            color: #102B55;
            font-weight: bold;
        }

        .title-rule {
            width: 38mm;
            border-top: 1.4px solid #C9A227;
            margin: 2mm auto 0 auto;
        }

        .title-sub {
            margin-top: 2mm;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7.6pt;
            color: #53647A;
        }

        .recipient-block {
            text-align: center;
            margin-top: 3mm;
        }

        .recipient-label {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 6.8pt;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #718096;
        }

        .recipient-name {
            margin: 1.2mm 0 0 0;
            font-size: 16pt;
            font-weight: bold;
            color: #102B55;
        }

        .recipient-institution {
            margin-top: 0.6mm;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8pt;
            color: #53647A;
        }

        .statement {
            margin: 2.8mm auto 0 auto;
            text-align: center;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7.8pt;
            line-height: 1.55;
            color: #465A72;
        }

        .statement strong {
            color: #102B55;
        }

        .details {
            width: 100%;
            margin: 2.8mm 0 0 0;
            border-collapse: collapse;
        }

        .details td {
            width: 25%;
            padding: 1.8mm 2mm;
            border: 0.6px solid #DCE3EC;
            background: #F7F9FC;
            text-align: center;
            font-family: 'DejaVu Sans', Arial, sans-serif;
        }

        .details .label {
            display: block;
            font-size: 6pt;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #718096;
        }

        .details .value {
            display: block;
            margin-top: 1mm;
            font-size: 9.2pt;
            font-weight: bold;
            color: #102B55;
        }

        .scores {
            width: 100%;
            margin: 2.5mm 0 0 0;
            border-collapse: collapse;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7pt;
        }

        .scores caption {
            caption-side: top;
            text-align: left;
            font-size: 6.2pt;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #718096;
            padding-bottom: 1mm;
        }

        .scores th {
            text-align: left;
            font-size: 6pt;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: #718096;
            border-bottom: 0.6px solid #DCE3EC;
            padding: 0.8mm 1.5mm;
        }

        .scores td {
            padding: 0.9mm 1.5mm;
            border-bottom: 0.4px solid #EDF1F5;
            color: #465A72;
            vertical-align: top;
        }

        .scores td.score {
            text-align: right;
            font-weight: bold;
            color: #102B55;
        }

        .scores .note {
            padding-top: 1.2mm;
            font-size: 6.6pt;
            line-height: 1.45;
        }

        .scores .note-label {
            font-size: 5.8pt;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            color: #718096;
        }

        .footer {
            width: 100%;
            margin-top: 3.5mm;
        }

        .footer td {
            vertical-align: bottom;
            font-family: 'DejaVu Sans', Arial, sans-serif;
        }

        .verify {
            font-size: 6.2pt;
            line-height: 1.6;
            color: #718096;
        }

        .verify strong {
            color: #102B55;
        }

        .signature {
            text-align: right;
        }

        .signature-name {
            font-size: 8.6pt;
            font-weight: bold;
            color: #102B55;
            text-decoration: underline;
        }

        .signature-role {
            font-size: 6.2pt;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="frame">
        <table class="header" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    <div class="lockup">
                        <div class="lockup-brand">TVRI <span>Kalimantan Barat</span></div>
                        <div class="lockup-region">Lembaga Penyiaran Publik</div>
                        <div class="lockup-legal">Televisi Republik Indonesia</div>
                    </div>
                </td>
                <td class="doc-meta">
                    <strong>{{ $certificate->certificate_number }}</strong><br>
                    Diterbitkan {{ $certificate->issued_date?->locale('id')->translatedFormat('j F Y') }}<br>
                    Pontianak, Kalimantan Barat
                </td>
            </tr>
        </table>

        <div class="title-block">
            <div class="title-eyebrow">Sertifikat</div>
            <h1 class="title-main">MAGANG</h1>
            <div class="title-rule"></div>
            <div class="title-sub">Diberikan sebagai penghargaan atas penyelesaian program magang</div>
        </div>

        <div class="recipient-block">
            <div class="recipient-label">Diberikan kepada</div>
            <div class="recipient-name">{{ $certificate->recipient_name }}</div>
            <div class="recipient-institution">{{ $certificate->institution }}</div>
        </div>

        <p class="statement">
            atas keberhasilan menyelesaikan program magang pada divisi
            <strong>{{ $certificate->division_name }}</strong>
            di TVRI Kalimantan Barat, periode
            <strong>{{ $certificate->periodLabel() }}</strong>,
            dengan nilai akhir <strong>{{ $formatScore($certificate->final_score) }}</strong>
            dan predikat <strong>{{ $certificate->predicate }}</strong>.
        </p>

        <table class="details" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    <span class="label">Divisi</span>
                    <span class="value">{{ $certificate->division_name }}</span>
                </td>
                <td>
                    <span class="label">Nilai Akhir</span>
                    <span class="value">{{ $formatScore($certificate->final_score) }}</span>
                </td>
                <td>
                    <span class="label">Predikat</span>
                    <span class="value">{{ $certificate->predicate }}</span>
                </td>
                <td>
                    <span class="label">Periode</span>
                    <span class="value">{{ $certificate->start_date?->format('m/Y') }} – {{ $certificate->end_date?->format('m/Y') }}</span>
                </td>
            </tr>
        </table>

        @if ($rows->isNotEmpty())
            <table class="scores" cellpadding="0" cellspacing="0">
                <caption>Rincian penilaian</caption>
                <thead>
                    <tr>
                        <th width="36%">Kriteria</th>
                        <th width="10%" style="text-align: right;">Nilai</th>
                        <th width="36%">Kriteria</th>
                        <th width="10%" style="text-align: right;">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($left as $index => $score)
                        <tr>
                            <td>{{ $score->criteria }}</td>
                            <td class="score">{{ $score->score }}</td>
                            <td>{{ $right->get($index)?->criteria }}</td>
                            <td class="score">{{ $right->get($index)?->score }}</td>
                        </tr>
                    @endforeach
                    @if ($certificate->achievements)
                        <tr>
                            <td colspan="4" class="note">
                                <span class="note-label">Capaian &amp; proyek</span><br>
                                {{ $certificate->achievements }}
                            </td>
                        </tr>
                    @endif
                    @if ($certificate->remarks)
                        <tr>
                            <td colspan="4" class="note">
                                <span class="note-label">Catatan pembimbing</span><br>
                                {{ $certificate->remarks }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        @endif

        <table class="footer" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="58%">
                    <div class="verify">
                        <strong>Verifikasi dokumen</strong> · {{ $certificate->certificate_number }}<br>
                        Diterbitkan secara elektronik oleh TVRI Kalimantan Barat.
                    </div>
                </td>
                <td class="signature" width="42%">
                    <div class="signature-name">{{ $certificate->evaluator_name }}</div>
                    <div class="signature-role">Penilai Program Magang</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
