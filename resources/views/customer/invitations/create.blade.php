@extends('layouts.app')
@section('title', 'Buat Undangan')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Buat Undangan Baru</h1>
<p class="mt-1 text-sm text-slate-500">Pilih template, lalu isi nama mempelai. Semuanya bisa diubah nanti di editor.</p>

<form method="POST" action="{{ route('invitations.store') }}" class="mt-6" x-data="{ tpl: {{ (int) ($selected ?: ($templates->first()->id ?? 0)) }} }">@csrf
    <input type="hidden" name="template_id" :value="tpl">

    <div class="card p-5">
        <h2 class="font-semibold">1. Pilih template</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($templates as $t)
                <button type="button" @click="tpl = {{ $t->id }}" class="overflow-hidden rounded-xl border-2 text-left transition" :class="tpl === {{ $t->id }} ? 'border-gold-600 shadow-md' : 'border-slate-200 hover:border-slate-300'">
                    <x-thumb :template="$t" class="h-36" />
                    <div class="flex items-center justify-between p-3 text-sm"><span class="font-semibold">{{ $t->name }}</span><span class="text-xs text-slate-500">{{ $t->tagline }}</span></div>
                </button>
            @endforeach
        </div>
        @error('template_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="card mt-5 p-5">
        <h2 class="font-semibold">2. Data mempelai</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-3">
            <div><label class="label" for="groom_name">Nama mempelai pria</label><input id="groom_name" name="groom_name" value="{{ old('groom_name') }}" required class="input"></div>
            <div><label class="label" for="bride_name">Nama mempelai wanita</label><input id="bride_name" name="bride_name" value="{{ old('bride_name') }}" required class="input"></div>
            <div><label class="label" for="wedding_date">Tanggal pernikahan</label><input id="wedding_date" type="date" name="wedding_date" value="{{ old('wedding_date') }}" class="input"></div>
        </div>
        @foreach (['groom_name','bride_name','wedding_date'] as $f)@error($f)<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror @endforeach
    </div>

    <div class="mt-5 flex justify-end"><button class="btn-gold">Buat & Buka Editor</button></div>
</form>
@endsection
