@extends('layouts.base')
@section('title', 'Daftar')
@section('body')
<div class="flex min-h-screen">
    @include('partials.auth-aside')
    <div class="flex flex-1 items-center justify-center p-6">
        <div class="card w-full max-w-sm p-8 shadow-lg">
            <a href="{{ route('home') }}" class="mb-6 block lg:hidden"><x-logo :dark="true" /></a>
            <h1 class="font-serif text-3xl font-bold text-forest-900">Buat Akun</h1>
            <p class="mt-2 text-sm text-slate-500">Buat undangan pertamamu.</p>
            <div class="mt-6"><x-flash /></div>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
            @foreach ([['name','Nama lengkap','text','name'],['email','Email','email','email'],['phone','No. WhatsApp (opsional)','tel','tel'],['password','Kata sandi (min. 8 karakter)','password','new-password'],['password_confirmation','Ulangi kata sandi','password','new-password']] as [$f,$l,$t,$ac])
                <div>
                    <label class="label" for="{{ $f }}">{{ $l }}</label>
                    <input id="{{ $f }}" name="{{ $f }}" type="{{ $t }}" autocomplete="{{ $ac }}" value="{{ in_array($t, ['password']) ? '' : old($f) }}" @if(! in_array($f, ['phone'])) required @endif class="input">
                    @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <button class="btn-gold w-full">Daftar</button>
        </form>
            <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-gold-700 hover:underline">Sudah punya akun? Masuk</a></p>
        </div>
    </div>
</div>
@endsection
