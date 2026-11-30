{{--
    Body paragraph with consistent email typography.
    Accepts pre-escaped HTML via $html so callers can use <strong> emphasis.
--}}
<p style="margin:0 0 12px 0; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:15px; line-height:1.65; color:{{ $color ?? '#53647A' }};">
    {!! $html !!}
</p>
