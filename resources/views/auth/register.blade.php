@extends('layouts.guest')
@section('title', 'Daftar')
@section('content')
<h2>Buat akun admin</h2>
<form method="post" action="{{ route('register') }}">
  @csrf
  <label>Nama<input name="name" value="{{ old('name') }}" required autofocus></label>
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
  <label>Kata sandi (min. 8 karakter)<input type="password" name="password" required></label>
  <label>Ulangi kata sandi<input type="password" name="password_confirmation" required></label>
  <p class="row"><button class="btn">Daftar</button> <a href="{{ route('login') }}">Sudah punya akun</a></p>
</form>
@endsection