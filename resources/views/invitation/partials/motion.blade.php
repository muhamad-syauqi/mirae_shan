@php
    // [bg, kartu isi, teks, aksen, latar sampul, kertas, teks sampul, warna nama, font nama, warna bunga, warna daun, aksen bawaan]
    $t = [
        'luxury'     => ['#f4ead9','#fffaf0','#4a3520','#8a6a3f','linear-gradient(115deg,#8b6840,#d9bd93 55%,#9c774c)','#f8efdd','#6b4f32','#5a3f25','Cormorant Garamond','','','#A98538'],
        'minimalist' => ['#fbf4e8','#fffdf8','#5a4632','#a9844f','linear-gradient(160deg,#f3e3c6,#d9bb8c)','#fffaf0','#7a5f41','#8a6736','Great Vibes','#fffdf6','#c9a86a','#4A3B35'],
        'classic'    => ['#1c1512','#2a201b','#f6e6d0','#d9a86c','radial-gradient(circle at 50% 45%,#6b4a35,#140e0c 70%)','#1d1513cc','#f3dfc4','#ffe9c7','Cormorant Garamond','','','#14291F'],
        'floral'     => ['#f4f4f2','#ffffff','#161616','#161616','#e9e9e7','#141414','#ffffff','#ffffff','Oswald','','#5d6f52','#9B3D52'],
        'bohemian'   => ['#0f2b25','#163a32','#f1e3bd','#d4af5a','linear-gradient(160deg,#efe0c6,#d8c29c)','#0f332b','#ecd99f','#e5c570','Great Vibes','','#d4af5a','#B5683F'],
        'rustic'     => ['#f8ece3','#fffaf6','#5c3f36','#b06a5e','linear-gradient(160deg,#8a6252,#5d4037)','#f6e9df','#6d4c41','#7b4b42','Cormorant Garamond','#e8a9a0','#8d9b6a','#C99A66'],
        'modern'     => ['#f7f5ec','#ffffff','#2f4a37','#9a7b2f','linear-gradient(160deg,#e9e7e0,#cfcabd)','#fbf9ef','#3d5a43','#96782c','Cormorant Garamond','#b8434a','#4d7350','#F26B5B'],
        'blue'       => ['#f8f1ea','#ffffff','#4a1f26','#8a2f3b','repeating-linear-gradient(45deg,#7b2632 0 8px,#8f3a45 8px 16px)','#e8e4dd','#f7ead0','#e6c67a','Cormorant Garamond','#c62f55','#4f6b45','#4A74B8'],
    ][$variant] ?? null;
    $rose = fn ($c) => 'url("data:image/svg+xml,'.rawurlencode("<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><g fill='$c' stroke='#0002'><circle cx='50' cy='24' r='22'/><circle cx='76' cy='43' r='22'/><circle cx='66' cy='73' r='22'/><circle cx='34' cy='73' r='22'/><circle cx='24' cy='43' r='22'/><circle cx='50' cy='50' r='24'/><path fill='none' d='M40 50a10 10 0 1 1 12 10a15 15 0 1 1 8-24'/></g></svg>").'")';
    $leaf = fn ($c) => 'url("data:image/svg+xml,'.rawurlencode("<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><g fill='$c'><path stroke='$c' d='M0 0Q50 40 90 90'/><path d='M20 16q20-18 32 0q-18 14-32 0M44 38q24-14 34 6q-22 12-34-6M16 20q-18 20 0 32q14-18 0-32M38 44q-14 24 6 34q12-22-6-34M70 70q22-4 24 16q-20 4-24-16'/></g></svg>").'")';
@endphp
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Oswald:wght@600&family=Cormorant+Garamond:wght@500;600&display=swap" rel="stylesheet">
<style>
.qr-box{background:#fff;padding:12px;border-radius:12px;display:inline-block;line-height:0}.qr-box svg{max-width:100%;height:auto}
.wrap{overflow:clip}.fx{position:fixed;pointer-events:none;z-index:5}
@if ($t)
body.t-{{ $variant }}{--bg:{{ $t[0] }};--surface:{{ $t[1] }};--ink:{{ $t[2] }};--muted:{{ $t[2] }}b3;@if (strcasecmp($accent, $t[11]) === 0)--accent:{{ $t[3] }};@endif}
body section:not(.hero),body .card{color:var(--ink)}
body .hero{min-height:100svh;padding:64px 9%;isolation:isolate;overflow:hidden;color:{{ $t[6] }};@if (! $bgUrl)background:{{ $t[4] }};@endif}
body .hero::before{content:'';position:absolute;z-index:-1;width:min(88%,420px);height:88%;top:6%;left:0;right:0;margin:0 auto;background:{{ $t[5] }};box-shadow:0 24px 50px #0006}
body .hero>*{max-width:min(100%,330px)}body .hero .eyebrow{color:inherit!important}
body .hero h1{font-family:'{{ $font === 'Playfair Display' ? $t[8] : $font }}',serif;color:{{ $t[7] }};font-size:clamp(40px,12vw,58px)}
@if ($t[10])body .hero::after{content:'';position:absolute;inset:0;pointer-events:none;background:
    @if ($t[9]){!! $rose($t[9]) !!} left -20px bottom -20px/150px no-repeat,{!! $rose($t[9]) !!} right -25px bottom 10px/120px no-repeat,{!! $rose($t[9]) !!} right 0 top -30px/100px no-repeat,@endif
    {!! $leaf($t[10]) !!} left 0 top 0/170px no-repeat,{!! $leaf($t[10]) !!} left 60px bottom 0/120px no-repeat;}@endif
@endif
/* sampul khas tiap thumbnail */
.t-luxury .hero::before{rotate:-3deg;outline:14px solid #e6d5b6}
.t-minimalist .hero::before{border:2px solid #c9a86a;outline:8px solid #fffaf0}
.t-minimalist .hero>:last-child::after{content:'A & S';display:grid;place-items:center;width:64px;height:64px;margin:22px auto 0;border-radius:50%;background:radial-gradient(#d8b777,#9d7a41);color:#fff6df;font:14px Georgia}
.t-classic .hero::before{border-radius:44px;border:2px solid #ffd9a0;box-shadow:0 0 30px #ffb96a,inset 0 0 40px #ffb96a66}
.t-floral .hero h1{text-transform:uppercase;writing-mode:vertical-rl;rotate:180deg;font-size:clamp(34px,6svh,54px);max-height:50svh;border-left:2px solid #fff;padding-left:12px}
.t-floral .hero .amp{margin:8px 0}
.t-bohemian .hero::before{border:1px solid #d4af5a}
.t-modern .hero::before{border-radius:200px 200px 6px 6px;border:10px solid #4d7350;outline:3px solid #b99a4a}
.t-blue .hero::before{background:#76252f;height:74%;border-radius:220px 220px 0 0}
.t-blue .hero{padding-bottom:150px}
.t-blue .hero>:first-child::before{content:'';display:block;width:170px;height:60px;margin:0 auto 14px;background:#e6c67a;clip-path:polygon(0 0,18% 55%,32% 22%,50% 60%,68% 22%,82% 55%,100% 0,88% 100%,12% 100%)}
/* isi */
.t-luxury .gallery{grid-template-columns:1fr}.t-luxury .gallery img{height:260px}.t-luxury .card{border-radius:2px}
.t-minimalist .card{border-radius:4px;outline:1px solid #c9a86a;outline-offset:5px}
.t-classic .card{border-radius:32px;box-shadow:0 0 22px #ffb96a55}.t-classic .gallery img{border-radius:28px}
.t-floral section:not(.hero){text-align:left}.t-floral .divider{margin-left:0;width:100%}.t-floral .card{border-radius:0;border:2px solid #161616}.t-floral .gallery img{filter:grayscale(1);border-radius:0}
.t-bohemian .card{border-radius:4px;outline:1px solid #d4af5a;outline-offset:6px}
.t-rustic .card{border-radius:40px 8px}.t-rustic .gallery img{border-radius:50% 50% 14px 14px}
.t-modern .card,.t-modern .gallery img{border-radius:120px 120px 8px 8px}.t-modern .card{padding-top:40px}
.t-blue .card{border-radius:28px 28px 4px 4px;border-top:5px solid var(--accent)}
/* countdown per tema */
.t-luxury .countdown{gap:0}.t-luxury .countdown div{background:none;border-width:0 0 0 1px;border-radius:0}.t-luxury .countdown div:first-child{border:0}
.t-minimalist .countdown div{background:none;border-width:1px 0;border-radius:0}
.t-classic .countdown div,.t-blue .countdown div{border-radius:50%;aspect-ratio:1;display:grid;place-content:center;padding:0;border-width:3px;border-style:double}
.t-floral .countdown,.t-modern .countdown{grid-template-columns:1fr 1fr}
.t-bohemian .countdown div{border-radius:99px 99px 8px 8px;padding:22px 0 12px}
.t-rustic .countdown div{border-style:dashed;border-radius:4px}
/* profil & galeri */
#about .card h3{font-size:30px!important}
.t-luxury #about .card{padding:36px 20px;border-width:3px;border-style:double}
.t-modern #about .card:last-child,.t-bohemian #about .card:last-child{margin-left:28px}.t-modern #about .card:first-child,.t-bohemian #about .card:first-child{margin-right:28px}
.gallery img{transition:scale .6s,filter .6s}.gallery img:hover{scale:1.04;filter:none}
.t-luxury .gallery{gap:20px}.t-luxury .gallery img{border:1px solid var(--accent);padding:8px}
.t-minimalist .gallery img:nth-child(3n+1),.t-modern .gallery img:nth-child(3n+1),.t-blue .gallery img:nth-child(3n+1){grid-column:1/-1;height:260px}
.t-bohemian .gallery img:nth-child(even){translate:0 24px}
.btn{transition:translate .25s,box-shadow .25s}.btn:hover{translate:0 -2px;box-shadow:0 8px 20px #0003}
@media (prefers-reduced-motion:reduce){}
/* acara, lokasi, RSVP, buku tamu */
#event .card h3,#location .card b{font-family:'{{ $font }}',Georgia,serif}
#location .card{display:grid;justify-items:center;gap:4px}
#rsvp form,#guestbook form{text-align:left}#rsvp form .btn,#guestbook form .btn{width:100%}
input:focus,select:focus,textarea:focus,.btn:focus-visible,.seal:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.wish{overflow-wrap:anywhere}
/* luxury: editorial, garis ganda */
.t-luxury h2{font-family:'{{ $font === 'Playfair Display' ? 'Cormorant Garamond' : $font }}',serif;font-size:38px!important;font-weight:500}
.t-luxury #event .card{border:3px double var(--accent);padding:34px 20px}
.t-luxury #location .card,.t-luxury .wish{border-width:1px 0;border-radius:0;background:none}
.t-luxury input,.t-luxury textarea,.t-luxury select{border-width:0 0 1px;border-radius:0;background:none}
.t-luxury .btn{border-radius:0;padding:13px 30px}
/* minimalist: rata kiri, tanpa kotak */
.t-minimalist section:not(.hero){text-align:left;padding:80px 32px}.t-minimalist .divider{margin-left:0;height:1px}
.t-minimalist #event .card,.t-minimalist #location .card{background:none;border-width:1px 0 0;outline:0;border-radius:0;padding:24px 0;justify-items:start}
/* classic: bingkai dalam */
.t-classic #event .card,.t-classic #rsvp form,.t-classic #guestbook form{box-shadow:inset 0 0 0 6px var(--surface),inset 0 0 0 7px var(--accent);padding:30px 24px}
/* floral: kelopak */
.t-floral .wish{border:2px solid #161616;padding:14px;margin-bottom:10px}
/* bohemian: lengkung */
.t-bohemian #event .card{border-radius:999px 999px 12px 12px;padding:64px 22px 28px}
.t-bohemian .wish{border:0;border-radius:24px 24px 24px 2px;background:var(--surface);padding:14px 18px;margin-bottom:12px}
/* rustic: kertas tempel */
.t-rustic #event .card{border:2px dashed var(--accent);rotate:-1deg}.t-rustic #event .card:nth-child(even){rotate:1deg}
.t-rustic .wish{background:var(--surface);border:0;border-radius:2px;padding:14px;margin-bottom:12px;box-shadow:3px 4px 0 #0000001f}
/* modern: asimetris */
.t-modern section:not(.hero){text-align:left}.t-modern .divider{margin-left:0;width:96px;height:6px}
.t-modern #event .card{border-radius:80px 0 0 0;border-width:0 0 0 8px;border-color:var(--accent)}.t-modern #event .card:nth-child(even){margin-left:32px}
.t-modern .timeline{border:0;padding:0;margin-left:0}.t-modern .timeline .item{border-top:2px solid var(--accent);padding-top:12px}.t-modern .timeline .item::before{display:none}
/* blue floral: kubah */
.t-blue #event .card,.t-blue #rsvp form{border-radius:180px 180px 12px 12px;padding-top:56px;border-top:5px double var(--accent)}
.t-blue .wish{border:1px solid var(--accent);border-radius:16px;padding:14px;margin-bottom:10px}
/* papan nama tamu di hero */
.t-luxury .hero>div:not(.eyebrow),.t-minimalist .hero>div:not(.eyebrow){border-width:1px 0!important;border-radius:0!important}
.t-classic .hero>div:not(.eyebrow),.t-bohemian .hero>div:not(.eyebrow),.t-blue .hero>div:not(.eyebrow){border-color:currentColor!important;border-radius:99px!important}
@media (min-width:600px) and (max-width:899px){.wrap{max-width:620px}.gallery{grid-template-columns:repeat(3,1fr)}.t-luxury .gallery{grid-template-columns:1fr 1fr}}
@media (max-width:360px){.countdown{grid-template-columns:1fr 1fr}section{padding-left:18px;padding-right:18px}}
/* komputer: sampul diam di kiri, isi bergulir di kanan */
@media (min-width:900px){
    body .wrap{max-width:none;display:grid;grid-template-columns:minmax(0,1fr) 520px;align-items:start}
    .wrap>*{grid-column:2}
    body .wrap>#hero{grid-column:1;grid-row:1/span 30;position:sticky;top:0;height:100vh;min-height:620px;margin:0;border-radius:0}
    body .hero::before{width:min(70%,460px)}
}
</style>
@php $slug = $invitation->template?->slug; $art = collect(['jpg', 'png', 'webp'])->map(fn ($e) => 'images/covers/'.$slug.'.'.$e)->first(fn ($f) => is_file(public_path($f))); @endphp
@if (! $bgUrl && $slug && $art)
<style>
/* sampul dari gambar asli: ornamen buatan kode dimatikan */
body .hero{background:url('{{ asset($art) }}') center/cover no-repeat}
body .hero::before,body .hero::after,body .hero>*::before,body .hero>:last-child::after{display:none}
/* ruang tulisan sesuai ornamen gambar */
body.t-modern .hero>*{max-width:min(56vw,270px)}
body.t-blue .hero{justify-content:flex-start;padding-top:12svh;padding-bottom:36svh}
body.t-blue .hero>*{max-width:min(62vw,290px)}body.t-blue .hero h1{font-size:clamp(34px,9vw,46px)}
@media (min-width:900px){body .hero{background:url('{{ asset($art) }}') center/contain no-repeat,{{ $t[4] ?? '#222' }}}}
</style>
@endif
@php $isi = 'images/covers/'.($invitation->template?->slug).'-isi.jpg'; @endphp
@if (is_file(public_path($isi)))
<style>body .wrap>section:not(.hero),body .wrap>footer{background:url('{{ asset($isi) }}') top center/100% auto repeat-y}</style>
@endif
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.gsap || !window.ScrollTrigger || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    gsap.registerPlugin(ScrollTrigger);
    var v = @json($variant);
    // [animasi hero, animasi isi, animasi galeri, hiasan melayang]
    var m = ({
        luxury:     [{scale:1.25, duration:1.8}, {y:60, duration:1.2}, {scale:1.3}, '✦'],
        minimalist: [{x:-60}, {x:-30}, {y:20}, ''],
        classic:    [{scale:.6, ease:'back.out(1.4)'}, {scale:.92}, {scale:0}, ''],
        floral:     [{y:50, rotation:-6}, {y:40, rotation:2}, {rotation:12, scale:.6}, '🌸'],
        modern:     [{x:200, skewX:-20, ease:'power4.out'}, {x:80}, {x:-120}, ''],
        bohemian:   [{y:-80, ease:'bounce.out'}, {rotation:-4, y:30}, {y:-60, rotation:15}, '🍂'],
        rustic:     [{rotationX:90, transformOrigin:'top'}, {rotationY:45}, {x:150}, '🌿'],
        blue:       [{scale:1.4, filter:'blur(12px)'}, {y:30, filter:'blur(8px)'}, {filter:'blur(10px)', scale:.85}, '❄']
    })[v] || [{y:40}, {y:40}, {y:30}, ''];
    function from(el, extra, opt) { return gsap.from(el, Object.assign({autoAlpha:0, duration:.9, clearProps:'transform,opacity,visibility,filter'}, extra, opt)); }
    function at(el, start) { return {trigger:el, start:start || 'top 82%', once:true}; }
    // hero menunggu sampul dibuka
    var intro = from('#hero > :not(.orn)', m[0], {stagger:.22, paused:!!document.querySelector('#gate:not(.open)')});
    document.addEventListener('undangan:buka', function () { intro.delay(1.3).restart(true); });
    // judul muncul kata demi kata
    gsap.utils.toArray('.wrap section:not(#hero) h2').forEach(function (h) {
        var words = h.textContent.trim().split(/\s+/);
        h.textContent = '';
        words.forEach(function (w) {
            var e = document.createElement('span'); e.textContent = w; e.style.display = 'inline-block';
            h.append(e, ' ');
        });
        from(h.children, {yPercent:60, rotation:v === 'modern' ? 6 : 0}, {stagger:.1, scrollTrigger:at(h)});
    });
    gsap.utils.toArray('.wrap section:not(#hero)').forEach(function (s) {
        var items = s.querySelectorAll(':scope > :not(.orn):not(h2):not(.gallery):not(.timeline)');
        if (items.length) from(items, m[1], {stagger:.12, scrollTrigger:at(s)});
    });
    // lini masa: tiap cerita masuk bergantian
    gsap.utils.toArray('.timeline .item').forEach(function (it) { from(it, {x:-24}, {scrollTrigger:at(it, 'top 85%')}); });
    // foto tersingkap dengan clip-path, lalu parallax halus di dalam bingkai
    var clip = ({luxury:'inset(0 50% 0 50%)', classic:'circle(0% at 50% 50%)', rustic:'inset(100% 0 0 0)', modern:'inset(0 100% 0 0)', floral:'ellipse(0% 0% at 50% 100%)'})[v] || 'inset(0 0 100% 0)';
    var full = clip.indexOf('circle') === 0 ? 'circle(75% at 50% 50%)' : clip.indexOf('ellipse') === 0 ? 'ellipse(150% 150% at 50% 100%)' : 'inset(0% 0% 0% 0%)';
    gsap.utils.toArray('.gallery img').forEach(function (img) {
        gsap.fromTo(img, {clipPath:clip}, {clipPath:full, duration:1.3, ease:'power3.inOut', clearProps:'clipPath', scrollTrigger:at(img, 'top 88%')});
        if (v !== 'minimalist') gsap.fromTo(img, {objectPosition:'50% 30%'}, {objectPosition:'50% 70%', ease:'none', scrollTrigger:{trigger:img, scrub:true}});
    });
    // penutup sinematik
    if (document.getElementById('closing')) gsap.from('#closing', {scale:.9, autoAlpha:.2, ease:'none', scrollTrigger:{trigger:'#closing', start:'top 95%', end:'top 45%', scrub:true}});
    // angka detik berdenyut
    var sec = document.querySelector('#countdown div:last-child b');
    if (sec) new MutationObserver(function () { gsap.fromTo(sec, {y:-6, opacity:.4}, {y:0, opacity:1, duration:.4}); }).observe(sec, {childList:true});
    for (var i = 0; m[3] && i < 14; i++) {
        var p = document.createElement('span');
        p.className = 'fx'; p.textContent = m[3]; p.setAttribute('aria-hidden', 'true');
        p.style.cssText = 'top:-30px;left:' + Math.random()*100 + 'vw;color:var(--accent);font-size:' + (10 + Math.random()*12) + 'px';
        document.body.appendChild(p);
        gsap.to(p, {y:innerHeight + 60, x:'random(-80,80)', rotation:360, duration:'random(8,15)', delay:Math.random()*8, repeat:-1, ease:'none'});
    }
    addEventListener('load', function () { ScrollTrigger.refresh(); });
});
</script>