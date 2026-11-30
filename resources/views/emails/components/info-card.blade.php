{{--
    Key/value information card used inside transactional emails.
    Renders a bordered panel with a light heading strip.
--}}
@php
    $rows = $rows ?? [];
    $title = $title ?? null;
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0 20px 0; border:1px solid #DCE3EC; background-color:#FBFCFE;">
    @if ($title)
        <tr>
            <td style="padding:10px 16px; background-color:#F7F9FC; border-bottom:1px solid #DCE3EC; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; font-weight:700; letter-spacing:0.14em; color:#718096; text-transform:uppercase;">
                {{ $title }}
            </td>
        </tr>
    @endif
    <tr>
        <td style="padding:4px 16px 8px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ($rows as $label => $value)
                    <tr>
                        <td style="padding:8px 0; border-bottom:{{ $loop->last ? 'none' : '1px solid #EDF1F5' }}; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; line-height:1.5; color:#718096; width:42%; vertical-align:top;">
                            {{ $label }}
                        </td>
                        <td style="padding:8px 0; border-bottom:{{ $loop->last ? 'none' : '1px solid #EDF1F5' }}; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:13px; font-weight:700; line-height:1.5; color:#102B55; vertical-align:top;">
                            {{ $value }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </td>
    </tr>
</table>
