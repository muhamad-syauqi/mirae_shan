<?php

use App\Models\User;

if (! function_exists('home_for')) {
    /** Halaman awal setelah login sesuai peran. */
    function home_for(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'scanner' => route('scanner.index'),
            default => route('dashboard'),
        };
    }
}

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp '.number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl($date, string $format = 'j F Y'): string
    {
        return $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat($format) : '-';
    }
}

if (! function_exists('redirect_to_current')) {
    /** Arahkan menu sidebar ke undangan yang sedang aktif milik customer. */
    function redirect_to_current(string $route)
    {
        $query = \App\Models\Invitation::where('user_id', auth()->id());
        $inv = (($id = session('current_invitation')) ? (clone $query)->find($id) : null) ?? $query->latest()->first();

        return $inv
            ? redirect()->route($route, $inv)
            : redirect()->route('invitations.create')->with('error', 'Buat undangan terlebih dahulu.');
    }
}
