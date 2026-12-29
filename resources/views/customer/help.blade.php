@extends('layouts.app')
@section('title', 'Bantuan')
@section('content')
<div x-data="{ q: '' }">
    <div class="rounded-2xl bg-forest-900 p-8">
        <div class="font-serif text-3xl font-bold text-white">Ada yang bisa kami bantu?</div>
        <p class="mt-1 text-sm text-slate-300">Cari jawaban dari pertanyaan yang sering diajukan.</p>
        <input type="search" x-model="q" placeholder="Cari bantuan..." aria-label="Cari bantuan" class="input mt-5 max-w-lg">
    </div>
    <h2 class="mt-8 font-serif text-xl font-bold text-forest-900">Pertanyaan populer</h2>
    <div class="mt-4 grid items-start gap-4 md:grid-cols-3">
        @forelse ($faqs as $f)
            <details class="card p-5" x-show="$el.textContent.toLowerCase().includes(q.toLowerCase())">
                <summary class="cursor-pointer list-none font-semibold text-slate-900">{{ $f->question }}<span class="mt-3 block text-xs text-gold-700">Lihat jawaban</span></summary>
                <p class="mt-3 text-sm text-slate-600">{{ $f->answer }}</p>
            </details>
        @empty
            <p class="text-sm text-slate-500">Belum ada FAQ.</p>
        @endforelse
    </div>
</div>
@endsection
