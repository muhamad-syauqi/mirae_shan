@extends('layouts.app')
@section('title', 'Kelola Template')
@section('content')
<div class="flex items-center justify-between"><h1 class="text-2xl font-bold">Kelola Template</h1><a href="{{ route('admin.templates.create') }}" class="btn-gold"><x-icon name="plus" class="h-4 w-4" /> Tambah Template</a></div>

<div class="card mt-6 overflow-x-auto"><table class="w-full min-w-[680px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Template</th><th class="th">Kategori</th><th class="th">Dipakai</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @foreach ($templates as $t)
        <tr><td class="td"><div class="flex items-center gap-3"><div class="h-12 w-12 overflow-hidden rounded-lg"><x-thumb :template="$t" class="h-12" /></div><div><div class="font-medium">{{ $t->name }} @if($t->is_premium)<span class="badge-amber ml-1">Premium</span>@endif</div><div class="text-xs text-slate-500">{{ $t->tagline }} &bull; {{ $t->section_count }} section</div></div></div></td>
            <td class="td">{{ $t->category_label }}</td><td class="td">{{ $t->invitations_count }} undangan</td>
            <td class="td"><span class="{{ $t->is_active ? 'badge-green' : 'badge-gray' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <a href="{{ route('templates.demo', $t->slug) }}" target="_blank" class="btn-gold btn-sm">Lihat</a>
            <td class="td"><div class="flex justify-end gap-2"><a href="{{ route('admin.templates.edit', $t) }}" class="btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.templates.destroy', $t) }}" onsubmit="return confirm('Hapus template {{ $t->name }}?')">@csrf @method('DELETE')<button class="btn-danger btn-sm">Hapus</button></form></div></td></tr>
    @endforeach
    </tbody></table></div>
@endsection
