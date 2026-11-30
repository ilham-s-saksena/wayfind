{{--
    Status badge for transactional emails.
    Colour is always paired with text so the meaning survives without colour.
--}}
@php
    $tones = [
        'pending' => ['border' => '#C9A227', 'bg' => '#FCF7EC', 'text' => '#8A5A12'],
        'under_review' => ['border' => '#9CC4EA', 'bg' => '#EEF5FB', 'text' => '#1769AA'],
        'approved' => ['border' => '#A9CFB9', 'bg' => '#F1F8F4', 'text' => '#116A3D'],
        'rejected' => ['border' => '#EBC4C4', 'bg' => '#FCF3F3', 'text' => '#A02E2E'],
    ];
    $tone = $tones[$status ?? 'pending'] ?? $tones['pending'];
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 4px 0;">
    <tr>
        <td style="padding:5px 10px; background-color:{{ $tone['bg'] }}; border:1px solid {{ $tone['border'] }}; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; font-weight:700; letter-spacing:0.1em; color:{{ $tone['text'] }}; text-transform:uppercase;">
            {{ $label }}
        </td>
    </tr>
</table>
