<style>
.duo{display:none;margin-top:28px}.duo img{object-fit:cover;max-width:100%}.gallery img{cursor:zoom-in}
#lb{border:0;padding:0;background:none;max-width:94vw;max-height:92vh}#lb::backdrop{background:#000d}
#lb img{display:block;max-width:94vw;max-height:88vh;animation:lbIn .45s ease}@keyframes lbIn{from{opacity:0;transform:scale(.92)}}
@media (prefers-reduced-motion:reduce){#lb img{animation:none}}
</style>
<dialog id="lb" aria-label="Foto diperbesar"><img alt=""></dialog>
<script>
(function () {
    var box = document.getElementById('lb'), view = box.querySelector('img');
    if (!box.showModal) return;
    var list = Array.from(document.querySelectorAll('.gallery img')), i = 0;
    function show(n) { i = (n + list.length) % list.length; view.src = list[i].src; if (!box.open) box.showModal(); }
    list.forEach(function (img, n) {
        img.tabIndex = 0;
        img.addEventListener('click', function () { show(n); });
        img.addEventListener('keydown', function (e) { if (e.key === 'Enter') show(n); });
    });
    var x = 0;
    box.addEventListener('pointerdown', function (e) { x = e.clientX; });
    box.addEventListener('pointerup', function (e) { var d = e.clientX - x; if (Math.abs(d) > 40) show(i + (d < 0 ? 1 : -1)); else box.close(); });
    box.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') show(i + 1); if (e.key === 'ArrowLeft') show(i - 1); });
})();
</script>
