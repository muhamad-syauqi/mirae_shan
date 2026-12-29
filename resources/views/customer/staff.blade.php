@extends('layouts.app')
@section('title', 'Petugas Scanner')
@section('content')
<nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">Petugas</span></nav>
<h1 class="mt-3 text-2xl font-bold text-slate-900">Petugas Scanner</h1>
<p class="mt-1 text-sm text-slate-500">Petugas memindai QR tamu lewat halaman <a href="{{ route('scanner.index') }}" class="font-semibold text-gold-700">Scanner</a> atau aplikasi WOScan. Mereka hanya bisa mengakses undangan ini.</p>

<div class="mt-6 grid gap-4 lg:grid-cols-2">
    <div class="card p-5">
        <h2 class="font-semibold">Tambah petugas</h2>
        <form method="POST" action="{{ route('staff.store', $invitation) }}" class="mt-4 space-y-3">@csrf
            <div><label class="label">Nama</label><input name="name" required class="input" value="{{ old('name') }}"></div>
            <div><label class="label">Email (untuk login)</label><input type="email" name="email" required class="input" value="{{ old('email') }}"></div>
            <div><label class="label">Kata sandi (min. 8 karakter)</label><input type="password" name="password" required minlength="8" class="input"></div>
            <button class="btn-gold">Tambah Petugas</button>
        </form>
    </div>
    <div class="card divide-y divide-slate-100">
        <div class="p-5 font-semibold">Petugas terdaftar</div>
        @forelse ($staff as $u)
            <div class="flex items-center justify-between p-4"><div><div class="font-medium">{{ $u->name }}</div><div class="text-xs text-slate-500">{{ $u->email }}</div></div>
            <form method="POST" action="{{ route('staff.destroy', [$invitation, $u]) }}" onsubmit="return confirm('Hapus petugas ini?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Hapus</button></form></div>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">Belum ada petugas.</div>
        @endforelse
    </div>
</div>
@endsection
