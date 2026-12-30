@extends('layouts.base')

@php
    $user = auth()->user();
    $current = $user->isCustomer() ? (session('current_invitation') ? \App\Models\Invitation::where('user_id', $user->id)->find(session('current_invitation')) : null) : null;
    if ($user->isAdmin()) {
        $menu = [
            ['Dashboard', 'admin.dashboard', 'home', 'admin.dashboard'],
            ['Kelola Template', 'admin.templates.index', 'layout', 'admin.templates.*'],
            ['Kelola Paket', 'admin.packages.index', 'tag', 'admin.packages.*'],
            ['Kelola Customer', 'admin.customers.index', 'users', 'admin.customers.*'],
            ['Kelola Undangan', 'admin.invitations.index', 'list', 'admin.invitations.*'],
            ['Kelola Pembayaran', 'admin.payments.index', 'card', 'admin.payments.*'],
            ['FAQ', 'admin.faqs.index', 'help', 'admin.faqs.*'],
            ['Laporan', 'admin.report', 'chart', 'admin.report*'],
            ['Pengaturan', 'admin.profile.edit', 'cog', 'admin.profile.*'],
        ];
    } else {
        $menu = [
            ['Dashboard', 'dashboard', 'home', 'dashboard'],
            ['Undangan Saya', 'invitations.index', 'list', 'invitations.index|invitations.create|invitations.editor|invitations.package|staff.*|wishes.*'],
            ['Template', 'my-templates.index', 'layout', 'my-templates.*'],
            ['Daftar Tamu', 'menu.guests', 'users', 'guests.*|menu.guests'],
            ['QR Code', 'menu.qr', 'qr', 'qr.*|menu.qr'],
            ['Statistik', 'menu.stats', 'chart', 'stats.*|menu.stats'],
            ['Scanner', 'scanner.index', 'scan', 'scanner.*'],
            ['Pembayaran', 'payments.index', 'card', 'payments.*'],
            ['Pengaturan', 'profile.edit', 'cog', 'profile.*'],
            ['Bantuan', 'help', 'help', 'help'],
        ];
    }
@endphp

@section('body')
<div class="flex min-h-screen" x-data="{ nav: false }">
    <div class="fixed inset-0 z-30 bg-black/40 lg:hidden" x-show="nav" x-cloak @click="nav = false"></div>
    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-forest-900 text-slate-200 transition lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
           :class="nav ? '!translate-x-0' : ''">
        <div class="px-5 pt-6"><a href="{{ route('home') }}"><x-logo /></a></div>

        <div class="mx-5 mt-6 flex items-center gap-3">
            <img src="{{ $user->avatar_url }}" alt="" class="h-11 w-11 rounded-full object-cover">
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold text-white">{{ $user->name }}</div>
                <div class="text-xs text-slate-400">{{ $user->role_label }}</div>
            </div>
        </div>

        <nav class="mt-6 flex-1 space-y-1 px-3 pb-4">
            @foreach ($menu as [$label, $route, $icon, $match])
                @php $on = collect(explode('|', $match))->contains(fn ($m) => request()->routeIs($m)); @endphp
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ $on ? 'bg-gold-600 font-semibold text-white' : 'text-slate-300 hover:bg-white/5' }}">
                    <x-icon :name="$icon" class="h-[18px] w-[18px]" /> {{ $label }}
                </a>
            @endforeach
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 p-3">@csrf
            <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5"><x-icon name="out" class="h-[18px] w-[18px]" /> Keluar</button>
        </form>
    </aside>

    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
            <button @click="nav = true" aria-label="Menu"><x-icon name="menu" class="h-6 w-6" /></button>
            <x-logo :dark="true" class="!text-xl" />
            <span class="w-6"></span>
        </div>
        <main class="mx-auto max-w-6xl px-4 py-6 lg:px-8 lg:py-8">
            <x-flash />
            @yield('content')
        </main>
    </div>
</div>
@endsection
