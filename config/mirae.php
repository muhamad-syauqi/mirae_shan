<?php

return [
    'sections' => [
        'hero' => 'Hero',
        'about' => 'Tentang Kami',
        'countdown' => 'Countdown',
        'love_story' => 'Love Story',
        'event' => 'Detail Acara',
        'gallery' => 'Galeri',
        'location' => 'Lokasi',
        'rsvp' => 'RSVP',
        'guestbook' => 'Buku Tamu',
        'closing' => 'Penutup',
    ],

    'swatches' => ['#A98538', '#9B3D52', '#14291F', '#3B5B8C', '#7A8F6A', '#4A3B35'],

    // Rekening pembayaran paket. Gambar QRIS: simpan di public/images/qris.png.
    'payment' => [
        'bank' => 'Krom Bank',
        'account_number' => '770004642727',
        'account_name' => 'Susi Duri Kurniasari',
        'qris' => 'images/qris.png',
    ],

    'fonts' => ['Playfair Display', 'Cormorant Garamond', 'Lora', 'Montserrat', 'Dancing Script'],

    'categories' => [
        'luxury' => 'Luxury',
        'minimalist' => 'Minimalist',
        'classic' => 'Classic',
        'floral' => 'Floral',
        'modern' => 'Modern',
        'bohemian' => 'Bohemian',
        'rustic' => 'Rustic',
    ],

    'groups' => [
        'keluarga' => 'Keluarga',
        'teman' => 'Teman',
        'rekan_kerja' => 'Rekan Kerja',
        'lainnya' => 'Lainnya',
    ],

    'tiers' => [
        'reguler' => 'Reguler',
        'vip' => 'VIP',
        'vvip' => 'VVIP',
    ],

    'event_types' => [
        'akad' => 'Akad Nikah',
        'resepsi' => 'Resepsi',
        'lainnya' => 'Acara Lainnya',
    ],

    'rsvp_status' => [
        'hadir' => 'Hadir',
        'tidak_hadir' => 'Tidak Hadir',
        'ragu' => 'Masih Ragu',
    ],

    // Dasar URL untuk isi QR (opsional). Kosong = hanya token.
    'qr_base_url' => env('MIRAE_QR_BASE_URL', ''),
];
