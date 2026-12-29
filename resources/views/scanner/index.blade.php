@extends(auth()->user()->isScanner() ? 'layouts.base' : 'layouts.app')
@section('title', 'Scanner')
@section(auth()->user()->isScanner() ? 'body' : 'content')
@if (auth()->user()->isScanner())
<div class="mx-auto max-w-lg px-4 py-8">
    <div class="flex items-center justify-between"><x-logo :dark="true" />
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-outline btn-sm">Keluar</button></form></div>
    <x-flash />
@endif
    <h1 class="mt-6 text-2xl font-bold text-slate-900">Scanner Check-in</h1>
    <p class="mt-1 text-sm text-slate-500">Pilih undangan yang akan Anda jaga gerbangnya.</p>
    <div class="mt-5 space-y-3">
        @forelse ($invitations as $inv)
            <a href="{{ route('scanner.show', $inv) }}" class="card flex items-center justify-between p-4 hover:shadow-md">
                <div><div class="font-semibold text-slate-900">{{ $inv->title }}</div><div class="text-sm text-slate-500">{{ tgl($inv->wedding_date) }}</div></div>
                <x-icon name="scan" class="h-6 w-6 text-gold-700" />
            </a>
        @empty
            <div class="card p-10 text-center text-sm text-slate-500">Belum ada undangan aktif yang ditugaskan kepada Anda.</div>
        @endforelse
    </div>
@if (auth()->user()->isScanner())
</div>
@endif
@endsection
