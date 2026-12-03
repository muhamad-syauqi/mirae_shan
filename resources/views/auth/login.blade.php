@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
<h2>Masuk admin</h2>
<form method="post" action="{{ route('login') }}">
  @csrf
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
  <label>Kata sandi<input type="password" name="password" required></label>
  <label class="row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
  <p><button class="btn">Masuk</button></p>
</form>
@if(\App\Models\User::count() === 0 || config('invitation.registration_open'))
  <p class="muted">Belum ada akun admin? <a href="{{ route('register') }}">Buat akun admin</a></p>
@endif
@endsection