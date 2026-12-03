@extends('layouts.app')
@section('title', 'Undangan Saya')
@section('page', 'Undangan Saya')
@section('content')
<form method="get" class="row" style="margin-bottom:18px;flex-wrap:nowrap">
  <input name="q" value="{{ $s }}" placeholder="Search..." style="margin:0;flex:1">
  <button class="btn">Cari</button>
  <a class="btn" href="{{ route('invitations.create') }}" style="white-space:nowrap">Buat Undangan</a>
</form>
@if($items->isEmpty())
  <div class="card"><div class="cb muted">Belum ada undangan. Klik &ldquo;Buat Undangan&rdquo; untuk memulai.</div></div>
@else
<div class="grid2">
  @foreach($items as $i)
  <div class="card" style="display:flex;gap:16px;padding:16px">
    <div style="flex:0 0 38%;min-height:120px;border-radius:8px;background:#f0f0f0 {{ $i->coverUrl() ? "url('".$i->coverUrl()."')" : '' }} center/cover no-repeat"></div>
    <div style="min-width:0">
      <h3 style="font-size:1.1rem;font-weight:600;overflow-wrap:anywhere">{{ $i->groom }} &amp; {{ $i->bride }}</h3>
      <div class="muted">{{ $i->event_date ? $i->event_date->format('m/d/Y') : 'Tanggal belum diisi' }} &middot; {{ $i->guests_count }} tamu</div>
      <div class="muted">{{ $i->theme ?: 'Tema kustom' }}</div>
      <div class="row" style="margin-top:10px">
        <a class="btn ghost sm" href="{{ route('invitations.show', $i) }}">Tamu</a>
        <a class="btn ghost sm" href="{{ route('invitations.edit', $i) }}">Desain</a>
        <a class="btn ghost sm" href="{{ route('invitation.public', $i->slug) }}" target="_blank" rel="noopener">Lihat</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection