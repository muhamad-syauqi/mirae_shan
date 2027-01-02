<style>
@unless (isset($theme['palette']))body.t-classic{--bg:#f8f1e2;--surface:#fffaf0;--ink:#5a1f2a;--muted:#5a1f2ab3}@endunless
body.t-classic section:not(.hero){margin:14px;border:1px solid var(--accent);outline:4px double var(--accent);outline-offset:3px}
body.t-classic h2::after{content:'❦';display:block;color:var(--accent);font-size:20px}body.t-classic .divider{display:none}
body.t-classic .duo{display:flex;justify-content:center}body.t-classic .duo img{width:200px;height:260px;border-radius:50%;border:4px double var(--accent);padding:6px}body.t-classic .duo img+img{display:none}
body.t-classic #about .card{background:none;border:0;box-shadow:none}
body.t-classic .gallery img{border-radius:999px 999px 4px 4px;height:230px;border:3px double var(--accent);padding:4px}
</style>
