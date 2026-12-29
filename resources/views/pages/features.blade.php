@extends('layouts.public')
@section('title', 'Fitur')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    @include('partials.heading', ['title' => 'Fitur', 'text' => 'Semua yang dibutuhkan untuk undangan digital.'])
    <div class="mt-10 grid gap-5 md:grid-cols-3">
        @foreach ([['layout', 'Visual Editor', 'Drag & drop', 'Atur teks, foto, dan warna.'], ['qr', 'QR Check-in', 'Sekali pindai', 'Catat kehadiran tamu.'], ['scan', 'Responsif', 'Semua layar', 'Nyaman di ponsel dan desktop.']] as [$i, $t, $h, $d])
            <div class="card p-6 text-center shadow-md">
                <x-icon :name="$i" class="mx-auto h-16 w-16 text-gold-600" />
                <h2 class="mt-6 font-semibold">{{ $t }}</h2>
                <p class="mt-1 font-serif text-2xl font-bold text-gold-700">{{ $h }}</p>
                <p class="mt-3 text-sm text-slate-500">{{ $d }}</p>
            </div>
        @endforeach
    </div>
    @include('partials.cta')
</section>
@endsection
