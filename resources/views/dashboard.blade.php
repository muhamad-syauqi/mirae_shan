@extends('layouts.app')
@section('title', 'Dashboard')
@section('page', 'Dashboard')
@section('content')
<h2 style="font-size:1.5rem;font-weight:600;margin-bottom:4px">Halo, {{ \Illuminate\Support\Facades\Auth::user()->name }}</h2>
<p class="muted" style="margin:0 0 20px">Ringkasan akun Anda hari ini.</p>
<div class="grid3">
  @foreach([
    ['mail', $stats['invitations'], 'Undangan Dibuat', '#fff1c7', '#f1dd9a', '#8a6500'],
    ['users', $stats['guests'], 'Tamu Undangan', '#cfe8d9', '#aed3bf', '#0f5132'],
    ['chat', $stats['wishes'], "Ucapan & Do'a", '#e0d4f2', '#c9b6e6', '#3b1d70'],
  ] as [$ic, $num, $label, $bg, $bd, $fg])
  <div style="padding:20px;border:1px solid {{ $bd }};border-radius:12px;background:{{ $bg }};color:{{ $fg }}">
    <span style="display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:10px;background:rgba(255,255,255,.75)">@include('partials.icon', ['n' => $ic])</span>
    <div style="margin-top:22px;font-size:1.7rem;font-weight:700;line-height:1.2">{{ $num }}</div>
    <div>{{ $label }}</div>
  </div>
  @endforeach
</div>
<a class="btn" href="{{ route('invitations.create') }}">Buat Undangan</a>
@endsection