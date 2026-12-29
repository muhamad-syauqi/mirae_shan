@extends('layouts.app')
@section('title', 'Pilih Paket')
@section('content')
<nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">Paket</span></nav>
<h1 class="mt-3 text-2xl font-bold text-slate-900">Pilih Paket</h1>
<p class="mt-1 text-sm text-slate-500">Paket aktif saat ini: <b>{{ $invitation->package?->name ?? 'belum ada' }}</b>. Undangan hanya bisa dipublikasikan setelah paket aktif.</p>
<div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
    @foreach ($packages as $p)
        <form method="POST" action="{{ route('invitations.package.store', $invitation) }}" class="card flex flex-col p-5 {{ $invitation->package_id === $p->id ? 'ring-2 ring-gold-600' : '' }}">@csrf
            <input type="hidden" name="package_id" value="{{ $p->id }}">
            <h3 class="font-bold">{{ $p->name }}</h3>
            <div class="mt-2 text-2xl font-bold">{{ $p->price > 0 ? rupiah($p->price) : 'Gratis' }}</div>
            <ul class="mt-4 flex-1 space-y-1.5 text-sm text-slate-600">@foreach ($p->features ?? [] as $f)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />{{ $f }}</li>@endforeach</ul>
            <button class="btn-dark mt-5" @disabled($invitation->package_id === $p->id)>{{ $invitation->package_id === $p->id ? 'Paket aktif' : ($p->price > 0 ? 'Pesan Paket' : 'Aktifkan') }}</button>
        </form>
    @endforeach
</div>
@endsection
