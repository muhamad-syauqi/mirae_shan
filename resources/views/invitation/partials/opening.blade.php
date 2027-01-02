<style>
.locked{overflow:hidden}.gate{position:fixed;inset:0;z-index:50;overflow:hidden;color:var(--ink);text-align:center}.gate[hidden]{display:none}
.flap{position:absolute;inset:0;transition:transform 1.5s cubic-bezier(.7,0,.2,1) .7s;background:radial-gradient(circle at 20px 20px,#ffffff30 0 6px,#0000 7px) 0 0/40px 40px,color-mix(in srgb,var(--surface) 82%,var(--accent))}
.f-t{clip-path:polygon(0 0,100% 0,50% 52%);z-index:3;filter:brightness(1.05)}.f-b{clip-path:polygon(0 100%,100% 100%,50% 48%);z-index:2;filter:brightness(.95)}
.f-l{clip-path:polygon(0 0,51% 50%,0 100%);filter:brightness(.9)}.f-r{clip-path:polygon(100% 0,49% 50%,100% 100%);filter:brightness(.9)}
.info{position:absolute;left:0;right:0;z-index:4;padding:0 24px;transition:opacity .4s}.info.top{top:9%}.info.bot{bottom:9%}.gate h2{font-size:clamp(32px,9vw,46px)}
.seal{position:absolute;z-index:5;left:50%;top:50%;translate:-50% -50%;width:112px;height:112px;border-radius:50%;border:0;cursor:pointer;color:#fff;font:600 24px Georgia,serif;background:radial-gradient(circle at 35% 30%,color-mix(in srgb,var(--accent) 60%,#fff),var(--accent) 60%,color-mix(in srgb,var(--accent) 70%,#000));box-shadow:0 8px 20px #0006,inset 0 0 0 8px #ffffff26;animation:pulse 2s ease-in-out infinite}
@keyframes pulse{50%{scale:1.07}}
.gate.open{pointer-events:none}.gate.open .info{opacity:0}.gate.open .seal{animation:fly 1.1s ease-in forwards}
@keyframes fly{40%{scale:1.6}to{scale:2.2;translate:-50% -70vh;opacity:0}}
.gate.open .f-t{transform:translateY(-100%)}.gate.open .f-b{transform:translateY(100%)}.gate.open .f-l{transform:translateX(-100%)}.gate.open .f-r{transform:translateX(100%)}
@media (prefers-reduced-motion:reduce){.flap{transition:none}.seal,.gate.open .seal{animation:none}}
</style>
<div id="gate" class="gate" role="dialog" aria-modal="true" aria-label="Sampul undangan" hidden>
    <i class="flap f-l"></i><i class="flap f-r"></i><i class="flap f-b"></i><i class="flap f-t"></i>
    <div class="info top"><p>{{ $config['hero']['title'] }}</p><h2>{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</h2></div>
    <button type="button" class="seal" aria-label="Buka Undangan">{{ mb_substr($invitation->groom_name, 0, 1) }}&amp;{{ mb_substr($invitation->bride_name, 0, 1) }}</button>
    <div class="info bot">@if ($guest)<p>Kepada Yth.<br><b>{{ $guest->name }}</b></p>@endif<p>Ketuk segel untuk membuka</p></div>
</div>
<script>
(function () {
    var g = document.getElementById('gate'), key = 'buka:' + location.pathname;
    var seen = false; try { seen = {{ $preview ? 'true' : 'false' }} && sessionStorage.getItem(key); } catch (e) {}
    // lewati setelah kirim RSVP/ucapan, dan saat editor memuat ulang pratinjau
    if (seen || location.hash) return g.remove();
    g.hidden = false;
    document.documentElement.classList.add('locked');
    var btn = g.querySelector('button'); btn.focus({preventScroll: true});
    btn.addEventListener('click', function () {
        try { sessionStorage.setItem(key, 1); } catch (e) {}
        var a = document.getElementById('bgm'), m = document.getElementById('music-btn');
        if (a && m && a.paused) m.click();
        g.classList.add('open');
        document.documentElement.classList.remove('locked');
        document.dispatchEvent(new Event('undangan:buka'));
        setTimeout(function () { g.remove(); }, 2400);
    }, {once: true});
})();
</script>
