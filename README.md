# Mirae.shan — Platform Undangan Pernikahan Digital

Laravel 12 + Blade + Tailwind 4 + Alpine.js. Database MySQL (SQLite juga bisa untuk pengembangan).
Implementasi dari dokumen *Rancangan Fitur & Aktor* dan *Rancangan Implementasi Laravel*, dengan 16 tabel dan tampilan mengikuti desain Figma.

## Fitur

| Aktor | Fitur |
| --- | --- |
| Pengunjung | Landing page, katalog template (filter kategori + cari), detail template, harga, FAQ |
| Customer | Dashboard, buat undangan dari template, **editor visual** (section on/off + urutan, warna, font, hero, love story, acara, galeri, musik, pratinjau langsung), daftar tamu (tambah/edit/hapus, cari, filter, impor `.xlsx`/`.csv`, ekspor, kirim WhatsApp), QR tamu (SVG/PNG), statistik kehadiran, moderasi ucapan, akun petugas scanner, pilih paket & pembayaran, pengaturan akun, bantuan |
| Tamu | Tautan pribadi `/undangan/{slug}?to={token}` (sapaan nama), RSVP, buku tamu, halaman QR `/qr/{token}` |
| Petugas scanner | Halaman `/scanner` (kamera via BarcodeDetector + input manual) dan REST API untuk WOScan |
| Admin | Dashboard, kelola template, paket, customer, undangan, pembayaran (konfirmasi), FAQ, laporan + ekspor CSV |

## Menjalankan

```bash
composer install
npm install && npm run build      # atau: npm run dev

cp .env.example .env
php artisan key:generate
# atur DB_* di .env (MySQL), lalu:
php artisan migrate --seed         # APP_ENV=local juga memuat data demo
php artisan storage:link
php artisan serve
```

Akun (kata sandi semua: `password`; akun demo hanya ada bila `APP_ENV=local`):

| Peran | Email |
| --- | --- |
| Admin | `admin@mirae.test` (selalu dibuat) |
| Customer | `andi@mirae.test` |
| Petugas scanner | `petugas@mirae.test` |

**Ganti kata sandi admin sebelum produksi.**

Tes otomatis: `vendor/bin/phpunit` (58 tes, memakai SQLite in-memory).

## Struktur database

Sesuai `Tabel Database Mirae.shan`, ditambah penyesuaian dari desain Figma:

- `guests.group` (keluarga / teman / rekan_kerja / lainnya) untuk tampilan dan statistik, `guests.tier` (reguler / vip / vvip) untuk scanner
- `invitations.wedding_date`, `users.avatar`, `templates.tagline`, `templates.is_premium`, kategori template diperluas (modern, bohemian, rustic)
- Tabel tambahan: `invitation_staff`, `invitation_views`, `faqs`, dan `personal_access_tokens` (Sanctum)

Status kehadiran disimpan di satu tempat: `guests.checked_in_at`. `scan_logs` hanya riwayat.

## Check-in dan QR

- Isi QR adalah token acak 40 karakter (`guest_qr_codes.token`). Opsional `MIRAE_QR_BASE_URL` menjadikannya URL.
- **QR berlaku satu kali scan.** Scan kedua dicatat `duplicate`. Check-in dilindungi transaksi + `lockForUpdate`.
- Scanner menerima token, URL yang berakhir dengan token, atau kode tamu (`TS-001`, input manual petugas).
- "Buat QR baru" pada halaman QR membatalkan QR lama.

## REST API untuk WOScan

Autentikasi memakai token Sanctum (akun `scanner` atau `customer`).

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/login` | `email`, `password`, `device_name` → `token` |
| GET | `/api/me`, POST `/api/logout` | |
| GET | `/api/invitations` | Undangan yang boleh di-scan |
| GET | `/api/invitations/{id}/guests` | Daftar tamu + `token` QR + tier (untuk sinkronisasi/offline) |
| POST | `/api/invitations/{id}/scan` | Body `{"value": "..."}` → 200 `success`, 409 `duplicate`, 404 `invalid` |

Kirim header `Authorization: Bearer <token>` dan `Accept: application/json`.
Aplikasi WOScan yang sekarang mencocokkan kode tamu secara lokal/Firebase perlu diarahkan ke endpoint ini (atau mengirim token QR ke `/scan`). MySQL menjadi sumber data utama.

## Aturan bisnis

- Undangan baru berstatus `draft`. **Publikasi membutuhkan paket aktif.** Paket Gratis (25 tamu) aktif otomatis; paket berbayar menunggu konfirmasi admin (belum ada payment gateway).
- Kuota tamu mengikuti paket (tanpa paket: 25). Masa aktif undangan dihitung dari tanggal publikasi.
- Impor tamu memakai pembaca XLSX bawaan (sheet pertama) tanpa library tambahan. Kolom: `Nama` (wajib), `Telepon`, `Kategori`, `Tier`, `Meja`.
- Grafik statistik menampilkan RSVP per hari. "Hadir / Belum hadir" pada daftar tamu dan kartu statistik berasal dari check-in.

## Catatan

- Gambar thumbnail template dibuat otomatis dari warna tema bila belum ada unggahan (Admin → Kelola Template).
- Font undangan dimuat dari Google Fonts; tanpa internet akan memakai font cadangan.
- Perbedaan tampilan antar template saat ini berupa palet, font, dan gaya kartu (`variant`). Layout lain per template bisa ditambah di `resources/views/invitation`.
- Belum ada: payment gateway, pengiriman WhatsApp otomatis (tersedia tombol tautan wa.me), dan tampilan scanner offline.
