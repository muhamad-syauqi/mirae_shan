<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\GuestWish;
use App\Models\Invitation;
use App\Models\InvitationView;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Rsvp;
use App\Models\ScanLog;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2027);

        $customer = User::updateOrCreate(['email' => 'andi@mirae.test'], [
            'name' => 'Andi Pratama', 'phone' => '081234567890', 'password' => 'password', 'role' => 'customer',
        ]);
        $scanner = User::updateOrCreate(['email' => 'petugas@mirae.test'], [
            'name' => 'Petugas Gerbang', 'password' => 'password', 'role' => 'scanner',
        ]);

        $premium = Package::where('name', 'Premium')->first();
        $basic = Package::where('name', 'Basic')->first();

        $andi = $this->invitation($customer, 'luxury', 'Andi', 'Sarah', '2027-05-20', 'published', $premium, 'Bapak Hadi & Ibu Ratna', 'Bapak Joko & Ibu Wati');
        $this->invitation($customer, 'floral', 'Rizky', 'Dinda', '2027-06-15', 'published', $basic);
        $this->invitation($customer, 'minimalist', 'Budi', 'Sari', '2027-07-10', 'draft', null);

        $andi->staff()->syncWithoutDetaching([$scanner->id]);
        Payment::firstOrCreate(['order_code' => 'MS-DEMO-0001'], [
            'user_id' => $customer->id, 'package_id' => $premium->id, 'invitation_id' => $andi->id,
            'amount' => $premium->price, 'method' => 'transfer', 'status' => 'paid', 'paid_at' => now()->subDays(20),
        ]);

        $this->guests($andi, $scanner, 150, 98);

        foreach ([
            ['Keluarga Besar Wijaya', 'Selamat menempuh hidup baru, semoga sakinah mawaddah warahmah.'],
            ['Dewi Lestari', 'Bahagia selalu untuk Andi & Sarah!'],
            ['Ahmad Fauzi', 'Barakallahu lakuma wa baraka alaikuma wa jama\'a bainakuma fii khair.'],
        ] as [$n, $m]) {
            GuestWish::create(['invitation_id' => $andi->id, 'sender_name' => $n, 'message' => $m]);
        }
    }

    private function invitation(User $user, string $tpl, string $groom, string $bride, string $date, string $status, ?Package $pkg, ?string $gp = null, ?string $bp = null): Invitation
    {
        $slug = strtolower("$groom-$bride");
        if ($existing = Invitation::where('slug', $slug)->first()) {
            return $existing;
        }

        $inv = Invitation::create([
            'user_id' => $user->id, 'template_id' => Template::where('slug', $tpl)->value('id'),
            'package_id' => $pkg?->id, 'title' => "$groom & $bride", 'slug' => $slug,
            'groom_name' => $groom, 'bride_name' => $bride, 'groom_parents' => $gp, 'bride_parents' => $bp,
            'wedding_date' => $date, 'status' => $status, 'published_at' => $status === 'published' ? now()->subDays(25) : null,
        ]);
        $content = $inv->ensureContent();
        $config = $content->config;
        $config['love_story']['items'] = [
            ['date' => '2019', 'title' => 'Pertama Bertemu', 'text' => 'Kami dipertemukan di sebuah acara kampus dan memulai pertemanan yang hangat.'],
            ['date' => '2023', 'title' => 'Lamaran', 'text' => 'Dengan restu keluarga, kami melangkah ke jenjang yang lebih serius.'],
            ['date' => '2027', 'title' => 'Hari Bahagia', 'text' => 'Kini kami siap memulai perjalanan baru bersama.'],
        ];
        $content->update(['config' => $config]);

        $inv->events()->createMany([
            ['type' => 'akad', 'name' => 'Akad Nikah', 'event_date' => $date, 'start_time' => '08:00', 'end_time' => '10:00',
                'venue_name' => 'Masjid Al-Ikhlas', 'address' => 'Jl. Merdeka No. 10, Bandung', 'maps_url' => 'https://maps.google.com/?q=Masjid+Al-Ikhlas+Bandung'],
            ['type' => 'resepsi', 'name' => 'Resepsi', 'event_date' => $date, 'start_time' => '11:00', 'end_time' => '14:00',
                'venue_name' => 'Gedung Serbaguna', 'address' => 'Jl. Asia Afrika No. 25, Bandung', 'maps_url' => 'https://maps.google.com/?q=Gedung+Serbaguna+Bandung'],
        ]);

        return $inv;
    }

    private function guests(Invitation $inv, User $scanner, int $total, int $present): void
    {
        if ($inv->guests()->exists()) {
            return;
        }

        $first = ['Budi', 'Siti', 'Ahmad', 'Dewi', 'Rizky', 'Nadia', 'Agus', 'Rina', 'Fajar', 'Putri', 'Eko', 'Maya', 'Dimas', 'Lestari', 'Hendra', 'Indah'];
        $last = ['Santoso', 'Rahma', 'Fauzi', 'Lestari', 'Pratama', 'Putri', 'Wijaya', 'Hidayat', 'Saputra', 'Kusuma', 'Nugroho', 'Wulandari'];
        $groups = ['keluarga', 'keluarga', 'teman', 'teman', 'teman', 'rekan_kerja', 'lainnya'];

        for ($i = 0; $i < $total; $i++) {
            $guest = Guest::create([
                'invitation_id' => $inv->id,
                'guest_code' => sprintf('TS-%03d', $i + 1),
                'name' => $first[$i % count($first)].' '.$last[intdiv($i, count($first)) % count($last)],
                'phone' => '0812'.mt_rand(10000000, 99999999),
                'group' => $groups[mt_rand(0, count($groups) - 1)],
                'tier' => $i % 25 === 0 ? 'vvip' : ($i % 7 === 0 ? 'vip' : 'reguler'),
                'table_number' => chr(65 + $i % 8).(1 + intdiv($i, 8) % 6),
            ]);

            if ($i < $present) {
                $at = now()->subDays(1)->setTime(8, 0)->addMinutes($i * 2);
                $guest->forceFill(['checked_in_at' => $at])->save();
                ScanLog::create(['invitation_id' => $inv->id, 'guest_id' => $guest->id, 'scanned_by' => $scanner->id,
                    'scanned_value' => $guest->qr->token, 'result' => 'success', 'scanned_at' => $at]);
            }

            if ($i < 130) {
                $status = $i < 98 ? 'hadir' : (mt_rand(0, 1) ? 'tidak_hadir' : 'ragu');
                Rsvp::create(['guest_id' => $guest->id, 'status' => $status, 'total_person' => $status === 'hadir' ? mt_rand(1, 3) : 1,
                    'responded_at' => now()->subDays(mt_rand(0, 10))->subMinutes(mt_rand(0, 600))]);
            }
        }

        for ($v = 0; $v < 240; $v++) {
            InvitationView::create(['invitation_id' => $inv->id, 'viewed_at' => now()->subDays(mt_rand(0, 20))]);
        }
    }
}
