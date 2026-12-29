@extends('layouts.app')
@section('title', 'Statistik')
@section('content')
<nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">Statistik</span></nav>
<h1 class="mt-3 text-2xl font-bold text-slate-900">Statistik Kehadiran</h1>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat label="Total Tamu" :value="$s['total']" />
    <x-stat label="Tamu Hadir (check-in)" :value="$s['present']" :delta="$s['present_percent'].'%'" suffix="dari total" />
    <x-stat label="Belum Hadir" :value="$s['absent']" :delta="$s['absent_percent'].'%'" suffix="dari total" />
    <x-stat label="Kunjungan Undangan" :value="$s['views']" :delta="$s['scans'].' scan'" suffix="tercatat" />
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-3">
    <div class="card p-5 lg:col-span-2">
        <h2 class="font-semibold text-slate-900">Grafik RSVP (11 hari terakhir)</h2>
        @php
            $max = max(1, collect($s['series'])->map(fn ($d) => max($d['hadir'], $d['tidak']))->max());
            $w = 560; $h = 200; $bw = 14; $gap = ($w - 40) / count($s['series']);
        @endphp
        <svg viewBox="0 0 {{ $w }} {{ $h + 30 }}" class="mt-4 w-full" role="img" aria-label="Grafik RSVP harian">
            @for ($i = 0; $i <= 4; $i++)
                @php $y = 10 + ($h - 20) * $i / 4; @endphp
                <line x1="30" x2="{{ $w }}" y1="{{ $y }}" y2="{{ $y }}" stroke="#e5e7eb" stroke-width="1"/>
                <text x="0" y="{{ $y + 4 }}" font-size="10" fill="#94a3b8">{{ round($max * (4 - $i) / 4) }}</text>
            @endfor
            @foreach ($s['series'] as $i => $d)
                @php $x = 36 + $i * $gap; $hh = ($h - 20) * $d['hadir'] / $max; $ht = ($h - 20) * $d['tidak'] / $max; @endphp
                <rect x="{{ $x }}" y="{{ $h - 10 - $hh }}" width="{{ $bw }}" height="{{ $hh }}" rx="2" fill="#a98538"/>
                <rect x="{{ $x + $bw + 2 }}" y="{{ $h - 10 - $ht }}" width="{{ $bw }}" height="{{ $ht }}" rx="2" fill="#cbd5e1"/>
                <text x="{{ $x + $bw }}" y="{{ $h + 14 }}" font-size="9" text-anchor="middle" fill="#64748b">{{ $d['label'] }}</text>
            @endforeach
        </svg>
        <div class="mt-2 flex gap-4 text-xs text-slate-500"><span class="flex items-center gap-1.5"><i class="h-2.5 w-2.5 rounded-sm bg-gold-600"></i>Hadir</span><span class="flex items-center gap-1.5"><i class="h-2.5 w-2.5 rounded-sm bg-slate-300"></i>Tidak hadir</span></div>
    </div>

    <div class="card p-5">
        <h2 class="font-semibold text-slate-900">Tamu Hadir vs Belum</h2>
        <div class="mx-auto mt-5 flex h-40 w-40 items-center justify-center rounded-full" style="background: conic-gradient(#a98538 0 {{ $s['present_percent'] }}%, #e5e7eb {{ $s['present_percent'] }}% 100%);">
            <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white"><span class="text-2xl font-bold">{{ $s['present_percent'] }}%</span><span class="text-[11px] text-slate-500">hadir</span></div>
        </div>
        <dl class="mt-5 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-gold-600"></i>Hadir</dt><dd class="font-semibold">{{ $s['present'] }} ({{ $s['present_percent'] }}%)</dd></div>
            <div class="flex justify-between"><dt class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-slate-200"></i>Belum hadir</dt><dd class="font-semibold">{{ $s['absent'] }} ({{ $s['absent_percent'] }}%)</dd></div>
        </dl>
    </div>
</div>

<div class="mt-4 grid gap-4 lg:grid-cols-2">
    <div class="card p-5">
        <h2 class="font-semibold text-slate-900">Kategori Tamu</h2>
        <div class="mt-4 space-y-4">
            @foreach ($s['groups'] as $g)
                <div><div class="mb-1 flex justify-between text-sm"><span>{{ $g['label'] }}</span><span class="font-semibold">{{ $g['count'] }} ({{ $g['percent'] }}%)</span></div>
                <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-gold-600" style="width: {{ $g['percent'] }}%"></div></div></div>
            @endforeach
        </div>
    </div>
    <div class="card p-5">
        <h2 class="font-semibold text-slate-900">Konfirmasi RSVP</h2>
        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
            @foreach ([['Hadir', $s['rsvp_hadir'], 'text-emerald-700'], ['Tidak hadir', $s['rsvp_tidak'], 'text-red-600'], ['Masih ragu', $s['rsvp_ragu'], 'text-amber-600'], ['Belum menjawab', $s['rsvp_belum'], 'text-slate-600']] as [$l, $v, $c])
                <div class="rounded-lg bg-slate-50 p-3"><dt class="text-slate-500">{{ $l }}</dt><dd class="mt-1 text-2xl font-bold {{ $c }}">{{ $v }}</dd></div>
            @endforeach
        </dl>
    </div>
</div>
@endsection
