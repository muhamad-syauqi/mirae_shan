@extends('layouts.app')
@section('title', $package->exists ? 'Edit Paket' : 'Tambah Paket')
@section('content')
<h1 class="text-2xl font-bold">{{ $package->exists ? 'Edit Paket' : 'Tambah Paket' }}</h1>
<form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" class="card mt-6 max-w-xl space-y-4 p-6">@csrf @if($package->exists) @method('PUT') @endif
    <div><label class="label">Nama paket</label><input name="name" required value="{{ old('name', $package->name) }}" class="input"></div>
    <div class="grid gap-4 md:grid-cols-3">
        <div><label class="label">Harga (Rp)</label><input type="number" min="0" step="1000" name="price" required value="{{ old('price', (int) $package->price) }}" class="input"></div>
        <div><label class="label">Maks. tamu</label><input type="number" min="1" name="max_guests" required value="{{ old('max_guests', $package->max_guests) }}" class="input"></div>
        <div><label class="label">Masa aktif (hari)</label><input type="number" min="1" name="active_days" required value="{{ old('active_days', $package->active_days) }}" class="input"></div>
    </div>
    <div><label class="label">Fasilitas (satu per baris)</label><textarea name="features" rows="5" class="input">{{ old('features', implode("\n", $package->features ?? [])) }}</textarea></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active))> Paket aktif</label>
    <div class="flex justify-end gap-2"><a href="{{ route('admin.packages.index') }}" class="btn-outline">Batal</a><button class="btn-gold">Simpan</button></div>
</form>
@endsection
