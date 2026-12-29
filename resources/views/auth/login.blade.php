@extends('layouts.base')
@section('title', 'Masuk')
@section('body')
<div class="flex min-h-screen">
    @include('partials.auth-aside')
    <div class="flex flex-1 items-center justify-center p-6">
        <div class="card w-full max-w-sm p-8 shadow-lg">
            <a href="{{ route('home') }}" class="mb-6 block lg:hidden"><x-logo :dark="true" /></a>
            <h1 class="font-serif text-3xl font-bold text-forest-900">Selamat Datang</h1>
            <p class="mt-2 text-sm text-slate-500">Masuk untuk mengelola undanganmu.</p>
            <div class="mt-6"><x-flash /></div>
            <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="input">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300"> Ingat saya</label>
                <button class="btn-gold w-full">Masuk</button>
            </form>
            <p class="mt-5 text-center text-sm"><a href="{{ route('register') }}" class="font-semibold text-gold-700 hover:underline">Belum punya akun? Daftar</a></p>
        </div>
    </div>
</div>
@endsection
