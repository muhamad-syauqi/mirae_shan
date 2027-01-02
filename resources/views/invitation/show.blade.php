@php
    $theme = $config['theme'];
    $accent = $theme['color'];
    $font = $theme['font'];
    $variant = $theme['variant'] ?? 'classic';
    $palette = [
        'luxury'     => ['#14291f', '#1d3a2d', '#f3ead6', '#d9c28a'],
        'minimalist' => ['#ffffff', '#f7f7f5', '#1f2328', '#6b7280'],
        'classic'    => ['#fbf7ee', '#ffffff', '#2a2a2a', '#6b6258'],
        'floral'     => ['#fff5f6', '#ffffff', '#3a2a2e', '#7a5a62'],
        'modern'     => ['#1b1b22', '#27272f', '#f5f5f7', '#a9a9b4'],
        'bohemian'   => ['#f3e6d8', '#fbf4ec', '#4a3224', '#80634f'],
        'rustic'     => ['#3b2a1f', '#4b372a', '#f5e9da', '#cbb39a'],
        'blue'       => ['#f1f6fd', '#ffffff', '#2c3e5c', '#62738f'],
    ][$variant] ?? ['#fbf7ee', '#ffffff', '#2a2a2a', '#6b6258'];
    [$bg, $surface, $ink, $muted] = $theme['palette'] ?? $palette;
    $dark = $variant === 'luxury';
    $bgUrl = $theme['background'] ? \Illuminate\Support\Facades\Storage::disk('public')->url($theme['background']) : null;
    $fontQuery = str_replace(' ', '+', $font);
    $first = $events->first();
    $target = $first ? $first->starts_at->toIso8601String() : ($invitation->wedding_date?->setTime(8, 0)->toIso8601String());
    $guestParam = $guest && $token ? '?to='.$token : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/favicon.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $invitation->title }} — Undangan Pernikahan</title>
    <meta property="og:title" content="Undangan Pernikahan {{ $invitation->title }}">
    <meta property="og:description" content="{{ $config['hero']['tagline'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ $fontQuery }}:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --accent: {{ $accent }}; --bg: {{ $bg }}; --surface: {{ $surface }}; --ink: {{ $ink }}; --muted: {{ $muted }}; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Inter', system-ui, sans-serif; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        .wrap { max-width: 480px; margin: 0 auto; background: var(--bg); }
        h1, h2, h3, .display { font-family: '{{ $font }}', Georgia, serif; font-weight: 600; line-height: 1.2; margin: 0; }
        section { padding: 56px 24px; text-align: center; scroll-margin-top: 0; }
        .eyebrow { font-size: 11px; letter-spacing: .3em; text-transform: uppercase; color: var(--accent); }
        .muted { color: var(--muted); }
        .card { background: var(--surface); border: 1px solid color-mix(in srgb, var(--accent) 30%, transparent); border-radius: 16px; padding: 20px; }
        .btn { display: inline-block; background: var(--accent); color: #fff; border: 0; border-radius: 999px; padding: 11px 24px; font-weight: 600; font-size: 14px; text-decoration: none; cursor: pointer; }
        .btn.outline { background: transparent; color: var(--accent); border: 1px solid var(--accent); }
        input, textarea, select { width: 100%; font: inherit; padding: 10px 12px; border-radius: 10px; border: 1px solid color-mix(in srgb, var(--accent) 40%, transparent); background: var(--surface); color: var(--ink); }
        label { display: block; text-align: left; font-size: 12px; font-weight: 600; margin: 12px 0 4px; }
        .hero { min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; color: #fff; position: relative;
                background: {{ $bgUrl ? "linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.55)), url('$bgUrl') center/cover" : "linear-gradient(160deg, color-mix(in srgb, var(--accent) 85%, #000), color-mix(in srgb, var(--accent) 55%, #000))" }}; }
        .hero h1 { font-size: 44px; margin-top: 12px; }
        .hero .amp { display: block; font-size: 28px; opacity: .85; margin: 4px 0; }
        .divider { width: 56px; height: 2px; background: var(--accent); margin: 16px auto; border-radius: 2px; }
        .timeline { text-align: left; border-left: 2px solid color-mix(in srgb, var(--accent) 50%, transparent); margin: 24px 8px 0 12px; padding-left: 20px; }
        .timeline .item { position: relative; margin-bottom: 22px; }
        .timeline .item::before { content: ''; position: absolute; left: -27px; top: 6px; width: 12px; height: 12px; border-radius: 50%; background: var(--accent); }
        .countdown { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 20px; }
        .countdown div { background: var(--surface); border: 1px solid color-mix(in srgb, var(--accent) 30%, transparent); border-radius: 14px; padding: 12px 0; }
        .countdown b { display: block; font-size: 26px; font-family: '{{ $font }}', serif; color: var(--accent); }
        .gallery { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 20px; }
        .gallery img { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; }
        .ok { background: #e7f6ec; color: #1d6b3a; padding: 10px 12px; border-radius: 10px; font-size: 14px; margin-bottom: 12px; }
        .err { color: #c0392b; font-size: 12px; text-align: left; }
        .wish { text-align: left; border-bottom: 1px solid color-mix(in srgb, var(--accent) 20%, transparent); padding: 12px 0; }
        .music { position: fixed; right: 16px; bottom: 16px; width: 44px; height: 44px; border-radius: 50%; border: 0; background: var(--accent); color: #fff; font-size: 18px; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,.25); z-index: 10; }
        .banner { position: sticky; top: 0; z-index: 20; background: #fff3cd; color: #7a5b00; text-align: center; font-size: 12px; padding: 6px; }
        @if ($variant === 'classic') .card { border-style: double; border-width: 4px; } @endif
        @if ($variant === 'modern' || $variant === 'minimalist') .card { border-radius: 4px; } .btn { border-radius: 4px; } @endif
        @if ($dark) section:not(.hero) { color: var(--surface); } .card { color: var(--ink); } @endif
    </style>
    <style>
        .section-title { font-size: 30px; text-wrap: balance; }
        .event-card { padding: 28px 22px; }
        .event-card h3 { padding-bottom: 12px; margin-bottom: 14px; border-bottom: 1px solid color-mix(in srgb, var(--accent) 35%, transparent); }
        .muted { text-wrap: pretty; }
        input:focus-visible, textarea:focus-visible, select:focus-visible, .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
    </style>
    @include('invitation.partials.motion')
    @includeIf('invitation.themes.'.$variant)
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>

    @if (! empty($config['css']))<style>{!! str_replace('<', '', $config['css']) !!}</style>@endif
<body class="t-{{ $variant }}">
    @if ($preview)<div class="banner">Pratinjau — formulir RSVP dan buku tamu aktif setelah undangan dipublikasikan.</div>@endif
    @include('invitation.partials.opening')
    <div class="wrap">
        @foreach ($config['sections'] as $s)
            @if ($s['enabled'])
                @include('invitation.sections.'.$s['key'])
            @endif
        @endforeach
        @include('invitation.partials.qr')
        <footer style="padding: 24px; text-align: center; font-size: 11px; opacity: .6;">Dibuat dengan Mirae.shan</footer>
    </div>

    @if ($music)
        <audio id="bgm" src="{{ $music->url }}" loop></audio>
        <button class="music" id="music-btn" aria-label="Putar musik">♪</button>
    @endif

    <script>
        (function () {
            var target = @json($target);
            var box = document.getElementById('countdown');
            if (box && target) {
                var end = new Date(target).getTime();
                function tick() {
                    var d = Math.max(0, end - Date.now());
                    var v = [Math.floor(d / 864e5), Math.floor(d % 864e5 / 36e5), Math.floor(d % 36e5 / 6e4), Math.floor(d % 6e4 / 1e3)];
                    box.querySelectorAll('b').forEach(function (el, i) { el.textContent = String(v[i]).padStart(2, '0'); });
                }
                tick(); setInterval(tick, 1000);
            }
            var a = document.getElementById('bgm'), b = document.getElementById('music-btn');
            if (a && b) b.addEventListener('click', function () { if (a.paused) { a.play(); b.textContent = '❚❚'; } else { a.pause(); b.textContent = '♪'; } });
        })();
    </script>
    @include('invitation.partials.alive')
    @include('invitation.partials.scene')
    @include('invitation.partials.lightbox')
</body>
</html>