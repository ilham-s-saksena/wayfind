{{--
    Master transactional email layout for TVRI Kalimantan Barat.

    Layout rules:
    - Table-based for email client compatibility (Outlook, Gmail, Apple Mail).
    - Inline CSS only; no external stylesheets, no JavaScript.
    - 600px max width, fluid below that for mobile.
    - Brand palette mirrors DESIGN.md tokens.

    Variables:
    - $preheader  hidden preview text shown in the inbox list
    - $heading    primary headline
    - $body       pre-rendered HTML body (use $body = view(...)->render())
    - $extra      optional pre-rendered HTML inserted after the body (tables, cards)
    - $ctaUrl     optional CTA target
    - $ctaLabel   optional CTA label
    - $footerNote optional sentence above the footer
--}}
@php
    $brand = '#102B55';
    $brandAction = '#0759A5';
    $border = '#DCE3EC';
    $textPrimary = '#14243B';
    $textSecondary = '#53647A';
    $textMuted = '#718096';
    $surface = '#F7F9FC';
    $logoUrl = rtrim(config('app.url'), '/').'/images/TVRI.svg';
    $siteUrl = rtrim(config('app.url'), '/');
@endphp
<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $emailTitle ?? 'TVRI Kalimantan Barat' }}</title>
    <!--[if mso]>
    <xml>
        <o:OfficeDocumentSettings>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->
</head>
<body style="margin:0; padding:0; background-color:{{ $surface }}; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">

    {{-- Inbox preview text --}}
    @if (! empty($preheader))
        <div style="display:none; font-size:1px; color:{{ $surface }}; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden;">
            {{ $preheader }}
        </div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $surface }};">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid {{ $border }};">

                    {{-- Brand header --}}
                    <tr>
                        <td style="background-color:{{ $brand }}; padding:18px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" valign="middle" style="padding-right:12px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="background-color:#ffffff; padding:6px 10px; border-radius:2px;">
                                                    <img src="{{ $logoUrl }}" alt="TVRI Kalimantan Barat" width="64" style="display:block; width:64px; height:auto; border:0; outline:none; text-decoration:none;">
                                                </td>
                                                <td style="padding-left:12px; border-left:1px solid #2C4A73;">
                                                    <span style="display:block; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; font-weight:700; letter-spacing:0.06em; color:#ffffff; text-transform:uppercase;">Kalimantan Barat</span>
                                                    <span style="display:block; margin-top:2px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:9px; letter-spacing:0.16em; color:#9CC4EA; text-transform:uppercase;">Lembaga Penyiaran Publik</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" valign="middle" style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; letter-spacing:0.14em; color:#9CC4EA; text-transform:uppercase; white-space:nowrap;">
                                        {{ $emailType ?? 'Notifikasi' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Heading --}}
                    <tr>
                        <td style="padding:28px 24px 0 24px;">
                            <h1 style="margin:0; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:22px; line-height:1.3; font-weight:700; color:{{ $textPrimary }}; letter-spacing:-0.01em;">
                                {{ $heading }}
                            </h1>
                        </td>
                    </tr>

                    {{-- Body content --}}
                    <tr>
                        <td style="padding:16px 24px 0 24px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:15px; line-height:1.65; color:{{ $textSecondary }};">
                            {!! $body ?? '' !!}
                            {!! $extra ?? '' !!}
                        </td>
                    </tr>

                    {{-- Optional CTA --}}
                    @if (! empty($ctaUrl) && ! empty($ctaLabel))
                        <tr>
                            <td style="padding:24px 24px 0 24px;">
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="center" bgcolor="{{ $brandAction }}" style="border-radius:4px;">
                                            <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="display:inline-block; padding:13px 26px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:14px; font-weight:700; line-height:1.2; color:#ffffff; text-decoration:none; border-radius:4px;">
                                                {{ $ctaLabel }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin:14px 0 0 0; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; line-height:1.6; color:{{ $textMuted }};">
                                    Jika tombol tidak berfungsi, salin tautan berikut ke peramban Anda:<br>
                                    <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="color:{{ $brandAction }}; text-decoration:underline; word-break:break-all;">{{ $ctaUrl }}</a>
                                </p>
                            </td>
                        </tr>
                    @endif

                    {{-- Optional footer note --}}
                    @if (! empty($footerNote))
                        <tr>
                            <td style="padding:22px 24px 0 24px;">
                                <p style="margin:0; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; line-height:1.65; color:{{ $textMuted }};">
                                    {{ $footerNote }}
                                </p>
                            </td>
                        </tr>
                    @endif

                    {{-- Divider + contact --}}
                    <tr>
                        <td style="padding:24px 24px 0 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {{ $border }};">
                                <tr>
                                    <td style="padding-top:16px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; line-height:1.7; color:{{ $textMuted }};">
                                        <strong style="color:{{ $textPrimary }};">TVRI Kalimantan Barat</strong><br>
                                        Lembaga Penyiaran Publik · Untuk Kita Semua<br>
                                        Pontianak, Kalimantan Barat
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Spacer --}}
                    <tr><td style="height:24px; line-height:24px; font-size:0;">&nbsp;</td></tr>

                    {{-- Footer bar --}}
                    <tr>
                        <td style="background-color:#0C254B; padding:14px 24px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; line-height:1.6; color:#D0DCEB;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="left" style="padding-right:8px;">
                                        © {{ date('Y') }} TVRI Kalimantan Barat. Hak cipta dilindungi.
                                    </td>
                                    <td align="right" style="white-space:nowrap;">
                                        <a href="{{ $siteUrl }}" target="_blank" rel="noopener" style="color:#9CC4EA; text-decoration:none;">Situs resmi</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px;">
                    <tr>
                        <td align="center" style="padding:14px 8px 0 8px; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; line-height:1.6; color:{{ $textMuted }};">
                            Email ini dikirim otomatis oleh sistem TVRI Kalimantan Barat. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>
