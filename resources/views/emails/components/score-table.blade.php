{{--
    Scored criteria table for evaluation/result emails.
    Colour-independent: always shows the numeric score and a text predicate.
--}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 20px 0; border:1px solid #DCE3EC;">
    <tr>
        <td style="padding:10px 16px; background-color:#F7F9FC; border-bottom:1px solid #DCE3EC; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:10px; font-weight:700; letter-spacing:0.14em; color:#718096; text-transform:uppercase;">
            {{ $title ?? 'Kriteria Penilaian' }}
        </td>
    </tr>
    <tr>
        <td style="padding:2px 16px 6px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ($rows as $row)
                    <tr>
                        <td style="padding:9px 0; border-bottom:{{ $loop->last ? 'none' : '1px solid #EDF1F5' }}; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; line-height:1.5; color:#53647A; vertical-align:top;">
                            {{ $row['label'] }}
                        </td>
                        <td align="right" style="padding:9px 0 9px 12px; border-bottom:{{ $loop->last ? 'none' : '1px solid #EDF1F5' }}; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:13px; font-weight:700; line-height:1.5; color:#102B55; white-space:nowrap; vertical-align:top;">
                            {{ $row['value'] }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </td>
    </tr>
</table>
