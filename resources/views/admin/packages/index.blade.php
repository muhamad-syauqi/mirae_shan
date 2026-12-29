@extends('layouts.app')
@section('title', 'Kelola Paket')
@section('content')
<div class="flex items-center justify-between"><h1 class="text-2xl font-bold">Kelola Paket</h1><a href="{{ route('admin.packages.create') }}" class="btn-gold"><x-icon name="plus" class="h-4 w-4" /> Tambah Paket</a></div>
<div class="card mt-6 overflow-x-auto"><table class="w-full min-w-[640px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Paket</th><th class="th">Harga</th><th class="th">Maks. tamu</th><th class="th">Aktif</th><th class="th">Dipakai</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @foreach ($packages as $p)
        <tr><td class="td font-medium">{{ $p->name }}</td><td class="td">{{ $p->price > 0 ? rupiah($p->price) : 'Gratis' }}</td><td class="td">{{ number_format($p->max_guests, 0, ',', '.') }}</td><td class="td">{{ $p->active_days }} hari</td><td class="td">{{ $p->invitations_count }}</td>
            <td class="td"><span class="{{ $p->is_active ? 'badge-green' : 'badge-gray' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="td"><div class="flex justify-end gap-2"><a href="{{ route('admin.packages.edit', $p) }}" class="btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.packages.destroy', $p) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Hapus</button></form></div></td></tr>
    @endforeach
    </tbody></table></div>
@endsection
