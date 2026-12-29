@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
<div class="flex items-center gap-5 rounded-2xl bg-forest-900 p-6 text-white">
    <img src="{{ $user->avatar_url }}" alt="" class="h-20 w-20 rounded-full border-2 border-gold-600 object-cover">
    <div class="min-w-0"><div class="truncate font-serif text-2xl font-bold">{{ $user->name }}</div><div class="truncate text-sm text-slate-300">{{ $user->email }}</div></div>
</div>
<h1 class="mt-6 text-2xl font-bold">Pengaturan</h1>
<p class="text-sm text-slate-500">Perbarui profil dan keamanan akun.</p>
<form method="POST" action="{{ route($user->isAdmin() ? 'admin.profile.update' : 'profile.update') }}" enctype="multipart/form-data" class="mt-4 grid gap-5 lg:grid-cols-2">@csrf @method('PUT')
    <div class="card space-y-4 p-6"><h2 class="font-semibold">Profil</h2>
    <div class="flex items-center gap-4"><img src="{{ $user->avatar_url }}" alt="" class="h-16 w-16 rounded-full object-cover">
        <div><label class="label" for="avatar">Foto profil</label><input id="avatar" type="file" name="avatar" accept="image/*" class="text-sm"></div></div>
    <div class="space-y-4">
        <div><label class="label">Nama</label><input name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
        <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input"></div>
        <div><label class="label">No. WhatsApp</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="input"></div>
    </div>
    </div>
    <div class="card space-y-4 p-6">
    <h2 class="font-semibold">Keamanan</h2>
    <div class="space-y-4">
        <div><label class="label">Kata sandi saat ini</label><input type="password" name="current_password" autocomplete="current-password" class="input"></div>
        <div><label class="label">Kata sandi baru</label><input type="password" name="password" autocomplete="new-password" class="input"></div>
        <div><label class="label">Ulangi kata sandi baru</label><input type="password" name="password_confirmation" autocomplete="new-password" class="input"></div>
    </div>
    </div>
    <div class="flex justify-end gap-3 lg:col-span-2"><button type="reset" class="btn-danger">Reset</button><button class="btn-gold">Simpan Pengaturan</button></div>
</form>
@endsection
