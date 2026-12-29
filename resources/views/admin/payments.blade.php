@extends('layouts.app')
@section('title', 'Kelola Pembayaran')
@section('content')
<div class="flex items-center justify-between"><h1 class="text-2xl font-bold">Kelola Pembayaran</h1><a href="{{ route('admin.report.export') }}" class="btn-outline btn-sm"><x-icon name="download" class="h-4 w-4" /> Ekspor CSV</a></div>
<div class="mt-5 flex flex-wrap gap-2">@foreach ([null => 'Semua', 'pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'] as $k => $l)
    <a href="{{ route('admin.payments.index', array_filter(['status' => $k])) }}" class="rounded-full border px-4 py-1.5 text-sm {{ ($status ?: null) === ($k ?: null) ? 'border-gold-600 bg-gold-600 text-white' : 'border-slate-300 bg-white' }}">{{ $l }}</a>@endforeach</div>
<div class="card mt-4 overflow-x-auto"><table class="w-full min-w-[760px]">
    <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Kode</th><th class="th">Customer</th><th class="th">Undangan</th><th class="th">Paket</th><th class="th">Nominal</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse ($payments as $p)
        <tr><td class="td font-mono text-xs">{{ $p->order_code }}</td><td class="td">{{ $p->user->name }}</td><td class="td">{{ $p->invitation->title }}</td><td class="td">{{ $p->package->name }}</td><td class="td">{{ $p->amount > 0 ? rupiah($p->amount) : 'Gratis' }}</td>
            <td class="td"><span class="{{ ['paid' => 'badge-green', 'pending' => 'badge-amber', 'failed' => 'badge-red', 'expired' => 'badge-gray'][$p->status] }}">{{ $p->status_label }}</span></td>
            <td class="td">@if ($p->status === 'pending')<form method="POST" action="{{ route('admin.payments.update', $p) }}" class="flex justify-end gap-2">@csrf @method('PUT')
                <button name="status" value="paid" class="btn-dark btn-sm">Konfirmasi</button><button name="status" value="failed" class="btn-danger btn-sm">Tolak</button></form>@endif</td></tr>
    @empty
        <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">Tidak ada transaksi.</td></tr>
    @endforelse
    </tbody></table></div>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection
