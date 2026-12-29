@extends('layouts.app')
@section('title', 'Kelola Customer')
@section('content')
<h1 class="text-2xl font-bold">Kelola Customer</h1>
<form class="mt-5 flex gap-2"><input name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="input max-w-sm"><button class="btn-dark">Cari</button></form>
<div class="card mt-4 overflow-x-auto"><table class="w-full min-w-[640px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Customer</th><th class="th">Telepon</th><th class="th">Undangan</th><th class="th">Bergabung</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse ($customers as $c)
        <tr><td class="td"><div class="flex items-center gap-3"><img src="{{ $c->avatar_url }}" alt="" class="h-9 w-9 rounded-full"><div><div class="font-medium">{{ $c->name }}</div><div class="text-xs text-slate-500">{{ $c->email }}</div></div></div></td>
            <td class="td">{{ $c->phone ?: '-' }}</td><td class="td">{{ $c->invitations_count }}</td><td class="td">{{ $c->created_at->format('d/m/Y') }}</td>
            <td class="td"><span class="{{ $c->is_active ? 'badge-green' : 'badge-red' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="td text-right"><form method="POST" action="{{ route('admin.customers.toggle', $c) }}">@csrf<button class="btn-outline btn-sm">{{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></td></tr>
    @empty
        <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Tidak ada customer.</td></tr>
    @endforelse
    </tbody></table></div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection
