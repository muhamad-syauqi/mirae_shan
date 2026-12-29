<section id="hero" class="hero">
    <div class="eyebrow" style="color: #fff; opacity: .9;">{{ $config['hero']['title'] }}</div>
    <h1>{{ $invitation->groom_name }}<span class="amp">&amp;</span>{{ $invitation->bride_name }}</h1>
    @if ($invitation->wedding_date)<p style="margin-top: 16px; letter-spacing: .2em; text-transform: uppercase; font-size: 13px;">{{ tgl($invitation->wedding_date, 'l, j F Y') }}</p>@endif
    <p style="max-width: 300px; opacity: .9; font-size: 14px; margin-top: 12px;">{{ $config['hero']['tagline'] }}</p>
    @if ($guest)
        <div style="margin-top: 28px; padding: 14px 22px; border: 1px solid rgba(255,255,255,.6); border-radius: 14px; font-size: 13px;">
            Kepada Yth.<br><b style="font-size: 17px;">{{ $guest->name }}</b>
        </div>
    @endif
</section>
