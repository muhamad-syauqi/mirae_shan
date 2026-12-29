@extends('layouts.app')
@section('title', $template->exists ? 'Edit Template' : 'Tambah Template')
@section('content')
<h1 class="text-2xl font-bold">{{ $template->exists ? 'Edit Template' : 'Tambah Template' }}</h1>
@if ($template->exists)
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.templates.update', $template) }}" class="card mt-6 max-w-2xl space-y-4 p-6">@csrf @method('PUT')
    <div class="grid gap-4 md:grid-cols-2">
        <div><label class="label">Nama</label><input name="name" required value="{{ old('name', $template->name) }}" class="input"></div>
        <div><label class="label">Slug (opsional)</label><input name="slug" value="{{ old('slug', $template->slug) }}" class="input"></div>
        <div><label class="label">Kategori</label><select name="category" class="input">@foreach (config('mirae.categories') as $k => $l)<option value="{{ $k }}" @selected(old('category', $template->category) === $k)>{{ $l }}</option>@endforeach</select></div>
        <div><label class="label">Tagline</label><input name="tagline" value="{{ old('tagline', $template->tagline) }}" placeholder="Elegan, Romantis, ..." class="input"></div>
        <div><label class="label">Warna utama</label><input type="color" name="color" value="{{ old('color', $template->default_config['theme']['color'] ?? '#A98538') }}" class="h-10 w-full rounded-lg border border-slate-300"></div>
        <div><label class="label">Font</label><select name="font" class="input">@foreach (config('mirae.fonts') as $f)<option @selected(old('font', $template->default_config['theme']['font'] ?? '') === $f)>{{ $f }}</option>@endforeach</select></div>
    </div>
    <div><label class="label">Gambar thumbnail (opsional)</label><input type="file" name="thumbnail" accept="image/*" class="text-sm"></div>
    <div class="flex gap-6 text-sm"><label class="flex items-center gap-2"><input type="checkbox" name="is_premium" value="1" @checked(old('is_premium', $template->is_premium))> Template premium</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active))> Tampil di katalog</label></div>
    <div class="flex justify-end gap-2"><a href="{{ route('admin.templates.index') }}" class="btn-outline">Batal</a><button class="btn-gold">Simpan</button></div>
</form>
@else
    @include('admin.templates.upload')
@endif
@endsection