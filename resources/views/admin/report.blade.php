@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="flex items-center justify-between"><h1 class="text-2xl font-bold">Laporan</h1><a href="{{ route('admin.report.export') }}" class="btn-outline btn-sm"><x-icon name="download" class="h-4 w-4" /> Ekspor Pembayaran</a></div>
<div class="mt-6 grid gap-4 sm:grid-cols-2"><x-stat label="Total Pendapatan (lunas)" :value="rupiah($totalRevenue)" /></div>
@php $max = max(1, collect($months)->max('revenue')); @endphp
<div class="card mt-6 p-5">
    <h2 class="font-semibold">Grafik pendapatan 6 bulan</h2>
    <div class="mt-4 flex h-64 items-end gap-3">
        @foreach ($months as $m)
            <div class="flex h-full min-w-0 flex-1 flex-col justify-end text-center text-xs">
                <span class="truncate font-semibold">{{ rupiah($m['revenue']) }}</span>
                <div class="mt-1 rounded-t {{ $loop->last ? 'bg-forest-900' : 'bg-gold-600' }}" style="height: {{ round($m['revenue'] / $max * 80) }}%"></div>
                <span class="mt-2 truncate text-slate-500">{{ $m['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>
<div class="card mt-6 overflow-x-auto"><table class="w-full min-w-[520px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Bulan</th><th class="th">Customer baru</th><th class="th">Undangan baru</th><th class="th text-right">Pendapatan</th></tr></thead>
    <tbody class="divide-y divide-slate-100">@foreach ($months as $m)<tr><td class="td">{{ $m['label'] }}</td><td class="td">{{ $m['customers'] }}</td><td class="td">{{ $m['invitations'] }}</td><td class="td text-right">{{ rupiah($m['revenue']) }}</td></tr>@endforeach</tbody></table></div>
<div class="card mt-6 p-5"><h2 class="font-semibold">Template terpopuler</h2>
    <ol class="mt-3 space-y-2 text-sm">@forelse ($topTemplates as $t)<li class="flex justify-between"><span>{{ $t->template->name }}</span><b>{{ $t->total }} undangan</b></li>@empty<li class="text-slate-500">Belum ada data.</li>@endforelse</ol></div>
@endsection
