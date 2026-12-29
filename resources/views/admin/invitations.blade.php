@extends('layouts.app')
@section('title', 'Kelola Undangan')
@section('content')
<h1 class="text-2xl font-bold">Kelola Undangan</h1>
<form class="mt-5 flex flex-col gap-2 sm:flex-row"><input name="q" value="{{ $q }}" placeholder="Cari judul atau customer..." class="input sm:max-w-sm">
    <select name="status" class="input sm:w-44" onchange="this.form.submit()"><option value="">Semua status</option>@foreach (['draft' => 'Draft', 'published' => 'Aktif', 'archived' => 'Diarsipkan'] as $k => $l)<option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>@endforeach</select><button class="btn-dark">Cari</button></form>
<div class="card mt-4 overflow-x-auto"><table class="w-full min-w-[720px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Undangan</th><th class="th">Customer</th><th class="th">Template</th><th class="th">Paket</th><th class="th">Tamu</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse ($invitations as $i)
        <tr><td class="td font-medium">{{ $i->title }}<div class="text-xs font-normal text-slate-500">{{ tgl($i->wedding_date) }}</div></td><td class="td">{{ $i->user->name }}</td><td class="td">{{ $i->template->name }}</td><td class="td">{{ $i->package?->name ?? '-' }}</td><td class="td">{{ $i->guests_count }}</td>
            <td class="td"><span class="{{ ['published' => 'badge-green', 'draft' => 'badge-gray', 'archived' => 'badge-amber'][$i->status] }}">{{ $i->status_label }}</span></td>
            <td class="td"><div class="flex justify-end gap-2">@if($i->isPublished())<a href="{{ $i->public_url }}" target="_blank" class="btn-outline btn-sm">Buka</a>@endif
                <form method="POST" action="{{ route('admin.invitations.archive', $i) }}">@csrf<button class="btn-outline btn-sm">{{ $i->status === 'archived' ? 'Pulihkan' : 'Arsipkan' }}</button></form></div></td></tr>
    @empty
        <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">Tidak ada undangan.</td></tr>
    @endforelse
    </tbody></table></div>
<div class="mt-4">{{ $invitations->links() }}</div>
@endsection
