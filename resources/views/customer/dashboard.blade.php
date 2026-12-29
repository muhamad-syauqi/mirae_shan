@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Selamat datang, {{ $user->name }} 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola undangan pernikahan Anda dengan mudah.</p>
    </div>
    <a href="{{ route('invitations.create') }}" class="btn-gold"><x-icon name="plus" class="h-4 w-4" /> Buat Undangan Baru</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Total Undangan" :value="$totalInvitations" :delta="'+'.$newInvitations" />
    <x-stat label="Total Tamu" :value="$totalGuests" :delta="'+'.$newGuests" />
    <x-stat label="Tamu Hadir" :value="$present" :delta="'+'.$newPresent" />
    <x-stat label="Persentase Kehadiran" :value="$percent.'%'" :delta="$totalGuests ? $present.' dari '.$totalGuests.' tamu' : null" suffix="" />
</div>

<div class="card mt-6">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h2 class="font-semibold text-slate-900">Undangan Terbaru</h2>
        <a href="{{ route('invitations.index') }}" class="text-sm font-semibold text-gold-700 hover:underline">Lihat Semua</a>
    </div>
    @forelse ($latest as $inv)
        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 last:border-0">
            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg"><x-thumb :template="$inv->template" class="h-16" /></div>
            <div class="min-w-0 flex-1">
                <a href="{{ route('invitations.editor', $inv) }}" class="font-semibold text-slate-900 hover:text-gold-700">{{ $inv->title }}</a>
                <div class="mt-1 text-sm text-slate-500">{{ tgl($inv->wedding_date) }} &bull; {{ $inv->template->name }} Template</div>
            </div>
            <span class="{{ $inv->isPublished() ? 'badge-green' : 'badge-gray' }}">{{ $inv->status_label }}</span>
        </div>
    @empty
        <div class="px-5 py-12 text-center text-sm text-slate-500">Belum ada undangan. <a href="{{ route('invitations.create') }}" class="font-semibold text-gold-700 hover:underline">Buat undangan pertama Anda</a>.</div>
    @endforelse
</div>
@endsection
