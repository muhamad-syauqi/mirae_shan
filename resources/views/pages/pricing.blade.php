@extends('layouts.public')
@section('title', 'Harga')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    @include('partials.heading', ['title' => 'Harga', 'text' => 'Pilih paket yang sesuai untuk hari bahagiamu. Bayar sekali per undangan.'])
    <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($packages as $p)
            <div class="card flex flex-col p-6 {{ $p->name === 'Premium' ? 'ring-2 ring-gold-600' : '' }}">
                @if ($p->name === 'Premium')<span class="badge mb-3 self-start bg-gold-100 text-gold-700">Paling populer</span>@endif
                <img src="{{ asset('images/templates/'.['luxury','floral','classic','minimalist'][$loop->index % 4].'.jpg') }}" alt="" class="mb-4 h-40 w-full rounded-lg object-cover">
                <h3 class="text-lg font-bold">{{ $p->name }}</h3>
                <div class="mt-3 font-serif text-3xl font-bold text-gold-700">{{ $p->price > 0 ? rupiah($p->price) : 'Gratis' }}</div>
                <ul class="mt-5 flex-1 space-y-2 text-sm text-slate-600">
                    @foreach ($p->features ?? [] as $f)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />{{ $f }}</li>@endforeach
                </ul>
                <a href="{{ auth()->check() && auth()->user()->isCustomer() ? route('invitations.index') : route('register') }}" class="btn-dark mt-6">Pilih Paket</a>
            </div>
        @endforeach
    </div>

    @include('partials.cta')
</section>
@endsection
