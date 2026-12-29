<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationConfig;
use Illuminate\Database\Seeder;

class BaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@mirae.test'], [
            'name' => 'Admin Mirae.shan', 'password' => 'password', 'role' => 'admin', 'is_active' => true,
        ]);

        $packages = [
            ['Gratis', 0, 25, 30, ['Maks. 25 tamu', 'Aktif 30 hari', 'Semua template dasar', 'QR check-in']],
            ['Basic', 149000, 100, 90, ['Maks. 100 tamu', 'Aktif 90 hari', 'Semua template', 'QR check-in & statistik']],
            ['Premium', 299000, 300, 180, ['Maks. 300 tamu', 'Aktif 180 hari', 'Semua template', 'Galeri & musik', 'Petugas scanner']],
            ['Eksklusif', 499000, 1000, 365, ['Maks. 1.000 tamu', 'Aktif 365 hari', 'Prioritas dukungan', 'Petugas scanner tanpa batas']],
        ];
        foreach ($packages as [$name, $price, $guests, $days, $features]) {
            Package::updateOrCreate(['name' => $name], [
                'price' => $price, 'max_guests' => $guests, 'active_days' => $days, 'features' => $features, 'is_active' => true,
            ]);
        }

        // [nama, slug, kategori, tagline, premium, warna, font, jumlah section aktif]
        $templates = [
            ['Luxury', 'luxury', 'luxury', 'Premium', true, '#A98538', 'Playfair Display', 8],
            ['Minimalist', 'minimalist', 'minimalist', 'Modern', false, '#4A3B35', 'Montserrat', 7],
            ['Classic', 'classic', 'classic', 'Elegan', false, '#14291F', 'Cormorant Garamond', 8],
            ['Floral', 'floral', 'floral', 'Romantis', false, '#9B3D52', 'Dancing Script', 7],
            ['Bohemian', 'bohemian', 'bohemian', 'Natural', false, '#B5683F', 'Dancing Script', 6],
            ['Rustic', 'rustic', 'rustic', 'Vintage', false, '#C99A66', 'Lora', 7],
            ['Modern', 'modern', 'modern', 'Simple', false, '#F26B5B', 'Montserrat', 6],
            ['Blue Floral', 'blue-floral', 'floral', 'Fresh', false, '#4A74B8', 'Dancing Script', 7],
        ];

        $order = array_keys(config('mirae.sections'));
        $required = ['hero', 'event', 'rsvp', 'closing'];
        foreach ($templates as [$name, $slug, $cat, $tag, $premium, $color, $font, $count]) {
            // Urutan prioritas section tambahan: tentang & buku tamu lebih dulu.
            $optional = ['about', 'guestbook', 'countdown', 'gallery', 'love_story', 'location'];
            $enabledOptional = array_slice($optional, 0, max(0, $count - count($required)));
            $sections = [];
            foreach ($order as $key) {
                $sections[] = ['key' => $key, 'enabled' => in_array($key, $required, true) || in_array($key, $enabledOptional, true)];
            }

            Template::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'category' => $cat, 'tagline' => $tag, 'is_premium' => $premium, 'is_active' => true,
                'default_config' => [
                    'theme' => ['color' => $color, 'font' => $font, 'variant' => $slug === 'blue-floral' ? 'blue' : $cat, 'background' => null],
                    'sections' => InvitationConfig::normalizeSections($sections),
                ],
            ]);
        }

        $faqs = [
            ['Bagaimana cara membuat undangan?', 'Pilih template di katalog, isi nama mempelai dan tanggal, lalu sesuaikan konten lewat editor visual. Klik Simpan untuk menyimpan dan Publikasikan saat sudah siap.'],
            ['Bagaimana cara menambah tamu?', 'Buka menu Daftar Tamu, lalu tambah satu per satu atau impor dari file Excel (.xlsx) atau .csv. Unduh templatenya dari tombol Import Excel.'],
            ['Bagaimana tamu check-in di hari acara?', 'Setiap tamu punya QR unik. Petugas memindainya lewat halaman Scanner atau aplikasi WOScan. QR hanya berlaku satu kali scan.'],
            ['Apa bedanya Reguler, VIP, dan VVIP?', 'Itu tingkat tamu yang tampil pada layar scanner sehingga petugas bisa mengarahkan tamu ke area yang sesuai.'],
            ['Bagaimana pembayaran paket berbayar?', 'Pilih paket pada undangan Anda, lakukan transfer sesuai nominal pesanan, lalu admin akan mengonfirmasi dan paket otomatis aktif.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['answer' => $a, 'sort_order' => $i, 'is_published' => true]);
        }
    }
}
