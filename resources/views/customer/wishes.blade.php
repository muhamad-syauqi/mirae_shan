@extends('layouts.app')
@section('title', 'Ucapan Tamu')
@section('content')
<nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">Ucapan</span></nav>
<h1 class="mt-3 text-2xl font-bold text-slate-900">Ucapan & Doa Tamu</h1>
<p class="mt-1 text-sm text-slate-500">Sembunyikan ucapan yang tidak ingin ditampilkan di undangan.</p>
<div class="card mt-6 divide-y divide-slate-100">
    @forelse ($wishes as $w)
        <div class="flex items-start gap-4 p-4">
            <div class="min-w-0 flex-1"><div class="font-semibold text-slate-900">{{ $w->sender_name }} <span class="ml-2 text-xs font-normal text-slate-400">{{ $w->created_at->diffForHumans() }}</span></div><p class="mt-1 text-sm text-slate-600">{{ $w->message }}</p></div>
            <span class="{{ $w->is_visible ? 'badge-green' : 'badge-gray' }}">{{ $w->is_visible ? 'Tampil' : 'Disembunyikan' }}</span>
            <form method="POST" action="{{ route('wishes.toggle', [$invitation, $w]) }}">@csrf<button class="btn-outline btn-sm">{{ $w->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
            <form method="POST" action="{{ route('wishes.destroy', [$invitation, $w]) }}" onsubmit="return confirm('Hapus ucapan ini?')">@csrf @method('DELETE')<button class="btn-danger btn-sm"><x-icon name="trash" class="h-3.5 w-3.5" /></button></form>
        </div>
    @empty
        <div class="p-12 text-center text-sm text-slate-500">Belum ada ucapan.</div>
    @endforelse
</div>
<div class="mt-4">{{ $wishes->links() }}</div>
@endsection
