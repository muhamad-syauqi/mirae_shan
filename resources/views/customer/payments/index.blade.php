@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
@php
    $bank = config('mirae.payment');
    $pending = $payments->where('status', 'pending');
    $qris = file_exists(public_path($bank['qris']));
@endphp
<div x-data="{ copied: '', copy(text, key) { navigator.clipboard?.writeText(text).then(() => { this.copied = key; setTimeout(() => this.copied = '', 2000) }) } }">
    <h1 class="text-2xl font-bold">Pembayaran</h1>
    <p class="mt-1 text-sm text-slate-500">{{ $pending->count() ? $pending->count().' pesanan menunggu pembayaran.' : 'Tidak ada tagihan yang perlu dibayar.' }}</p>

    @foreach ($pending as $p)
    <section class="card mt-6 grid overflow-hidden md:grid-cols-5">
        <div class="bg-forest-900 p-6 text-white md:col-span-2">
            <div class="text-sm text-slate-300">Paket {{ $p->package->name }} untuk {{ $p->invitation?->title }}</div>
            <div class="mt-4 font-serif text-4xl font-bold">{{ rupiah($p->amount) }}</div>
            <button type="button" class="mt-2 cursor-pointer text-sm font-semibold text-gold-500 underline" @click="copy('{{ (int) $p->amount }}', 'a{{ $p->id }}')" x-text="copied === 'a{{ $p->id }}' ? 'Nominal tersalin' : 'Salin nominal'">Salin nominal</button>
            <div class="mt-6 border-t border-dashed border-white/25 pt-4 text-sm text-slate-300">Kode pesanan</div>
            <div class="select-all font-semibold">{{ $p->order_code }}</div>
            <button type="button" class="mt-1 cursor-pointer text-sm font-semibold text-gold-500 underline" @click="copy('{{ $p->order_code }}', 'o{{ $p->id }}')" x-text="copied === 'o{{ $p->id }}' ? 'Kode tersalin' : 'Salin kode'">Salin kode</button>
        </div>
        <div class="p-6 md:col-span-3">
            <div class="rounded-xl bg-gold-100 p-4">
                <div class="text-sm font-semibold text-forest-900">{{ $bank['bank'] }}</div>
                <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
                    <span class="select-all text-2xl font-bold tracking-wider text-forest-900">{{ $bank['account_number'] }}</span>
                    <button type="button" class="btn-dark btn-sm" @click="copy('{{ $bank['account_number'] }}', 'r{{ $p->id }}')" x-text="copied === 'r{{ $p->id }}' ? 'Tersalin' : 'Salin rekening'">Salin rekening</button>
                </div>
                <div class="text-sm text-slate-700">a.n. {{ $bank['account_name'] }}</div>
            </div>
            @if ($qris)
            <div class="mt-4 text-center">
                <img src="{{ asset($bank['qris']) }}" alt="QRIS pembayaran" class="mx-auto w-56 rounded-xl border border-slate-200">
                <p class="mt-2 text-sm text-slate-500">Atau pindai QRIS ini</p>
            </div>
            @endif
            <ol class="mt-5 list-decimal space-y-1 pl-5 text-sm text-slate-600">
                <li>Transfer sesuai nominal tagihan.</li>
                <li>Tulis kode pesanan di berita transfer.</li>
                <li>Tunggu konfirmasi admin, maksimal 1x24 jam.</li>
            </ol>
        </div>
    </section>
    @endforeach

    <h2 class="mt-8 font-serif text-xl font-bold text-forest-900">Riwayat pesanan</h2>
    <div class="card mt-3 divide-y divide-slate-100">
        @forelse ($payments as $p)
        <div class="flex items-center justify-between gap-4 p-4">
            <div class="min-w-0">
                <div class="font-semibold text-slate-900">Paket {{ $p->package->name }}</div>
                <div class="truncate text-sm text-slate-500">{{ $p->invitation?->title }}</div>
                <div class="text-xs text-slate-400">{{ $p->order_code }}, {{ $p->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="shrink-0 text-right">
                <div class="mb-1 font-semibold">{{ $p->amount > 0 ? rupiah($p->amount) : 'Gratis' }}</div>
                <span class="{{ ['paid' => 'badge-green', 'pending' => 'badge-amber', 'failed' => 'badge-red', 'expired' => 'badge-gray'][$p->status] ?? 'badge-gray' }}">{{ $p->status_label }}</span>
            </div>
        </div>
        @empty
        <div class="p-10 text-center">
            <p class="text-sm text-slate-500">Belum ada pesanan. Pilih paket dari salah satu undangan Anda.</p>
            <a href="{{ route('invitations.index') }}" class="btn-gold mt-4">Buka Undangan Saya</a>
        </div>
        @endforelse
    </div>
    <p class="mt-4 text-sm text-slate-500">Ada kendala pembayaran? <a href="{{ route('help') }}" class="font-semibold text-gold-700 underline">Hubungi bantuan</a></p>
</div>
@endsection