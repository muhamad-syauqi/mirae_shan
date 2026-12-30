@extends('layouts.app')
@section('title', 'Template')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Template Undangan</h1>
<p class="mt-1 text-sm text-slate-500">Pilih desain, lihat demonya, lalu gunakan untuk undangan Anda.</p>

<form method="GET" class="mt-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div class="flex flex-wrap gap-2">
        @foreach (['' => 'Semua'] + config('mirae.categories') as $key => $label)
            <a href="{{ route('my-templates.index', array_filter(['kategori' => $key, 'q' => $q])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-medium {{ $category === (string) $key ? 'border-gold-600 bg-gold-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="w-full md:w-64">
        @if ($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
        <input name="q" value="{{ $q }}" placeholder="Cari template..." class="input">
    </div>
</form>

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($templates as $t)
        <div class="card overflow-hidden">
            <a href="{{ route('my-templates.show', $t) }}" class="block"><x-thumb :template="$t" class="h-56" /></a>
            <div class="p-4">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('my-templates.show', $t) }}" class="font-semibold text-slate-900 hover:text-gold-700">{{ $t->name }}</a>
                    @if ($t->is_premium)<span class="badge-amber">Premium</span>@endif
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $t->tagline }} &bull; {{ $t->section_count }} section</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('templates.demo', $t) }}" target="_blank" class="btn-outline btn-sm flex-1">Lihat Demo</a>
                    <a href="{{ route('invitations.create', ['template' => $t->id]) }}" class="btn-gold btn-sm flex-1">Gunakan</a>
                </div>
            </div>
        </div>
    @empty
        <p class="col-span-full py-12 text-center text-slate-500">Tidak ada template yang cocok.</p>
    @endforelse
</div>
@endsection