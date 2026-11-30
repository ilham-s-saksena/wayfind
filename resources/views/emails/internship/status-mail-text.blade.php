TVRI KALIMANTAN BARAT
PROGRAM MAGANG

{{ $heading }}

Halo {{ $applicantName }},

@foreach ($paragraphs as $paragraph)
{{ strip_tags($paragraph) }}

@endforeach
Status pengajuan: {{ strtoupper($statusLabel) }}

RINCIAN PENGAJUAN
-----------------
@foreach ($infoRows as $label => $value)
{{ str_pad($label, 20).': '.$value }}
@endforeach
@if (! empty($extraInfoRows))

INFORMASI SELANJUTNYA
---------------------
@foreach ($extraInfoRows as $label => $value)
{{ str_pad($label, 20).': '.$value }}
@endforeach
@endif
@if (! empty($ctaUrl))

LACAK STATUS PENGAJUAN
----------------------
{{ $ctaUrl }}
@endif
@if (! empty($footerNote))

{{ $footerNote }}
@endif

TVRI Kalimantan Barat
Lembaga Penyiaran Publik - Untuk Kita Semua
Pontianak, Kalimantan Barat
{{ rtrim(config('app.url'), '/') }}

Email ini dikirim otomatis oleh sistem TVRI Kalimantan Barat. Mohon tidak membalas email ini.
