@extends('layouts.base')

@section('body')
<header class="sticky top-0 z-30 bg-forest-900 text-white" x-data="{ open: false }">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" aria-label="Mirae.shan"><x-logo /></a>
        <nav class="hidden items-center gap-7 text-sm font-medium text-slate-200 md:flex">
            <a href="{{ route('home') }}" class="hover:text-gold-500">Beranda</a>
            <a href="{{ route('templates.index') }}" class="hover:text-gold-500">Template</a>
            <a href="{{ route('features') }}" class="hover:text-gold-500">Fitur</a>
            <a href="{{ route('pricing') }}" class="hover:text-gold-500">Harga</a>
            <a href="{{ route('about') }}" class="hover:text-gold-500">Tentang Kami</a>
        </nav>
        <div class="hidden items-center gap-2 md:flex">
            @auth
                <a href="{{ home_for(auth()->user()) }}" class="btn-gold btn-sm">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-gold btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-sm border border-white/30 text-white">Daftar Gratis</a>
            @endauth
        </div>
        <button class="md:hidden" @click="open = !open" aria-label="Menu"><x-icon name="menu" class="h-6 w-6" /></button>
    </div>
    <div class="border-t border-white/10 px-4 py-3 md:hidden" x-show="open" x-cloak>
        <div class="flex flex-col gap-3 text-sm font-medium">
            <a href="{{ route('features') }}">Fitur</a>
            <a href="{{ route('templates.index') }}">Template</a>
            <a href="{{ route('pricing') }}">Harga</a>
            <a href="{{ route('about') }}">Tentang Kami</a>
            @auth <a href="{{ home_for(auth()->user()) }}" class="btn-gold btn-sm">Buka Dashboard</a>
            @else <a href="{{ route('login') }}" class="btn-gold btn-sm">Masuk</a><a href="{{ route('register') }}" class="btn btn-sm border border-white/30 text-white">Daftar Gratis</a> @endauth
        </div>
    </div>
</header>

<main>
    <div class="mx-auto max-w-6xl px-4 pt-4"><x-flash /></div>
    @yield('content')
</main>

<footer class="mt-20 bg-forest-900 text-slate-300">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-3">
        <div>
            <x-logo />
            <p class="mt-3 text-sm text-slate-400">Undangan pernikahan digital dengan editor visual, QR check-in, dan statistik kehadiran.</p>
        </div>
        <div class="text-sm">
            <div class="mb-3 font-semibold text-white">Jelajahi</div>
            <ul class="space-y-2"><li><a href="{{ route('templates.index') }}" class="hover:text-white">Template</a></li><li><a href="{{ route('pricing') }}" class="hover:text-white">Harga</a></li><li><a href="{{ route('about') }}" class="hover:text-white">Tentang & FAQ</a></li></ul>
        </div>
        <div class="text-sm">
            <div class="mb-3 font-semibold text-white">Akun</div>
            <ul class="space-y-2"><li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li><li><a href="{{ route('register') }}" class="hover:text-white">Daftar</a></li></ul>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-slate-500">&copy; {{ date('Y') }} Mirae.shan. Semua hak dilindungi.</div>
</footer>
@endsection
