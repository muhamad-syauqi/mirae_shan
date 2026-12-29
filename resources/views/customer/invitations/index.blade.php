@extends('layouts.app')
@section('title', 'Undangan Saya')
@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Undangan Saya</h1>
    <a href="{{ route('invitations.create') }}" class="btn-gold"><x-icon name="plus" class="h-4 w-4" /> Buat Undangan</a>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2">
    @forelse ($invitations as $inv)
        <div class="card overflow-hidden" x-data="{ copied: false }">
            <div class="flex gap-4 p-4">
                <div class="h-24 w-24 shrink-0 overflow-hidden rounded-lg"><x-thumb :template="$inv->template" class="h-24" /></div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="truncate font-semibold text-slate-900">{{ $inv->title }}</h2>
                        <span class="{{ $inv->isPublished() ? 'badge-green' : 'badge-gray' }}">{{ $inv->status_label }}</span>
                    </div>
                    <div class="mt-1 text-sm text-slate-500">{{ tgl($inv->wedding_date) }} &bull; {{ $inv->template->name }}</div>
                    <div class="mt-1 text-xs text-slate-500">{{ $inv->guests_count }} tamu &bull; Paket: {{ $inv->package?->name ?? 'belum dipilih' }}</div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-3">
                <a href="{{ route('invitations.editor', $inv) }}" class="btn-dark btn-sm"><x-icon name="pencil" class="h-3.5 w-3.5" /> Edit</a>
                <a href="{{ route('guests.index', $inv) }}" class="btn-outline btn-sm">Tamu</a>
                <a href="{{ route('qr.index', $inv) }}" class="btn-outline btn-sm">QR</a>
                <a href="{{ route('stats.show', $inv) }}" class="btn-outline btn-sm">Statistik</a>
                <a href="{{ route('wishes.index', $inv) }}" class="btn-outline btn-sm">Ucapan</a>
                <a href="{{ route('staff.index', $inv) }}" class="btn-outline btn-sm">Petugas</a>
                <a href="{{ route('invitations.package', $inv) }}" class="btn-outline btn-sm">Paket</a>
                @if ($inv->isPublished())
                    <button type="button" class="btn-outline btn-sm" @click="navigator.clipboard.writeText('{{ $inv->public_url }}'); copied = true; setTimeout(() => copied = false, 1500)"><x-icon name="link" class="h-3.5 w-3.5" /><span x-text="copied ? 'Tersalin' : 'Salin tautan'"></span></button>
                @endif
                <form method="POST" action="{{ route('invitations.destroy', $inv) }}" onsubmit="return confirm('Hapus undangan ini beserta semua tamunya?')" class="ml-auto">@csrf @method('DELETE')
                    <button class="btn-danger btn-sm"><x-icon name="trash" class="h-3.5 w-3.5" /></button>
                </form>
            </div>
        </div>
    @empty
        <div class="card col-span-full p-12 text-center text-slate-500">Belum ada undangan.</div>
    @endforelse
</div>
@endsection
