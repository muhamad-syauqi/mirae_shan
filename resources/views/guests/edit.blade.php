@extends('layouts.app')
@section('title', 'Edit Tamu')
@section('page', 'Edit Tamu')
@section('sub', $inv->groom.' & '.$inv->bride)
@section('content')
<form method="post" action="{{ route('guests.update', [$inv, $guest]) }}">
  @csrf @method('PUT')
  <div class="card"><div class="cb">
    <p class="muted" style="margin:0">Kode QR: <b>{{ $guest->code }}</b> (tidak bisa diubah supaya QR yang sudah dikirim tetap berlaku)</p>
    <div class="f2">
      <label>Nama<input name="name" value="{{ old('name', $guest->name) }}" required></label>
      <label>Kategori
        <select name="category">@foreach(['Reguler','VIP','VVIP'] as $c)<option @selected(old('category', $guest->category) === $c)>{{ $c }}</option>@endforeach</select>
      </label>
      <label>Meja<input name="table_no" value="{{ old('table_no', $guest->table_no) }}"></label>
      <label>No. WhatsApp<input name="phone" value="{{ old('phone', $guest->phone) }}"></label>
      <label>Jumlah tamu<input type="number" name="pax" min="1" max="20" value="{{ old('pax', $guest->pax) }}"></label>
    </div>
  </div>
  <div class="cf"><button class="btn">Simpan</button><a class="btn ghost" href="{{ route('invitations.show', $inv) }}">Batal</a></div></div>
</form>
@endsection