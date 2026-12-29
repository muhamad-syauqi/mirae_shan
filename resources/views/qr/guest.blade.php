@extends('layouts.base')
@section('title', 'QR '.$guest->name)
@section('body')
<div class="mx-auto flex min-h-screen max-w-md flex-col items-center px-4 py-10">
    <x-logo :dark="true" />
    <div class="card mt-8 w-full p-6 text-center">
        <div class="text-xs font-semibold uppercase tracking-widest text-gold-700">Undangan Pernikahan</div>
        <h1 class="mt-1 font-serif text-2xl font-bold text-forest-900">{{ $invitation->title }}</h1>

        <div class="mx-auto mt-6 w-64 rounded-2xl border border-slate-200 bg-white p-3" id="qr-box">{!! $svg !!}</div>

        <div class="mt-5 text-lg font-bold text-slate-900">{{ $guest->name }}</div>
        <div class="mt-1 flex items-center justify-center gap-2 text-sm text-slate-500">
            <span>{{ $guest->group_label }}</span><span>&bull;</span><span>{{ $guest->guest_code }}</span><span>&bull;</span><span class="{{ $guest->tier === 'reguler' ? 'badge-gray' : 'badge-amber' }}">{{ $guest->tier_label }}</span>
        </div>
        @if ($guest->is_checked_in)<div class="mt-3"><span class="badge-green">Sudah check-in pukul {{ $guest->checked_in_at->format('H.i') }}</span></div>@endif

        <div class="mt-5 flex justify-center gap-2">
            <a href="{{ route('qr.guest.download', $qr->token) }}" class="btn-gold btn-sm"><x-icon name="download" class="h-4 w-4" /> Unduh SVG</a>
            <button type="button" class="btn-outline btn-sm" onclick="downloadSvgAsPng(document.querySelector('#qr-box svg'), 'qr-{{ $guest->guest_code }}.png')">Unduh PNG</button>
        </div>

        <div class="mt-6 space-y-3 border-t border-slate-100 pt-5 text-left text-sm">
            @foreach ($invitation->events as $e)
                <div><div class="font-semibold text-slate-900">{{ $e->name }}</div>
                <div class="text-slate-500">{{ tgl($e->event_date, 'l, j F Y') }} &bull; {{ $e->time_label }}</div>
                <div class="text-slate-500">{{ $e->venue_name }}</div></div>
            @endforeach
        </div>
        <p class="mt-6 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">QR ini hanya berlaku satu kali scan. Jangan dibagikan kepada orang lain.</p>
    </div>
</div>
@endsection
