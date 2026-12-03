@extends('layouts.app')
@section('title', 'Desain Undangan')
@section('page', 'Desain Undangan')
@section('content')
<form method="post" action="{{ route('invitations.update', $inv) }}" enctype="multipart/form-data">
  @method('PUT')
  @include('invitations._form', ['inv' => $inv])
</form>
<form method="post" action="{{ route('invitations.destroy', $inv) }}" style="margin-top:22px" onsubmit="return confirm('Hapus undangan ini beserta semua tamunya?')">
  @csrf @method('DELETE')
  <button class="btn red sm">Hapus undangan</button>
</form>
@endsection