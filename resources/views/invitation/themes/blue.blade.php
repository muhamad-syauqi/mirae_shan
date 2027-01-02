<style>
@unless (isset($theme['palette']))body.t-blue{--bg:#f5f1e8;--surface:#fffdf8;--ink:#14284b;--muted:#14284bb3}@endunless
body.t-blue #about,body.t-blue #gallery,body.t-blue #closing{background:#14284b;--ink:#f5f1e8;--surface:#1f3761;--muted:#c9d8ee;--accent:#d9bd82;color:var(--ink)}
body.t-blue #event{background:#cfdcef}
body.t-blue .duo{display:flex;justify-content:center}body.t-blue .duo img{width:240px;height:320px;border-radius:999px 999px 0 0;border:2px solid var(--accent);padding:8px}body.t-blue .duo img+img{display:none}
body.t-blue .gallery{gap:14px}body.t-blue .gallery img{height:230px;border-radius:999px 999px 8px 8px;border:1px solid var(--accent);padding:5px}body.t-blue .gallery img:nth-child(3n+1){height:380px}
body.t-blue #about .btn,body.t-blue #closing .btn{color:#14284b}
</style>
