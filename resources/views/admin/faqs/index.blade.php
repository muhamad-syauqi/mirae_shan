@extends('layouts.app')
@section('title', 'FAQ')
@section('content')
<h1 class="text-2xl font-bold">FAQ</h1>
<form method="POST" action="{{ route('admin.faqs.store') }}" class="card mt-6 space-y-3 p-5">@csrf
    <h2 class="font-semibold">Tambah FAQ</h2>
    <input name="question" required placeholder="Pertanyaan" class="input"><textarea name="answer" required rows="2" placeholder="Jawaban" class="input"></textarea>
    <div class="flex items-center gap-4"><input type="number" name="sort_order" value="{{ $faqs->count() }}" class="input w-24" aria-label="Urutan"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" checked> Tampilkan</label><button class="btn-gold ml-auto">Tambah</button></div>
</form>
<div class="mt-6 space-y-3">
    @foreach ($faqs as $f)
        <form method="POST" action="{{ route('admin.faqs.update', $f) }}" class="card space-y-2 p-4">@csrf @method('PUT')
            <input name="question" value="{{ $f->question }}" required class="input font-semibold"><textarea name="answer" rows="2" required class="input">{{ $f->answer }}</textarea>
            <div class="flex items-center gap-4"><input type="number" name="sort_order" value="{{ $f->sort_order }}" class="input w-24" aria-label="Urutan"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked($f->is_published)> Tampilkan</label>
                <button class="btn-dark btn-sm ml-auto">Simpan</button><button type="submit" form="del-{{ $f->id }}" class="btn-danger btn-sm" onclick="return confirm('Hapus FAQ ini?')">Hapus</button></div>
        </form>
        <form id="del-{{ $f->id }}" method="POST" action="{{ route('admin.faqs.destroy', $f) }}">@csrf @method('DELETE')</form>
    @endforeach
</div>
@endsection
