@php
    // PNG sendiri dipakai bila ada: public/images/ornaments/{slug}/daun.png dan bunga.png
    $orn = fn ($n) => is_file(public_path($f = 'images/ornaments/'.$invitation->template?->slug.'/'.$n.'.png')) ? asset($f) : null;
@endphp
<style>
.wrap>section:not(.hero){position:relative;isolation:isolate;overflow:clip}
.wrap section>.orn{position:absolute!important;inset:0;max-width:none!important;margin:0!important;padding:0!important;border:0!important;pointer-events:none;z-index:-1}
.orn i{position:absolute;width:var(--w);transition:translate 1.6s cubic-bezier(.2,.8,.2,1) var(--d),opacity 1.2s var(--d);opacity:0;translate:var(--from) 40px}
.orn.in i{opacity:var(--o);translate:0 0}
.orn img{display:block;width:100%;transform-origin:0 100%;animation:ayun 5s ease-in-out infinite alternate;animation-delay:var(--d)}
@keyframes ayun{from{rotate:-5deg}to{rotate:7deg;scale:1.04}}
.orn b{position:absolute;width:5px;height:5px;border-radius:50%;background:#ffe7a3;box-shadow:0 0 8px 2px #ffd76a;animation:kilau 4s ease-in-out infinite;opacity:0}
@keyframes kilau{50%{opacity:1;translate:0 -28px}}
@media (prefers-reduced-motion:reduce){.orn i{transition:none;opacity:var(--o);translate:0 0}.orn img{animation:none}.orn b{display:none}}
</style>
<script>
(function () {
    // [warna daun, warna bunga]
    var c = ({luxury:['#8d7b45','#e9d7ae'], minimalist:['#b9ad93','#efe6d6'], classic:['#77724a','#8e2f3c'], floral:['#7f9474','#dd9aa8'],
        bohemian:['#6f7040','#c0673f'], rustic:['#66713f','#c99a66'], modern:['#2f2f2f','#b59a5b'], blue:['#3f5f8f','#a9c2e6']})[@json($variant)] || ['#77845a','#d9a0a0'];
    function svg(body) { return 'data:image/svg+xml,' + encodeURIComponent("<svg xmlns='http://www.w3.org/2000/svg' viewBox='-15 -30 260 245'>" + body + '</svg>'); }
    var daun = "<path d='M5 195Q70 130 180 30' fill='none' stroke='" + c[0] + "' stroke-width='3'/>";
    for (var k = 1; k < 9; k++) {
        var x = 5 + k * 20, y = 195 - k * 19;
        [-80, 5].forEach(function (r) { daun += "<path transform='translate(" + x + ' ' + y + ') rotate(' + r + ")' d='M0 0Q22-17 52 0Q22 17 0 0' fill='" + c[0] + "' opacity='" + (r < 0 ? 1 : .75) + "'/>"; });
    }
    var bunga = '';
    for (var p = 0; p < 16; p++) bunga += "<ellipse cx='100' cy='" + (p < 8 ? 52 : 70) + "' rx='" + (p < 8 ? 25 : 18) + "' ry='" + (p < 8 ? 46 : 31) + "' fill='" + c[1] + "' stroke='#fff8' stroke-width='2' transform='rotate(" + (p * 45 + (p < 8 ? 0 : 22)) + " 100 100)'/>";
    bunga += "<circle cx='100' cy='100' r='20' fill='#d8b45a'/>";
    var leaf = @json($orn('daun')) || svg(daun), flower = @json($orn('bunga')) || svg(bunga);
    function item(src, pos, w, d, from, flip, o) {
        return '<i style="' + pos + ';--w:' + w + 'px;--d:' + d + 's;--from:' + from + 'px;--o:' + o + (flip ? ';scale:' + flip : '') + '"><img alt="" src="' + src + '"></i>';
    }
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.querySelector('.orn').classList.add('in'); io.unobserve(e.target); } }); }, {threshold: .15});
    var list = document.querySelectorAll('.wrap > section');
    list.forEach(function (s, n) {
        var box = document.createElement('div'), hero = s.id === 'hero', h = '';
        box.className = 'orn'; box.setAttribute('aria-hidden', 'true');
        if (hero) {
            h = item(leaf, 'left:-50px;bottom:-20px', 230, .1, -160, '', 1) + item(leaf, 'right:-50px;bottom:-20px', 230, .3, 160, '-1 1', 1)
              + item(leaf, 'left:-40px;top:-30px', 170, .5, -120, '1 -1', 1) + item(leaf, 'right:-40px;top:-30px', 170, .7, 120, '-1 -1', 1)
              + item(flower, 'left:-20px;bottom:10px', 120, .8, -100, '', 1) + item(flower, 'right:-10px;bottom:40px', 90, 1, 100, '', 1) + item(flower, 'left:60px;bottom:-25px', 70, 1.2, 0, '', 1);
            for (var j = 0; j < 22; j++) h += '<b style="left:' + Math.random() * 100 + '%;top:' + Math.random() * 100 + '%;animation-delay:' + Math.random() * 4 + 's"></b>';
        } else {
            var r = n % 2;
            h = item(leaf, (r ? 'right' : 'left') + ':-55px;top:-25px', 150, .1, r ? 100 : -100, r ? '-1 -1' : '1 -1', .7)
              + item(leaf, (r ? 'left' : 'right') + ':-60px;bottom:-30px', 160, .3, r ? -100 : 100, r ? '' : '-1 1', .6)
              + item(flower, (r ? 'left' : 'right') + ':-22px;bottom:12px', 64, .6, r ? -60 : 60, '', .85);
        }
        box.innerHTML = h;
        s.insertBefore(box, s.children[1] || null);
        if (hero && document.getElementById('gate')) document.addEventListener('undangan:buka', function () { setTimeout(function () { box.classList.add('in'); }, 1100); });
        else io.observe(s);
    });
})();
</script>
