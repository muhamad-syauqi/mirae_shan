@php
  $fonts = [
    'serif'  => ["'Playfair Display',Georgia,serif", 'Playfair+Display:wght@400;600'],
    'script' => ["'Great Vibes','Brush Script MT',cursive", 'Great+Vibes'],
    'sans'   => ["Inter,system-ui,sans-serif", 'Inter:wght@500;700'],
  ];
  [$nameFont, $gf] = $fonts[$inv->font] ?? $fonts['serif'];
  $date = $inv->event_date ? $inv->event_date->locale('id')->translatedFormat('l, d F Y') : null;
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@if($guest)<meta name="robots" content="noindex">@endif
<title>Undangan {{ $inv->groom }} &amp; {{ $inv->bride }}</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ $gf }}&family=Inter:wght@400;600&display=swap">
<style>
  :root {
    --p: {{ $inv->primary_color }};
    --a: {{ $inv->accent_color }};
  }

  * { box-sizing: border-box; }

  body {
    margin: 0;
    font-family: Inter, system-ui, sans-serif;
    color: #2b2326;
    background: #faf7f5;
    line-height: 1.6;
  }

  section {
    max-width: 560px;
    margin: 0 auto;
    padding: 44px 24px;
    text-align: center;
  }

  .cover {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-height: 100vh;
    max-width: none;
    color: #fff;
    background: linear-gradient(160deg, var(--p), color-mix(in srgb, var(--p) 55%, #000));
  }

  .cover .in {
    max-width: 560px;
    margin: 0 auto;
  }

  .small {
    font-size: .78rem;
    letter-spacing: .25em;
    text-transform: uppercase;
    opacity: .85;
  }

  .names {
    margin: 14px 0;
    font-family: {!! $nameFont !!};
    font-size: clamp(2.4rem, 11vw, 3.6rem);
    line-height: 1.15;
  }

  .amp { color: var(--a); }

  .to {
    margin-top: 30px;
    padding: 16px;
    border: 1px solid rgba(255, 255, 255, .45);
    border-radius: 14px;
  }

  .to b {
    display: block;
    margin-top: 4px;
    font-size: 1.3rem;
  }

  .tag {
    display: inline-block;
    margin-top: 8px;
    padding: 3px 14px;
    border-radius: 99px;
    background: var(--a);
    color: #fff;
    font-size: .8rem;
    font-weight: 600;
  }

  h2 {
    margin: 0 0 12px;
    font-family: {!! $nameFont !!};
    font-size: 1.8rem;
    color: var(--p);
  }

  .ev {
    padding: 22px;
    background: #fff;
    border: 1px solid #e6dfdb;
    border-radius: 16px;
  }

  .btn {
    display: inline-block;
    margin-top: 14px;
    padding: 10px 20px;
    border-radius: 99px;
    background: var(--p);
    color: #fff;
    font-weight: 600;
    text-decoration: none;
  }

  .pass {
    padding: 22px;
    background: #fff;
    border: 2px dashed var(--a);
    border-radius: 18px;
  }

  .pass img {
    width: 240px;
    max-width: 100%;
    image-rendering: pixelated;
  }

  .code {
    font-size: 1.2rem;
    font-weight: 700;
    letter-spacing: .12em;
    color: var(--a);
  }

  .muted {
    font-size: .9rem;
    color: #7a6f72;
  }

  form.rsvp {
    padding: 20px;
    text-align: left;
    background: #fff;
    border: 1px solid #e6dfdb;
    border-radius: 16px;
  }

  form.rsvp label {
    display: block;
    margin-top: 10px;
    font-size: .85rem;
    color: #7a6f72;
  }

  form.rsvp input[type=text],
  form.rsvp input[type=number],
  form.rsvp textarea {
    width: 100%;
    margin-top: 4px;
    padding: 10px 12px;
    font: inherit;
    border: 1px solid #d6cdc9;
    border-radius: 10px;
  }

  form.rsvp .opt {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 6px;
    color: #2b2326;
  }

  form.rsvp button {
    margin-top: 14px;
    padding: 10px 22px;
    font: inherit;
    font-weight: 600;
    color: #fff;
    background: var(--p);
    border: 0;
    border-radius: 99px;
    cursor: pointer;
  }

  .flash {
    max-width: 520px;
    margin: 12px auto 0;
    padding: 10px 14px;
    border-radius: 10px;
    background: #e8f1e0;
    color: #2f4a1a;
  }

  .wish {
    margin-top: 10px;
    padding: 12px 14px;
    text-align: left;
    background: #fff;
    border: 1px solid #e6dfdb;
    border-radius: 12px;
  }

  .wish b { color: var(--p); }
</style>
</head>
<body>
<section class="cover" @if($inv->coverUrl()) style="background-image:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.6)),url('{{ $inv->coverUrl() }}');background-size:cover;background-position:center" @endif>
  <div class="in">
    <div class="small">The Wedding of</div>
    <div class="names">{{ $inv->groom }} <span class="amp">&amp;</span> {{ $inv->bride }}</div>
    @if($date)<div>{{ $date }}</div>@endif
    @if($displayName)
      <div class="to">
        <div class="small">Kepada Yth.</div>
        <b>{{ $displayName }}</b>
        @if($guest)<span class="tag">{{ $guest->category }}</span>@endif
      </div>
    @endif
  </div>
</section>

@if($inv->opening)
<section><p>{{ $inv->opening }}</p></section>
@endif

<section>
  <h2>Acara</h2>
  <div class="ev">
    @if($date)<div><b>{{ $date }}</b></div>@endif
    @if($inv->event_time)<div>{{ $inv->event_time }}</div>@endif
    @if($inv->venue)<div style="margin-top:10px"><b>{{ $inv->venue }}</b></div>@endif
    @if($inv->address)<div class="muted">{{ $inv->address }}</div>@endif
    @if($inv->maps_url)<a class="btn" href="{{ $inv->maps_url }}" target="_blank" rel="noopener">Buka peta</a>@endif
  </div>
</section>

@if($guest)
<section>
  <h2>QR Masuk</h2>
  <div class="pass">
    <div id="qr"></div>
    <div class="code">{{ $guest->code }}</div>
    @if($guest->table_no)<div class="muted">Meja {{ $guest->table_no }}</div>@endif
    <p class="muted" style="margin-bottom:0">Tunjukkan QR ini kepada petugas di pintu masuk.</p>
  </div>
</section>
@endif

<section id="ucapan">
  <h2>Konfirmasi Kehadiran</h2>
  @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="flash" style="background:#fde8e8;color:#8a1c1c">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <form class="rsvp" method="post" action="{{ route('invitation.rsvp', $inv->slug) }}">
    @csrf
    @if($guest)<input type="hidden" name="kode" value="{{ $guest->code }}">@endif
    <label>Nama<input type="text" name="name" value="{{ old('name', $displayName ?? '') }}" required maxlength="80"></label>
    <label>Apakah Anda akan hadir?</label>
    <div class="opt">
      <label style="margin:0"><input type="radio" name="attendance" value="hadir" @checked(old('attendance','hadir')==='hadir')> Hadir</label>
      <label style="margin:0"><input type="radio" name="attendance" value="ragu" @checked(old('attendance')==='ragu')> Belum pasti</label>
      <label style="margin:0"><input type="radio" name="attendance" value="tidak" @checked(old('attendance')==='tidak')> Tidak hadir</label>
    </div>
    <label>Jumlah tamu<input type="number" name="pax" min="1" max="10" value="{{ old('pax', 1) }}"></label>
    <label>Ucapan &amp; doa<textarea name="message" maxlength="500">{{ old('message') }}</textarea></label>
    <button>Kirim</button>
  </form>
  @foreach($wishes as $w)
    <div class="wish"><b>{{ $w->name }}</b><div>{{ $w->message }}</div></div>
  @endforeach
</section>

@if($inv->message)
<section><p>{{ $inv->message }}</p><div class="names" style="font-size:2.2rem">{{ $inv->groom }} <span class="amp">&amp;</span> {{ $inv->bride }}</div></section>
@endif

@if($qrText)
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
<script>
  var q = qrcode(0, 'M');
  q.addData(@json($qrText));
  q.make();
  document.getElementById('qr').innerHTML = q.createImgTag(6, 8);
</script>
@endif
</body>
</html>