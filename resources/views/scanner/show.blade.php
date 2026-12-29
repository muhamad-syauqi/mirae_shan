@extends('layouts.base')
@section('title', 'Scan — '.$invitation->title)
@section('body')
<div class="mx-auto max-w-lg px-4 py-6" x-data="scanner(@js(route('scanner.scan', $invitation)), { present: {{ $present }}, total: {{ $total }} })" x-on:beforeunload.window="stopCamera()">
    <a href="{{ route('scanner.index') }}" class="text-sm text-slate-500 hover:text-gold-700">&larr; Pilih undangan</a>
    <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $invitation->title }}</h1>

    <div class="card mt-4 flex items-center justify-between p-4">
        <div><div class="text-xs uppercase tracking-wide text-slate-500">Tamu hadir</div><div class="text-3xl font-bold"><span x-text="present"></span><span class="text-lg text-slate-400"> / <span x-text="total"></span></span></div></div>
        <div class="text-right text-sm text-slate-500" x-text="total ? Math.round(present / total * 100) + '%' : '0%'"></div>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div x-show="camera" x-cloak class="relative bg-black"><video x-ref="video" playsinline muted class="aspect-square w-full object-cover"></video>
            <div class="pointer-events-none absolute inset-8 rounded-2xl border-2 border-white/70"></div></div>
        <div class="flex gap-2 p-4">
            <template x-if="supported"><div class="flex gap-2">
                <button type="button" class="btn-dark" x-show="!camera" @click="startCamera()"><x-icon name="scan" class="h-4 w-4" /> Buka Kamera</button>
                <button type="button" class="btn-outline" x-show="camera" x-cloak @click="stopCamera()">Tutup Kamera</button>
            </div></template>
            <p x-show="!supported" class="text-xs text-slate-500">Peramban ini belum mendukung pemindaian kamera. Gunakan input manual atau aplikasi WOScan.</p>
        </div>
        <form class="flex gap-2 border-t border-slate-100 p-4" @submit.prevent="submit(manual)">
            <input x-model="manual" placeholder="Tempel isi QR atau ketik kode tamu (TS-001)" class="input" aria-label="Isi QR atau kode tamu" autocomplete="off">
            <button class="btn-gold" :disabled="busy">Cek</button>
        </form>
    </div>

    <div x-show="last" x-cloak class="mt-4 rounded-xl border-2 p-5 text-center"
         :class="{ 'border-emerald-300 bg-emerald-50': last && last.result === 'success', 'border-amber-300 bg-amber-50': last && last.result === 'duplicate', 'border-red-300 bg-red-50': last && last.result === 'invalid' }" role="status" aria-live="polite">
        <div class="text-sm font-bold uppercase tracking-wide" x-text="last && ({ success: 'Berhasil', duplicate: 'Sudah dipakai', invalid: 'Tidak valid' })[last.result]"></div>
        <template x-if="last && last.guest"><div class="mt-2">
            <div class="text-2xl font-bold text-slate-900" x-text="last.guest.name"></div>
            <div class="mt-1 text-sm text-slate-600"><span x-text="last.guest.group"></span> &bull; <span x-text="last.guest.code"></span><template x-if="last.guest.table"><span> &bull; Meja <span x-text="last.guest.table"></span></span></template></div>
            <div class="mt-2"><span class="badge" :class="last.guest.tier === 'reguler' ? 'bg-slate-200 text-slate-700' : 'bg-gold-600 text-white'" x-text="last.guest.tier_label"></span></div>
        </div></template>
        <p class="mt-3 text-sm text-slate-700" x-text="last && last.message"></p>
    </div>

    <h2 class="mt-8 text-sm font-semibold text-slate-700">Scan terakhir</h2>
    <div class="card mt-2 divide-y divide-slate-100">
        @forelse ($recent as $r)
            <div class="flex items-center justify-between px-4 py-2.5 text-sm"><span>{{ $r->guest?->name ?? 'QR tidak dikenal' }}</span>
                <span class="{{ ['success' => 'badge-green', 'duplicate' => 'badge-amber', 'invalid' => 'badge-red'][$r->result] }}">{{ ['success' => 'Berhasil', 'duplicate' => 'Duplikat', 'invalid' => 'Tidak valid'][$r->result] }}</span></div>
        @empty
            <div class="px-4 py-6 text-center text-sm text-slate-500">Belum ada scan.</div>
        @endforelse
    </div>
</div>
@endsection
