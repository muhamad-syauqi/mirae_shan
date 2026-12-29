@extends('layouts.app')
@section('title', 'QR Code Tamu')
@section('content')
<nav class="text-sm text-slate-500"><a href="{{ route('invitations.index') }}" class="hover:text-gold-700">Undangan Saya</a> &rsaquo; {{ $invitation->title }} &rsaquo; <span class="text-slate-800">QR Code</span></nav>
<div class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <div><h1 class="text-2xl font-bold text-slate-900">QR Code Tamu</h1>
    <p class="mt-1 text-sm text-slate-500">Bagikan QR atau tautan undangan pribadi ke tiap tamu. QR hanya berlaku satu kali scan.</p></div>
    <a href="{{ route('guests.index', $invitation) }}" class="btn-outline">Kelola Tamu</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @forelse ($guests as $g)
        @php $personal = route('invitation.show', $invitation->slug).'?to='.$g->qr->token; @endphp
        <div class="card p-4 text-center" x-data="{ copied: null }">
            <div class="mx-auto w-36" id="qr-{{ $g->id }}">{!! \App\Services\QrService::svg($g->qr->payload, 144) !!}</div>
            <div class="mt-3 truncate font-semibold text-slate-900">{{ $g->name }}</div>
            <div class="text-xs text-slate-500">{{ $g->guest_code }} &bull; {{ $g->group_label }} &bull; {{ $g->tier_label }}</div>
            <div class="mt-1">@if($g->is_checked_in)<span class="badge-green">Sudah check-in</span>@else<span class="badge-gray">Belum hadir</span>@endif</div>
            <div class="mt-3 flex flex-wrap justify-center gap-1.5">
                <a href="{{ route('qr.svg', [$invitation, $g]) }}" class="btn-outline btn-sm">SVG</a>
                <button type="button" class="btn-outline btn-sm" onclick="downloadSvgAsPng(document.querySelector('#qr-{{ $g->id }} svg'), 'qr-{{ $g->guest_code }}.png')">PNG</button>
                <button type="button" class="btn-outline btn-sm" @click="navigator.clipboard.writeText('{{ $personal }}'); copied = 'u'; setTimeout(() => copied = null, 1500)"><span x-text="copied === 'u' ? 'Tersalin' : 'Tautan'"></span></button>
                <button type="button" class="btn-outline btn-sm" @click="navigator.clipboard.writeText('{{ route('qr.guest', $g->qr->token) }}'); copied = 'q'; setTimeout(() => copied = null, 1500)"><span x-text="copied === 'q' ? 'Tersalin' : 'Halaman QR'"></span></button>
            </div>
            <form method="POST" action="{{ route('qr.regenerate', [$invitation, $g]) }}" class="mt-2" onsubmit="return confirm('QR lama tidak akan berlaku lagi. Lanjutkan?')">@csrf<button class="text-xs text-slate-400 hover:text-red-600">Buat QR baru</button></form>
        </div>
    @empty
        <div class="card col-span-full p-12 text-center text-sm text-slate-500">Belum ada tamu. <a class="font-semibold text-gold-700" href="{{ route('guests.index', $invitation) }}">Tambah tamu</a> untuk membuat QR.</div>
    @endforelse
</div>
<div class="mt-6">{{ $guests->links() }}</div>
@endsection
