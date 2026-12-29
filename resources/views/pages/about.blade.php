@extends('layouts.public')
@section('title', 'Tentang Kami')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    @include('partials.heading', ['title' => 'Tentang Kami', 'text' => 'Cerita di balik Mirae.shan.'])
    <div class="mt-10 grid gap-5 md:grid-cols-3">
        @foreach ([['Cerita Kami', 'Undangan digital', 'Membantu pasangan membuat undangan elegan dan mengelola kehadiran tamu.'], ['Tim', 'Siapa kami', 'Tim di balik editor, daftar tamu, dan QR check-in Mirae.shan.'], ['Bantuan', 'Tanya jawab', 'Jawaban untuk pertanyaan yang sering diajukan ada di bawah.']] as [$t, $h, $d])
            <div class="card p-6 shadow-md">
                <h2 class="font-semibold">{{ $t }}</h2>
                <p class="mt-1 font-serif text-2xl font-bold text-gold-700">{{ $h }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ $d }}</p>
            </div>
        @endforeach
    </div>
    <h2 class="mt-12 font-serif text-2xl font-bold text-forest-900">Pertanyaan yang sering diajukan</h2>
    <div class="mt-5 space-y-3">
        @forelse ($faqs as $f)
            <details class="card group p-4"><summary class="cursor-pointer list-none font-semibold text-slate-900">{{ $f->question }}</summary><p class="mt-3 text-sm text-slate-600">{{ $f->answer }}</p></details>
        @empty
            <p class="text-sm text-slate-500">Belum ada FAQ.</p>
        @endforelse
    </div>
    @include('partials.cta')
</section>
@endsection
