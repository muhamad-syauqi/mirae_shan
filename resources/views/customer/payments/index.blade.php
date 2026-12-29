@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Pembayaran</h1>
<div class="card mt-6 overflow-x-auto">
    <table class="w-full min-w-[640px]">
        <thead class="border-b border-slate-100 bg-slate-50"><tr><th class="th">Kode</th><th class="th">Undangan</th><th class="th">Paket</th><th class="th">Nominal</th><th class="th">Status</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($payments as $p)
            <tr><td class="td font-mono text-xs">{{ $p->order_code }}<div class="font-sans text-slate-400">{{ $p->created_at->format('d/m/Y') }}</div></td>
                <td class="td">{{ $p->invitation->title }}</td><td class="td">{{ $p->package->name }}</td><td class="td">{{ $p->amount > 0 ? rupiah($p->amount) : 'Gratis' }}</td>
                <td class="td"><span class="{{ ['paid' => 'badge-green', 'pending' => 'badge-amber', 'failed' => 'badge-red', 'expired' => 'badge-gray'][$p->status] }}">{{ $p->status_label }}</span></td></tr>
        @empty
            <tr><td colspan="5" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6 flex flex-col gap-3 rounded-2xl bg-forest-900 p-6 text-white sm:flex-row sm:items-center sm:justify-between">
    <div><div class="font-serif text-xl font-bold">Ada kendala pembayaran?</div><p class="text-sm text-slate-300">Pesanan dikonfirmasi admin setelah transfer diterima, maksimal 1x24 jam.</p></div>
    <a href="{{ route('help') }}" class="btn-gold">Hubungi Bantuan</a>
</div>
@endsection
