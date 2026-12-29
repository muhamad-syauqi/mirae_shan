@extends('layouts.public')
@section('title', 'Template Undangan')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-forest-900">Pilih Template Undangan</h1>
    <p class="mt-2 text-slate-600">Semua template bisa disesuaikan warna, font, dan urutan section lewat editor.</p>

    <form method="GET" class="mt-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="flex flex-wrap gap-2">
            @php $cats = ['semua' => 'Semua'] + config('mirae.categories'); @endphp
            @foreach ($cats as $key => $label)
                <a href="{{ route('templates.index', array_filter(['kategori' => $key === 'semua' ? null : $key, 'q' => $q])) }}"
                   class="rounded-full border px-4 py-1.5 text-sm font-medium {{ ($category ?: 'semua') === $key ? 'border-gold-600 bg-gold-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="relative w-full md:w-64">
            @if ($category)<input type="hidden" name="kategori" value="{{ $category }}">@endif
            <input name="q" value="{{ $q }}" placeholder="Cari template..." class="input pl-9">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
        </div>
    </form>

    @if ($templates->isEmpty())
        <p class="mt-16 text-center text-slate-500">Tidak ada template yang cocok.</p>
    @else
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($templates as $t) @include('partials.template-card', ['template' => $t]) @endforeach
        </div>
    @endif
</section>
@endsection
