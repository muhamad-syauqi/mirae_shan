<?php

return [
    // Pendaftaran akun baru. Akun pertama selalu boleh mendaftar; setelah itu tutup kecuali diaktifkan di .env
    'registration_open' => env('REGISTRATION_OPEN', false),

    // Tema siap pakai: nama => [warna utama, warna aksen, gaya huruf]
    'themes' => [
        'Sage Garden'   => ['#6b7c4b', '#c0586f', 'serif'],
        'Blush Rose'    => ['#c0586f', '#b08d57', 'script'],
        'Java Maroon'   => ['#7b2d45', '#c9a24b', 'serif'],
        'Midnight Gold' => ['#1f2937', '#c9a24b', 'sans'],
    ],
];