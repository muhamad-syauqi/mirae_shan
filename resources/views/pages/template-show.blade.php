@extends('layouts.public')
@section('title', 'Template '.$template->name)
@section('content')
<section class="mx-auto grid max-w-5xl gap-10 px-4 py-12 md:grid-cols-2">
    <div class="overflow-hidden rounded-2xl shadow-lg"><x-thumb :template="$template" class="h-[28rem]" /></div>
    <div>
        <a href="{{ route('templates.index') }}" class="text-sm text-slate-500 hover:text-gold-700">&larr; Semua template</a>
        <h1 class="mt-3 font-serif text-4xl font-bold text-forest-900">{{ $template->name }}</h1>
        <p class="mt-2 text-slate-600">{{ $template->tagline }} &bull; {{ $template->category_label }} &bull; {{ $template->section_count }} section</p>
        @if ($template->is_premium)<span class="badge mt-3 bg-gold-100 text-gold-700">Template Premium</span>@endif

        <dl class="mt-6 grid grid-cols-2 gap-4 text-sm">
            <div class="card p-4"><dt class="text-slate-500">Warna utama</dt><dd class="mt-2 flex items-center gap-2 font-semibold"><span class="h-4 w-4 rounded-full border" style="background: {{ $template->palette }}"></span>{{ $template->palette }}</dd></div>
            <div class="card p-4"><dt class="text-slate-500">Font</dt><dd class="mt-2 font-semibold">{{ $template->default_config['theme']['font'] ?? '-' }}</dd></div>
        </dl>

        <p class="mt-6 text-sm text-slate-600">Section: @foreach (collect($template->default_config['sections'] ?? [])->where('enabled', true) as $s){{ config('mirae.sections')[$s['key']] }}@if(! $loop->last), @endif @endforeach.</p>

        <div class="mt-8">
            @auth
                @if (auth()->user()->isCustomer())
                    <a href="{{ route('invitations.create', ['template' => $template->id]) }}" class="btn-gold">Gunakan Template Ini</a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn-gold">Daftar untuk Menggunakan</a>
            @endauth
        </div>
    </div>
</section>
@endsection
