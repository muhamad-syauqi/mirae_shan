@extends('layouts.base')
@section('title', 'Scan — '.$invitation->title)
@section('body')
<div class="mx-auto max-w-lg px-4 py-6" x-data="scanner(@js(route('scanner.scan', $invitation)), { present: {{ $present }}, total: {{ $total }} })" x-on:beforeunload.window="stopCamera()">
    <div class="flex items-center justify-between">
        <a href="{{ route('scanner.index') }}" class="text-sm text-slate-500 hover:text-gold-700">&larr; Pilih undangan</a>
        @if (auth()->user()->isScanner())
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-outline btn-sm">Keluar</button></form>
        @endif
    </div>
    <h1 class="mt-2 text-xl font-bold text-slate-900">{{ $invitation->title }}</h1>

    <div class="card mt-4 flex items-center justify-between p-4">
        <div><div class="text-xs uppercase tracking-wide text-slate-500">Tamu hadir</div><div class="text-3xl font-bold"><span x-text="present"></span><span class="text-lg text-slate-400"> / <span x-text="total"></span></span></div></div>
        <div class="text-right text-sm text-slate-500" x-text="total ? Math.round(present / total * 100) + '%' : '0%'"></div>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div x-show="camera" x-cloak class="bg-black"><div id="reader" x-ref="reader" class="w-full"></div></div>
        <div class="flex gap-2 p-4">
            <button type="button" class="btn-dark" x-show="!camera" @click="startCamera()"><x-icon name="scan" class="h-4 w-4" /> Buka Kamera</button>
            <button type="button" class="btn-outline" x-show="camera" x-cloak @click="stopCamera()">Tutup Kamera</button>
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

    <div class="card mt-4 p-4" x-data="{ q: '', guests: @js($guests),
            get hits() { const k = this.q.trim().toLowerCase(); return k.length < 2 ? [] : this.guests.filter(g => (g.name + ' ' + g.code).toLowerCase().includes(k)).slice(0, 8) } }"
         x-init="$watch('last', l => { if (l && l.result !== 'invalid' && l.guest) { const g = guests.find(x => x.code === l.guest.code); if (g) g.in = true } })">
        <label for="cari" class="text-sm font-semibold text-slate-700">Cari tamu tanpa QR</label>
        <input id="cari" type="search" x-model="q" class="input mt-2 w-full" placeholder="Ketik minimal 2 huruf nama" autocomplete="off">
        <template x-for="g in hits" :key="g.code">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 py-2 text-sm">
                <span><span class="font-semibold" x-text="g.name"></span> <span class="text-slate-500" x-text="g.code + (g.table ? ' • Meja ' + g.table : '')"></span></span>
                <span class="badge-green" x-show="g.in">Hadir</span>
                <button type="button" class="btn-gold btn-sm" x-show="!g.in" :disabled="busy" @click="submit(g.code)">Check-in</button>
            </div>
        </template>
        <p class="mt-2 text-sm text-slate-500" x-show="q.trim().length > 1 && !hits.length" x-cloak>Tamu tidak ditemukan.</p>
    </div>

    <h2 class="mt-8 text-sm font-semibold text-slate-700">Scan terakhir</h2>
    <div class="card mt-2 divide-y divide-slate-100"
         x-data="{ rows: @js($recent->map(fn ($r) => ['name' => $r->guest?->name ?? 'QR tidak dikenal', 'result' => $r->result])->values()) }"
         x-init="$watch('last', l => { if (l && l.result) rows = [{ name: l.guest ? l.guest.name : 'QR tidak dikenal', result: l.result }, ...rows].slice(0, 8) })">
        <template x-for="(r, i) in rows" :key="i">
            <div class="flex items-center justify-between px-4 py-2.5 text-sm"><span x-text="r.name"></span>
                <span :class="{ success: 'badge-green', duplicate: 'badge-amber', invalid: 'badge-red' }[r.result]" x-text="{ success: 'Berhasil', duplicate: 'Duplikat', invalid: 'Tidak valid' }[r.result]"></span></div>
        </template>
        <div class="px-4 py-6 text-center text-sm text-slate-500" x-show="!rows.length">Belum ada scan.</div>
    </div>

    <details class="card mt-4 p-4 text-center">
        <summary class="cursor-pointer text-sm font-semibold text-slate-700">Aplikasi scanner Android</summary>
        @if ($hasApk)
            <a href="{{ route('scanner.download') }}" class="btn-dark mt-3">Unduh aplikasi</a>
        @else
            <p class="mt-2 text-xs text-slate-500">Aplikasi belum tersedia untuk diunduh.</p>
        @endif
        <p class="mt-3 text-xs text-slate-500">Buka dari HP ini dengan tombol di bawah, atau scan QR ini lewat kamera di aplikasi. Berlaku 10 menit, sekali pakai. Muat ulang halaman untuk kode baru.</p>
        <div class="mt-3 flex justify-center">{!! $pairQr !!}</div>
        <a href="{{ $pairUrl }}" class="btn-outline mt-3">Hubungkan aplikasi</a>
    </details>
</div>
@endsection