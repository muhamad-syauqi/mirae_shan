@extends('layouts.app')
@section('title', 'Daftar Tamu')
@section('content')
<div x-data="{ modal: null, edit: null, importing: false, selected: [] }">
    <nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">Daftar Tamu</span></nav>

    <div class="mt-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Tamu</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $count }} dari {{ $limit }} tamu terpakai pada paket {{ $invitation->package?->name ?? 'uji coba' }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('guests.export', $invitation) }}" class="btn-outline btn-sm"><x-icon name="download" class="h-4 w-4" /> Ekspor</a>
            <button type="button" class="btn-outline" @click="importing = true"><x-icon name="upload" class="h-4 w-4" /> Import Excel</button>
            <button type="button" class="btn-gold" @click="edit = null; modal = 'guest'"><x-icon name="plus" class="h-4 w-4" /> Tambah Tamu</button>
        </div>
    </div>

    <form method="GET" class="mt-5 flex flex-col gap-2 sm:flex-row">
        <div class="relative flex-1"><input name="q" value="{{ $q }}" placeholder="Cari nama atau kode tamu..." class="input pl-9"><x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" /></div>
        <select name="grup" class="input sm:w-48" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (config('mirae.groups') as $k => $l)<option value="{{ $k }}" @selected($group === $k)>{{ $l }}</option>@endforeach
        </select>
        <button class="btn-dark">Cari</button>
    </form>

    <div class="card mt-4 overflow-x-auto">
        <div x-show="selected.length" x-cloak class="flex items-center justify-between border-b border-slate-100 bg-amber-50 px-4 py-2 text-sm">
            <span><b x-text="selected.length"></b> tamu dipilih</span>
            <form method="POST" action="{{ route('guests.bulk-destroy', $invitation) }}" onsubmit="return confirm('Hapus tamu terpilih?')">@csrf @method('DELETE')
                <template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
                <button class="btn-danger btn-sm">Hapus terpilih</button>
            </form>
        </div>
        <table class="w-full min-w-[720px]">
            <thead class="border-b border-slate-100 bg-slate-50"><tr>
                <th class="th w-10"></th><th class="th">Nama</th><th class="th">Kategori</th><th class="th">Tier</th><th class="th">Status</th><th class="th">QR Code</th><th class="th text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($guests as $g)
                <tr>
                    <td class="td"><input type="checkbox" value="{{ $g->id }}" x-model.number="selected" class="rounded border-slate-300" aria-label="Pilih {{ $g->name }}"></td>
                    <td class="td"><div class="font-medium text-slate-900">{{ $g->name }}</div><div class="text-xs text-slate-500">{{ $g->guest_code }}@if($g->phone) &bull; {{ $g->phone }}@endif @if($g->table_number) &bull; Meja {{ $g->table_number }}@endif</div></td>
                    <td class="td">{{ $g->group_label }}</td>
                    <td class="td"><span class="{{ $g->tier === 'reguler' ? 'badge-gray' : 'badge-amber' }}">{{ $g->tier_label }}</span></td>
                    <td class="td"><span class="{{ $g->is_checked_in ? 'badge-green' : 'badge-gray' }}">{{ $g->is_checked_in ? 'Hadir' : 'Belum Hadir' }}</span>
                        @if ($g->rsvp)<div class="mt-1 text-[11px] text-slate-500">RSVP: {{ config('mirae.rsvp_status')[$g->rsvp->status] }}</div>@endif</td>
                    <td class="td"><a href="{{ route('qr.svg', [$invitation, $g]) }}" class="inline-flex items-center gap-1 text-gold-700 hover:underline" title="Unduh QR"><x-icon name="qr" class="h-5 w-5" /> Unduh</a></td>
                    <td class="td">
                        <div class="flex items-center justify-end gap-1">
                            @if ($g->phone && $invitation->isPublished())
                                @php $wa = 'https://wa.me/'.preg_replace('/^0/', '62', preg_replace('/\D/', '', $g->phone)).'?text='.rawurlencode("Yth. {$g->name},\nKami mengundang Anda ke pernikahan {$invitation->title}.\nBuka undangan: ".route('invitation.show', $invitation->slug).'?to='.$g->qr->token); @endphp
                                <a href="{{ $wa }}" target="_blank" rel="noopener" class="rounded p-1.5 text-emerald-700 hover:bg-emerald-50" title="Kirim via WhatsApp"><x-icon name="chat" class="h-4 w-4" /></a>
                            @endif
                            <button type="button" class="rounded p-1.5 text-slate-500 hover:bg-slate-100" title="Edit" @click="edit = {{ \Illuminate\Support\Js::from($g->only(['id', 'name', 'phone', 'group', 'tier', 'table_number'])) }}; modal = 'guest'"><x-icon name="pencil" class="h-4 w-4" /></button>
                            <form method="POST" action="{{ route('guests.destroy', [$invitation, $g]) }}" onsubmit="return confirm('Hapus {{ addslashes($g->name) }}?')">@csrf @method('DELETE')<button class="rounded p-1.5 text-red-600 hover:bg-red-50" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada tamu. Tambahkan atau impor dari Excel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $guests->links() }}</div>

    {{-- Modal tamu --}}
    <div x-show="modal === 'guest'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="modal = null">
        <div class="card w-full max-w-md p-6" @click.outside="modal = null">
            <h2 class="text-lg font-bold" x-text="edit ? 'Edit Tamu' : 'Tambah Tamu'"></h2>
            <form method="POST" :action="edit ? '{{ url('/app/undangan/'.$invitation->id.'/tamu') }}/' + edit.id : '{{ route('guests.store', $invitation) }}'" class="mt-4 space-y-3">@csrf
                <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
                <div><label class="label">Nama</label><input name="name" required class="input" :value="edit ? edit.name : ''"></div>
                <div><label class="label">No. WhatsApp</label><input name="phone" class="input" placeholder="08xxxxxxxxxx" :value="edit ? (edit.phone || '') : ''"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label">Kategori</label><select name="group" class="input">@foreach (config('mirae.groups') as $k => $l)<option value="{{ $k }}" :selected="edit && edit.group === '{{ $k }}'">{{ $l }}</option>@endforeach</select></div>
                    <div><label class="label">Tier</label><select name="tier" class="input">@foreach (config('mirae.tiers') as $k => $l)<option value="{{ $k }}" :selected="edit && edit.tier === '{{ $k }}'">{{ $l }}</option>@endforeach</select></div>
                </div>
                <div><label class="label">Nomor meja</label><input name="table_number" maxlength="10" class="input" :value="edit ? (edit.table_number || '') : ''"></div>
                <div class="flex justify-end gap-2 pt-2"><button type="button" class="btn-outline" @click="modal = null">Batal</button><button class="btn-gold">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Modal impor --}}
    <div x-show="importing" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" @keydown.escape.window="importing = false">
        <div class="card w-full max-w-md p-6" @click.outside="importing = false">
            <h2 class="text-lg font-bold">Import Daftar Tamu</h2>
            <p class="mt-2 text-sm text-slate-600">Unggah file <b>.xlsx</b> atau <b>.csv</b>. Baris pertama harus berisi judul kolom: <b>Nama</b> (wajib), Telepon, Kategori, Tier, Meja.</p>
            <a href="{{ route('guests.template') }}" class="mt-2 inline-block text-sm font-semibold text-gold-700 hover:underline">Unduh contoh template</a>
            <form method="POST" action="{{ route('guests.import', $invitation) }}" enctype="multipart/form-data" class="mt-4 space-y-4">@csrf
                <input type="file" name="file" accept=".xlsx,.csv,.txt" required class="input">
                <div class="flex justify-end gap-2"><button type="button" class="btn-outline" @click="importing = false">Batal</button><button class="btn-gold">Impor</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
