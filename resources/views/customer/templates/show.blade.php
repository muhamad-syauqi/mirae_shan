@extends('layouts.app')
@section('title', 'Template '.$template->name)
@section('content')
<a href="{{ route('my-templates.index') }}" class="text-sm text-slate-500 hover:text-gold-700">&larr; Semua template</a>
<div class="mt-4 grid gap-8 md:grid-cols-2">
    <div class="card overflow-hidden"><x-thumb :template="$template" class="h-[28rem]" /></div>
    <div>
        <h1 class="text-3xl font-bold text-slate-900">{{ $template->name }}</h1>
        <p class="mt-2 text-slate-600">{{ $template->tagline }} &bull; {{ $template->category_label }} &bull; {{ $template->section_count }} section</p>
        @if ($template->is_premium)<span class="badge-amber mt-3">Template Premium</span>@endif
        <p class="mt-6 text-sm text-slate-600">Section: {{ collect($template->default_config['sections'] ?? [])->where('enabled', true)->map(fn ($s) => config('mirae.sections')[$s['key']] ?? $s['key'])->implode(', ') }}.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('templates.demo', $template) }}" target="_blank" class="btn-outline">Lihat Demo</a>
            <a href="{{ route('invitations.create', ['template' => $template->id]) }}" class="btn-gold">Gunakan Template Ini</a>
        </div>
    </div>
</div>
@endsection