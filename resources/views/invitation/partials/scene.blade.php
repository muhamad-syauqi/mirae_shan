{{-- Suasana khas tiap template: cara membuka sampul, partikel, dan gerak hiasan --}}
<style>
span.fx{display:none}
.scene{position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:5}
.t-minimalist .orn i,.t-modern .orn i{display:none}
@media (prefers-reduced-motion:no-preference){
/* luxury: tutup amplop terangkat 3D */
.t-luxury .gate.open .f-t{transform-origin:top;transform:perspective(900px) rotateX(105deg)}
/* minimalist: selembar kertas naik */
.t-minimalist .gate :is(.f-t,.f-l,.f-r){display:none}.t-minimalist .gate .f-b{clip-path:none;background:var(--surface);filter:none}
.t-minimalist .gate.open .f-b{transform:translateY(-100%)}.t-minimalist .seal{background:var(--accent);box-shadow:none;width:88px;height:88px}
/* classic: tirai beludru */
.t-classic .gate :is(.f-t,.f-b){display:none}
.t-classic .gate :is(.f-l,.f-r){clip-path:inset(0 49.8% 0 0);background:repeating-linear-gradient(90deg,#3a0d12 0,#7a1f2a 24px,#3a0d12 48px);filter:none;transform-origin:left;transition-duration:1.6s}
.t-classic .gate .f-r{clip-path:inset(0 0 0 49.8%);transform-origin:right}.t-classic .gate .info{color:#ffe9c7}
.t-classic .gate.open :is(.f-l,.f-r){transform:scaleX(.12)}
/* floral: lingkaran mekar */
.t-floral .gate :is(.f-b,.f-l,.f-r){display:none}.t-floral .gate .f-t{clip-path:circle(150% at 50% 50%);filter:none;transition:clip-path 1.5s .6s ease-in-out}
.t-floral .gate.open .f-t{transform:none;clip-path:circle(0 at 50% 50%)}.t-floral .seal{border-radius:50% 8px}
/* modern: empat bilah berselang-seling */
.t-modern .gate .flap{background:#111;filter:none;transition-duration:1s}.t-modern .gate .info{color:#fff}
.t-modern .gate .f-l{clip-path:inset(0 74.8% 0 0)}.t-modern .gate .f-t{clip-path:inset(0 49.8% 0 25%);transition-delay:.8s}
.t-modern .gate .f-b{clip-path:inset(0 24.8% 0 50%);transition-delay:.9s}.t-modern .gate .f-r{clip-path:inset(0 0 0 75%);transition-delay:1s}
.t-modern .gate.open :is(.f-l,.f-b){transform:translateY(-100%)}.t-modern .gate.open :is(.f-t,.f-r){transform:translateY(100%)}
.t-modern .seal{border-radius:0}
/* bohemian: dua daun pintu berayun */
.t-bohemian .gate :is(.f-t,.f-b){display:none}.t-bohemian .gate .f-l{clip-path:inset(0 49.8% 0 0);transform-origin:left}
.t-bohemian .gate .f-r{clip-path:inset(0 0 0 49.8%);transform-origin:right}
.t-bohemian .gate.open .f-l{transform:perspective(1200px) rotateY(-95deg)}.t-bohemian .gate.open .f-r{transform:perspective(1200px) rotateY(95deg)}
.t-bohemian .seal{border-radius:56px 56px 8px 8px}
/* rustic: kertas lepas dan jatuh berayun */
.t-rustic .gate :is(.f-b,.f-l,.f-r){display:none}.t-rustic .gate .f-t{clip-path:none;transform-origin:8% 4%;filter:none}
.t-rustic .gate.open .f-t{transform:translateY(110%) rotate(28deg)}
/* blue: terbelah diagonal */
.t-blue .gate :is(.f-t,.f-b){display:none}.t-blue .gate .f-l{clip-path:polygon(0 0,100% 0,0 100%)}.t-blue .gate .f-r{clip-path:polygon(100% 0,100% 100%,0 100%)}
.t-blue .gate.open .f-l{transform:translate(-100%,-100%)}.t-blue .gate.open .f-r{transform:translate(100%,100%)}
.t-blue .seal{rotate:45deg;border-radius:18px}
/* gerak hiasan */
.t-classic .orn img{animation:nyala 3s ease-in-out infinite alternate}@keyframes nyala{to{filter:drop-shadow(0 0 10px #ffb96a)}}
.t-floral .orn img{transform-origin:center;animation:mekar 7s ease-in-out infinite alternate}@keyframes mekar{to{scale:1.15;rotate:14deg}}
.t-bohemian .orn img{transform-origin:50% 0;animation:gantung 4s ease-in-out infinite alternate}@keyframes gantung{from{rotate:-10deg}to{rotate:10deg}}
.t-rustic .orn img{animation:angin 3.5s ease-in-out infinite}@keyframes angin{40%{rotate:11deg;translate:8px 0}55%{rotate:2deg}70%{rotate:8deg}}
.t-blue .orn img{animation:apung 6s ease-in-out infinite alternate}@keyframes apung{to{translate:0 -16px}}
}
</style>
<script>
(function () {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var v = @json($variant), c = document.createElement('canvas'), x = c.getContext('2d'), W, H;
    c.className = 'scene'; c.setAttribute('aria-hidden', 'true'); document.body.appendChild(c);
    function size() { W = c.width = innerWidth; H = c.height = innerHeight; }
    size(); addEventListener('resize', size);
    function oval(rx, ry) { x.beginPath(); x.ellipse(0, 0, rx, ry, 0, 0, 7); x.fill(); }
    // [jumlah, warna, kecepatan x, kecepatan y, gambar(p, t)]
    var k = {
        luxury: [45, '#c9a24a', 0, -.3, function (p, t) { x.globalAlpha = Math.abs(Math.sin(t + p.a)); oval(p.s / 5, p.s / 5); }],
        minimalist: [9, '#a9844f', .08, -.12, function (p, t) { x.globalAlpha = .3; x.beginPath(); x.arc(0, 0, p.s * 2 + Math.sin(t / 2 + p.a) * 6, 0, 7); x.stroke(); }],
        classic: [22, '#ffc56e', 0, 0, function (p, t) { p.x += Math.sin(t + p.a) * .6; p.y += Math.cos(t * .7 + p.a) * .5; x.shadowBlur = 14; x.shadowColor = '#ffb040'; x.globalAlpha = .5 + Math.sin(t * 3 + p.a) * .4; oval(2.5, 2.5); }],
        floral: [24, '#e59aae', .3, .8, function (p, t) { p.x += Math.sin(t + p.a); x.rotate(t + p.a); x.scale(1, Math.abs(Math.cos(t + p.a)) + .2); oval(p.s / 2, p.s); }],
        modern: [30, '#b59a5b', 0, 1.6, function (p, t) { x.rotate(t * 2 + p.a); x.scale(Math.cos(t * 3 + p.a), 1); x.fillRect(-3, -p.s / 2, 6, p.s); }],
        bohemian: [6, '#8a4a2c', 1.3, -.1, function (p, t) { var f = Math.sin(t * 6 + p.a) * p.s / 2; x.lineWidth = 2; x.beginPath(); x.moveTo(-p.s, -f); x.quadraticCurveTo(-p.s / 2, -4, 0, 0); x.quadraticCurveTo(p.s / 2, -4, p.s, -f); x.stroke(); }],
        rustic: [18, '#7d8a45', 1.4, .9, function (p, t) { p.y += Math.sin(t * 2 + p.a) * 1.2; x.rotate(t * 1.5 + p.a); x.beginPath(); x.moveTo(-p.s, 0); x.quadraticCurveTo(0, -p.s, p.s, 0); x.quadraticCurveTo(0, p.s, -p.s, 0); x.fill(); }],
        blue: [7, '#5f86c4', .5, -.45, function (p, t) { p.x += Math.sin(t * 2 + p.a) * .8; x.scale(Math.abs(Math.sin(t * 7 + p.a)) * .8 + .2, 1); [-1, 1].forEach(function (d) { x.beginPath(); x.ellipse(d * p.s * .6, -3, p.s * .6, p.s * .45, d * -.5, 0, 7); x.ellipse(d * p.s * .4, 5, p.s * .4, p.s * .3, d * .5, 0, 7); x.fill(); }); }]
    }[v];
    if (!k) return;
    var list = [];
    var n = (navigator.hardwareConcurrency || 4) <= 4 ? Math.ceil(k[0] / 2) : k[0];
    for (var i = 0; i < n; i++) list.push({x: Math.random() * W, y: Math.random() * H, s: 6 + Math.random() * 8, a: Math.random() * 6.3, r: .5 + Math.random()});
    (function draw(ms) {
        var t = (ms || 0) / 1000;
        x.clearRect(0, 0, W, H);
        list.forEach(function (p) {
            p.x = (p.x + k[2] * p.r + W + 40) % (W + 40); p.y = (p.y + k[3] * p.r + H + 40) % (H + 40);
            x.save(); x.translate(p.x - 20, p.y - 20); x.fillStyle = x.strokeStyle = k[1]; x.globalAlpha = .75; k[4](p, t); x.restore();
        });
        requestAnimationFrame(draw);
    })();
})();
</script>

@include('invitation.partials.extra')
