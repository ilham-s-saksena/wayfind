TVRI KALIMANTAN BARAT
PROGRAM MAGANG

{{ $heading }}

Halo {{ $applicantName }},

@foreach ($paragraphs as $paragraph)
{{ strip_tags($paragraph) }}

@endforeach
RINCIAN SERTIFIKAT
------------------
@foreach ($infoRows as $label => $value)
{{ str_pad($label, 24).': '.$value }}
@endforeach

KRITERIA PENILAIAN
------------------
@foreach ($scoreRows as $row)
{{ str_pad($row['criteria'], 40).': '.$row['score'].' / 100' }}
@endforeach

HASIL EVALUASI
--------------
@foreach ($resultRows as $label => $value)
{{ str_pad($label, 24).': '.$value }}
@endforeach
@if (! empty($extraInfoRows))

KETERANGAN TAMBAHAN
-------------------
@foreach ($extraInfoRows as $label => $value)
{{ $label }}:
{{ $value }}

@endforeach
@endif
@if (! empty($footerNote))

{{ $footerNote }}
@endif

TVRI Kalimantan Barat
Lembaga Penyiaran Publik - Untuk Kita Semua
Pontianak, Kalimantan Barat
{{ rtrim(config('app.url'), '/') }}

Email ini dikirim otomatis oleh sistem TVRI Kalimantan Barat. Mohon tidak membalas email ini.
