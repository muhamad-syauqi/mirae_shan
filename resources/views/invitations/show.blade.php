@extends('layouts.app')
@section('title', 'Tamu Undangan')
@section('page', 'Tamu Undangan')
@section('sub')
  <a href="{{ route('invitations.index') }}" style="text-decoration:none">&larr;</a> {{ $inv->groom }} &amp; {{ $inv->bride }}
  &middot; <a href="{{ route('invitations.edit', $inv) }}">Desain</a> &middot; <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener">Lihat undangan</a>
@endsection
@section('content')
@php
  $totalUndangan = $guests->count();
  $totalTamu = $guests->sum('pax');
  $in = $guests->whereNotNull('checked_in_at')->count();
  $out = $guests->whereNotNull('checked_out_at')->count();
  $att = ['hadir' => 'Hadir', 'tidak' => 'Tidak hadir', 'ragu' => 'Belum pasti'];
@endphp

<div class="grid3">
  {{-- Jumlah Tamu --}}
  <div class="card" style="display:flex;flex-direction:column">
    <div class="ch">Jumlah Tamu</div>
    <div class="cb" style="flex:1">
      @foreach([['Total Undangan', $totalUndangan, '#6366f1'], ['Total Tamu', $totalTamu, '#14b8a6'], ['Tamu Check In', $in, '#22c55e'], ['Tamu Check Out', $out, '#ef4444']] as [$l, $n, $c])
      <div class="row" style="flex-wrap:nowrap;gap:12px;margin-bottom:12px">
        <span style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:{{ $c }};color:#fff;flex:none">@include('partials.icon', ['n' => 'users'])</span>
        <div><div class="muted" style="color:#333">{{ $l }}</div><b style="font-size:1.1rem">{{ $n }} Orang</b></div>
      </div>
      @endforeach
    </div>
    <div class="cf">
      <button type="button" class="btn ghost" onclick="document.getElementById('impDlg').showModal()">Impor</button>
      <button type="button" class="btn" onclick="document.getElementById('addDlg').showModal()">+ Tamu</button>
    </div>
  </div>

  {{-- Tamu Publik --}}
  <div class="card" style="display:flex;flex-direction:column">
    <div class="ch">Tamu Publik</div>
    <div class="cb" style="flex:1">
      <div style="padding:12px 14px;border-radius:10px;background:#f2f2f2;font-size:.88rem">
        <b>Pro Tips</b>
        <ul style="margin:6px 0 0;padding-left:18px">
          <li>Tautan publik cocok untuk dibagikan ke grup (keluarga, alumni, komunitas).</li>
          <li>Untuk tamu tertentu, pakai tombol + Tamu agar nama dan QR masuknya tersimpan.</li>
        </ul>
      </div>
      <p style="color:#d9a800;word-break:break-all;margin:14px 0 4px;font-size:.88rem">{{ $inv->baseUrl() }}?to=</p>
      <label>Masukkan Nama Tamu<input id="pubName" placeholder="Keluarga Besar Bapak Budi"></label>
    </div>
    <div class="cf">
      <button type="button" class="btn green" onclick="pubWa()">WhatsApp</button>
      <button type="button" class="btn" onclick="copyText(pubLink(), this)">Copy Link</button>
    </div>
  </div>

  {{-- Template Pesan --}}
  <div class="card" style="display:flex;flex-direction:column">
    <div class="ch">Template Pesan</div>
    <div class="cb" style="flex:1;white-space:pre-line;font-size:.92rem;max-height:300px;overflow:auto">{{ $inv->templateText() }}</div>
    <div class="cf"><button type="button" class="btn" onclick="document.getElementById('tplDlg').showModal()">Edit Template</button></div>
  </div>
</div>

<div class="grid3" style="grid-template-columns:1fr 1fr 1fr">
  {{-- QR Scanner --}}
  <div class="card" style="display:flex;flex-direction:column">
    <div class="ch row" style="gap:10px"><span class="avatar" style="width:34px;height:34px">@include('partials.icon', ['n' => 'qr'])</span> QR Code Scanner</div>
    <div class="cb" style="flex:1;font-size:.9rem">
      Check in di lokasi dengan QR code memakai aplikasi Mirae.shan. Isi kolom &ldquo;Alamat URL untuk QR&rdquo; di aplikasi dengan alamat ini:
      <div class="copy" style="margin-top:8px">{{ $inv->baseUrl() }}</div>
    </div>
    <div class="cf">
      <button type="button" class="btn ghost sm" onclick="copyText(BASE, this)">Salin alamat</button>
      @if($totalUndangan)<a class="btn ghost sm" href="{{ route('guests.export', $inv) }}">Ekspor tamu</a>@endif
    </div>
  </div>

  {{-- Kehadiran --}}
  <div class="card y" style="grid-column:span 2">
    <div class="ch row" style="gap:10px;background:#fff"><span class="avatar" style="width:34px;height:34px">@include('partials.icon', ['n' => 'chat'])</span> Konfirmasi dari pengunjung</div>
    <div class="cb">
      @if($rsvps->isEmpty())
        <span class="muted">Belum ada konfirmasi masuk.</span>
      @else
        <b>{{ $rsvps->where('attendance','hadir')->sum('pax') }}</b> orang hadir &middot;
        <b>{{ $rsvps->where('attendance','ragu')->count() }}</b> belum pasti &middot;
        <b>{{ $rsvps->where('attendance','tidak')->count() }}</b> tidak hadir &middot;
        <b>{{ $rsvps->filter(fn($r) => trim((string) $r->message) !== '')->count() }}</b> ucapan
      @endif
    </div>
  </div>
</div>

{{-- Daftar Tamu --}}
<div class="row between" style="margin:28px 0 10px">
  <h2 style="font-size:1.4rem;font-weight:400">Daftar Tamu</h2>
  <div class="row" style="flex-wrap:nowrap">
    <select id="grpSel" style="width:auto;margin:0" onchange="filterRows()"><option value="">Group</option><option>Reguler</option><option>VIP</option><option>VVIP</option></select>
    <input id="srch" placeholder="Cari Tamu..." style="margin:0;width:220px" oninput="filterRows()">
  </div>
</div>

<form id="bulk" method="post" action="{{ route('guests.bulk', $inv) }}">
  @csrf
  <div class="row between" style="margin-bottom:10px">
    <span class="muted" id="selCnt">0 Selected</span>
    <button class="btn red sm" onclick="return confirm('Hapus tamu yang dipilih?')">Delete</button>
  </div>
  <div class="card" style="overflow-x:auto">
    <table style="width:100%;border-collapse:collapse;font-size:.82rem;min-width:860px">
      <thead><tr style="text-align:left;background:#fff">
        <th style="padding:10px"><input type="checkbox" id="all"></th>
        <th>QR Code</th><th>Nama</th><th>Grup</th><th>No WhatsApp</th><th>Kehadiran</th><th>Jumlah Tamu</th><th>Komentar atau Ucapan</th><th>Check In</th><th>Check Out</th><th>Actions</th>
      </tr></thead>
      <tbody>
      @forelse($guests as $g)
        <tr data-cat="{{ $g->category }}" data-q="{{ mb_strtolower($g->name.' '.$g->code) }}" style="{{ $loop->odd ? 'background:#f6f6f6' : '' }}">
          <td style="padding:10px"><input type="checkbox" name="ids[]" value="{{ $g->id }}" class="pick"></td>
          <td><a href="{{ $inv->qrUrl($g) }}" target="_blank" rel="noopener" style="color:#d9a800"><b>{{ $g->code }}</b></a></td>
          <td>{{ $g->name }}</td>
          <td><span class="tag {{ $g->category }}">{{ strtoupper($g->category) }}</span>@if($g->table_no)<div class="muted" style="font-size:.75rem">Meja {{ $g->table_no }}</div>@endif</td>
          <td>{{ $g->phone ?: '-' }}</td>
          <td>{{ $g->rsvp ? ($att[$g->rsvp->attendance] ?? '-') : '-' }}</td>
          <td>{{ $g->pax }}</td>
          <td style="max-width:200px">{{ $g->rsvp && trim((string) $g->rsvp->message) !== '' ? $g->rsvp->message : '-' }}</td>
          <td>{{ $g->checked_in_at ? $g->checked_in_at->format('H:i') : '-' }}</td>
          <td>{{ $g->checked_out_at ? $g->checked_out_at->format('H:i') : '-' }}</td>
          <td><div class="row" style="gap:4px;flex-wrap:nowrap">
            @if(!$g->checked_in_at)
              <button class="btn ghost sm" formaction="{{ route('guests.checkin', [$inv, $g]) }}" name="do" value="in">Masuk</button>
            @elseif(!$g->checked_out_at)
              <button class="btn ghost sm" formaction="{{ route('guests.checkin', [$inv, $g]) }}" name="do" value="out">Keluar</button>
            @else
              <button class="btn ghost sm" formaction="{{ route('guests.checkin', [$inv, $g]) }}" name="do" value="reset">Reset</button>
            @endif
            <a class="btn ghost sm" href="{{ route('guests.edit', [$inv, $g]) }}">Edit</a>
            <a class="btn ghost sm" href="{{ $g->waUrl($inv) }}" target="_blank" rel="noopener" style="color:#0a7d2c;border-color:#0a7d2c">Kirim</a>
            <button type="button" class="btn ghost sm" data-url="{{ $inv->qrUrl($g) }}" onclick="copyText(this.dataset.url, this)">Copy Link</button>
            <button class="btn red sm" formaction="{{ route('guests.destroy', [$inv, $g]) }}" onclick='return confirm(@json("Hapus ".$g->name."?"))'>Hapus</button>
          </div></td>
        </tr>
      @empty
        <tr><td colspan="11" class="muted" style="padding:22px;text-align:center">Belum ada tamu. Klik + Tamu atau Impor.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</form>

{{-- Dialog: tambah tamu --}}
<dialog id="addDlg">
  <h3>Tambah Tamu</h3>
  <form method="post" action="{{ route('guests.store', $inv) }}">
    @csrf
    <div class="f2">
      <label>Nama<input name="name" required></label>
      <label>Kategori<select name="category"><option>Reguler</option><option>VIP</option><option>VVIP</option></select></label>
      <label>Meja<input name="table_no"></label>
      <label>No. WhatsApp<input name="phone" placeholder="08123456789"></label>
      <label>Jumlah tamu<input type="number" name="pax" min="1" max="20" value="1"></label>
    </div>
    <div class="row" style="margin-top:16px"><button class="btn">Tambah</button><button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Batal</button></div>
  </form>
</dialog>

{{-- Dialog: impor --}}
<dialog id="impDlg">
  <h3>Impor Tamu</h3>
  <form method="post" action="{{ route('guests.import', $inv) }}">
    @csrf
    <label>Satu tamu per baris: Nama, Kategori, Meja, No HP, Jumlah
      <textarea name="list" required placeholder="Budi Santoso, VIP, 3, 08123456789, 2&#10;Siti Aminah, Reguler, 12"></textarea>
    </label>
    <div class="row" style="margin-top:16px"><button class="btn">Impor</button><button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Batal</button></div>
  </form>
</dialog>

{{-- Dialog: template --}}
<dialog id="tplDlg">
  <h3>Edit Template Pesan</h3>
  <p class="muted" style="margin:0">Pakai {nama_tamu}, {link_undangan}, dan {mempelai}.</p>
  <form method="post" action="{{ route('invitations.template', $inv) }}">
    @csrf @method('PATCH')
    <textarea name="wa_template" required style="min-height:200px">{{ $inv->templateText() }}</textarea>
    <div class="row" style="margin-top:16px"><button class="btn">Simpan</button><button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Batal</button></div>
  </form>
</dialog>
@endsection

@push('scripts')
<script>
var BASE = @json($inv->baseUrl()), TPL = @json($inv->templateText()), MEMP = @json($inv->groom.' & '.$inv->bride);
function copyText(t, btn) {
  var done = function () { var o = btn.textContent; btn.textContent = 'Tersalin'; setTimeout(function () { btn.textContent = o }, 1200) };
  if (navigator.clipboard) { navigator.clipboard.writeText(t).then(done) }
  else { var a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select(); document.execCommand('copy'); a.remove(); done() }
}
function pubName() { return document.getElementById('pubName').value.trim() }
function pubLink() { return BASE + '?to=' + encodeURIComponent(pubName()) }
function pubWa() {
  var t = TPL.split('{nama_tamu}').join(pubName() || 'Bapak/Ibu/Saudara/i').split('{link_undangan}').join(pubLink()).split('{mempelai}').join(MEMP);
  window.open('https://wa.me/?text=' + encodeURIComponent(t), '_blank');
}
function filterRows() {
  var g = document.getElementById('grpSel').value, q = document.getElementById('srch').value.trim().toLowerCase();
  document.querySelectorAll('tbody tr[data-cat]').forEach(function (r) {
    r.style.display = ((!g || r.dataset.cat === g) && (!q || r.dataset.q.indexOf(q) > -1)) ? '' : 'none';
  });
}
function countSel() { document.getElementById('selCnt').textContent = document.querySelectorAll('.pick:checked').length + ' Selected' }
document.getElementById('all').addEventListener('change', function () {
  var on = this.checked;
  document.querySelectorAll('tbody tr[data-cat]').forEach(function (r) { if (r.style.display !== 'none') r.querySelector('.pick').checked = on });
  countSel();
});
document.querySelectorAll('.pick').forEach(function (c) { c.addEventListener('change', countSel) });
</script>
@endpush