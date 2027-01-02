{{-- Bingkai foto, gaya timeline, parallax, kalender, musik bawaan --}}
@php
    $cal = $events->map(fn ($e) => ['id' => $e->name, 'url' => 'https://calendar.google.com/calendar/render?'.http_build_query([
        'action' => 'TEMPLATE', 'text' => $e->name.' - '.$invitation->title,
        'dates' => $e->starts_at->copy()->utc()->format('Ymd\THis\Z').'/'.$e->starts_at->copy()->addHours(2)->utc()->format('Ymd\THis\Z'),
        'location' => trim($e->venue_name.' '.$e->address),
    ])])->values();
    $layer = fn ($n) => is_file(public_path($f = 'images/layers/'.$invitation->template?->slug.'/'.$n.'.png')) ? asset($f) : null;
    $audio = 'audio/'.$invitation->template?->slug.'.mp3';
    $bawaan = ! $music && is_file(public_path($audio)) ? asset($audio) : null;
@endphp
<style>
body .wrap h2{letter-spacing:.01em;text-wrap:balance}
/* bingkai foto */
body.t-luxury .gallery img{border-radius:999px 999px 6px 6px;outline:1px solid var(--accent);outline-offset:5px}
body.t-classic .gallery img{border-radius:50%;height:auto;aspect-ratio:3/4;border:6px double var(--accent)}
body.t-rustic .gallery img{background:#fff;padding:8px 8px 30px;border-radius:2px;box-shadow:0 10px 24px #0003;rotate:-2.5deg}
body.t-rustic .gallery img:nth-child(even){rotate:2.5deg}
/* gaya cerita */
body.t-rustic .timeline{border:0;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='80'%3E%3Cpath d='M10 0Q22 20 10 40T10 80' fill='none' stroke='%23b06a5e' stroke-width='2'/%3E%3C/svg%3E") left top/20px 80px repeat-y;padding-left:36px}
body.t-rustic .timeline .item::before{left:-32px}
body.t-floral .timeline{border:0;margin-inline:0;padding:0}body.t-floral .timeline .item{border-top:1px solid var(--accent);padding-top:14px}body.t-floral .timeline .item::before{display:none}
body.t-bohemian .timeline{border-left-style:dotted}body.t-bohemian .timeline .item::before{content:'✦';background:none;color:var(--accent);left:-29px;top:-2px}
body.t-luxury .timeline{border:0;text-align:center;margin-inline:0;padding:0}body.t-luxury .timeline .item::before{position:static;display:block;margin:0 auto 8px;width:1px;height:36px;border-radius:0}
.layer{position:absolute;left:0;width:100%;max-width:none!important;pointer-events:none;z-index:-1;transition:translate .4s ease-out}
.layer.depan{bottom:-12px}.layer.atas{top:-12px}
.kal{margin-top:14px}
</style>
<script>
window.addEventListener('load', function () {
    var cards = document.querySelectorAll('#event .card');
    @json($cal).forEach(function (e, i) {
        if (!cards[i]) return;
        var a = document.createElement('a');
        a.className = 'btn outline kal'; a.href = e.url; a.target = '_blank'; a.rel = 'noopener'; a.textContent = 'Simpan ke kalender';
        cards[i].appendChild(a);
    });
    var src = @json($bawaan);
    if (src && !document.getElementById('bgm')) {
        var au = new Audio(src), btn = document.createElement('button');
        au.id = 'bgm'; au.loop = true; btn.id = 'music-btn'; btn.className = 'music'; btn.textContent = '♪'; btn.setAttribute('aria-label', 'Putar musik');
        btn.onclick = function () { if (au.paused) { au.play(); btn.textContent = '❚❚'; } else { au.pause(); btn.textContent = '♪'; } };
        document.body.append(au, btn);
    }
    var hero = document.getElementById('hero'), layers = [];
    [[@json($layer('atas')), 'atas', 8], [@json($layer('depan')), 'depan', 18]].forEach(function (l) {
        if (!hero || !l[0]) return;
        var img = document.createElement('img'); img.src = l[0]; img.alt = ''; img.className = 'layer ' + l[1];
        hero.appendChild(img); layers.push([img, l[2]]);
    });
    if (!layers.length || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var px = 0;
    function geser() { layers.forEach(function (l) { l[0].style.translate = (px * l[1]) + 'px ' + (Math.min(scrollY, 600) * l[1] / 300) + 'px'; }); }
    addEventListener('pointermove', function (e) { px = e.clientX / innerWidth - .5; geser(); });
    addEventListener('deviceorientation', function (e) { if (e.gamma !== null) { px = Math.max(-.5, Math.min(.5, e.gamma / 40)); geser(); } });
    addEventListener('scroll', geser, {passive: true});
});
</script>
