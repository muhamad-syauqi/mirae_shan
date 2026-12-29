@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="bg-gradient-to-b from-gold-100 to-cream">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-12 md:grid-cols-2 md:py-20">
        <div>
            <img src="{{ asset('images/logo-welcome.jpg') }}" alt="Mirae.shan" class="w-56 mix-blend-multiply">
            <h1 class="mt-8 font-serif text-4xl italic leading-tight text-forest-900 md:text-5xl">Abadikan Momen Terindah Anda</h1>
            <p class="mt-5 max-w-md font-serif text-lg italic text-slate-700">Bersama Mirae.shan, setiap undangan menjadi lebih dari sekadar pesan, tetapi sebuah cerita cinta yang tak terlupakan.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn-gold">Mulai Sekarang</a>
                <a href="{{ route('templates.index') }}" class="btn-outline">Lihat Template</a>
            </div>
        </div>
        <img src="{{ asset('images/hero.jpg') }}" alt="Contoh undangan digital di ponsel" class="w-full rounded-3xl shadow-xl">
    </div>
</section>

<section id="fitur" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-14">
    <h2 class="text-center font-serif text-3xl font-bold text-forest-900">Semua yang Anda butuhkan</h2>
    <div class="mt-10 grid gap-5 md:grid-cols-3">
        @foreach ([
            ['layout','Editor visual','Atur section, warna, font, cerita cinta, galeri, dan musik tanpa menulis kode.'],
            ['qr','QR check-in','Setiap tamu punya QR unik yang hanya berlaku satu kali scan.'],
            ['chart','Statistik kehadiran','Pantau RSVP, tamu hadir, dan kunjungan undangan secara langsung.'],
            ['users','Daftar tamu & impor Excel','Tambah tamu satu per satu atau impor dari file Excel/CSV.'],
            ['chat','Buku tamu','Tamu mengirim ucapan dan doa, Anda yang memilih mana yang tampil.'],
            ['scan','Scanner petugas','Petugas gerbang memindai QR dari ponsel atau aplikasi WOScan.'],
        ] as [$icon,$title,$text])
            <div class="card p-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gold-100 text-gold-700"><x-icon :name="$icon" /></div>
                <h3 class="mt-4 font-semibold text-slate-900">{{ $title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="flex items-end justify-between">
        <h2 class="font-serif text-3xl font-bold text-forest-900">Template pilihan</h2>
        <a href="{{ route('templates.index') }}" class="text-sm font-semibold text-gold-700 hover:underline">Lihat semua</a>
    </div>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($templates as $t) @include('partials.template-card', ['template' => $t]) @endforeach
    </div>
</section>

<section class="mx-auto max-w-4xl px-4 py-10">
    <div class="rounded-2xl bg-forest-900 px-8 py-12 text-center text-white">
        <h2 class="font-serif text-3xl">Siap membuat undangan Anda?</h2>
        <p class="mt-3 text-slate-300">Daftar gratis dan mulai dengan paket Gratis untuk 25 tamu.</p>
        <a href="{{ route('register') }}" class="btn-gold mt-6">Buat Undangan Sekarang</a>
    </div>
</section>
@endsection
