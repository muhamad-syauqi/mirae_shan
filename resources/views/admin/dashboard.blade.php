@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
<p class="mt-1 text-sm text-slate-500">Ringkasan seluruh aktivitas Mirae.shan.</p>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Total Customer" :value="$customers" :delta="'+'.$newCustomers" />
    <x-stat label="Total Undangan" :value="$invitations" :delta="'+'.$newInvitations" />
    <x-stat label="Total Tamu" :value="$guests" :delta="'+'.$newGuests" />
    <x-stat label="Total Scan" :value="$scans" :delta="'+'.$newScans" />
</div>
@if ($pendingPayments)
    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="mt-4 flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm text-amber-800"><span><b>{{ $pendingPayments }}</b> pembayaran menunggu konfirmasi.</span><span class="font-semibold">Tinjau &rarr;</span></a>
@endif
<div class="card mt-6">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><h2 class="font-semibold">Undangan Terbaru</h2><a href="{{ route('admin.invitations.index') }}" class="text-sm font-semibold text-gold-700 hover:underline">Lihat Semua</a></div>
    @foreach ($latest as $inv)
        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0">
            <div class="h-12 w-12 overflow-hidden rounded-lg"><x-thumb :template="$inv->template" class="h-12" /></div>
            <div class="min-w-0 flex-1"><div class="font-medium">{{ $inv->title }}</div><div class="text-sm text-slate-500">{{ $inv->user->name }} &bull; {{ $inv->template->name }}</div></div>
            <span class="{{ $inv->isPublished() ? 'badge-green' : 'badge-gray' }}">{{ $inv->status_label }}</span>
        </div>
    @endforeach
</div>
@endsection
