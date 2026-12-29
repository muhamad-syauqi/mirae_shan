<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Package;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class GuestTest extends TestCase
{
    public function test_add_guest_generates_code_and_unique_qr(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);

        $this->actingAs($c)->post(route('guests.store', $inv), ['name' => 'Budi', 'group' => 'teman', 'tier' => 'vip', 'table_number' => 'A1'])->assertRedirect();
        $this->actingAs($c)->post(route('guests.store', $inv), ['name' => 'Siti', 'group' => 'keluarga', 'tier' => 'reguler']);

        $guests = $inv->guests()->with('qr')->get();
        $this->assertSame(['TS-001', 'TS-002'], $guests->pluck('guest_code')->all());
        $this->assertCount(2, $guests->pluck('qr.token')->unique());
        $this->assertSame(40, strlen($guests[0]->qr->token));
    }

    public function test_guest_validation(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($c)->post(route('guests.store', $inv), ['name' => '', 'group' => 'x', 'tier' => 'y'])->assertSessionHasErrors(['name', 'group', 'tier']);
    }

    public function test_quota_enforced(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c, [], null); // uji coba: 25 tamu
        for ($i = 0; $i < 25; $i++) {
            $this->guest($inv, ['name' => "Tamu $i"]);
        }
        $this->actingAs($c)->post(route('guests.store', $inv), ['name' => 'Ke-26', 'group' => 'teman', 'tier' => 'reguler'])->assertSessionHas('error');
        $this->assertSame(25, $inv->guests()->count());
    }

    public function test_update_delete_and_scoping(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $g = $this->guest($inv);

        $this->actingAs($c)->put(route('guests.update', [$inv, $g]), ['name' => 'Budi Baru', 'group' => 'teman', 'tier' => 'vvip'])->assertRedirect();
        $this->assertSame('vvip', $g->fresh()->tier);

        $otherInv = $this->invitation($c);
        $this->actingAs($c)->put(route('guests.update', [$otherInv, $g]), ['name' => 'X', 'group' => 'teman', 'tier' => 'vip'])->assertNotFound();

        $this->actingAs($c)->delete(route('guests.destroy', [$inv, $g]))->assertRedirect();
        $this->assertDatabaseMissing('guests', ['id' => $g->id]);
    }

    public function test_search_and_filter(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->guest($inv, ['name' => 'Ahmad Fauzi', 'group' => 'keluarga']);
        $this->guest($inv, ['name' => 'Dewi Lestari', 'group' => 'teman']);

        $this->actingAs($c)->get(route('guests.index', [$inv, 'q' => 'Ahmad']))->assertSee('Ahmad Fauzi')->assertDontSee('Dewi Lestari');
        $this->actingAs($c)->get(route('guests.index', [$inv, 'grup' => 'teman']))->assertSee('Dewi Lestari')->assertDontSee('Ahmad Fauzi');
    }

    public function test_bulk_delete(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $a = $this->guest($inv);
        $b = $this->guest($inv, ['name' => 'B']);
        $foreign = $this->guest($this->invitation($this->customer()), ['name' => 'Asing']);

        $this->actingAs($c)->delete(route('guests.bulk-destroy', $inv), ['ids' => [$a->id, $foreign->id]])->assertRedirect();
        $this->assertDatabaseMissing('guests', ['id' => $a->id]);
        $this->assertDatabaseHas('guests', ['id' => $b->id]);
        $this->assertDatabaseHas('guests', ['id' => $foreign->id]);
    }

    public function test_import_csv_maps_columns_and_normalizes(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $csv = "Nama,Telepon,Kategori,Tier,Meja\nBudi Santoso,0812-3456-7890,Keluarga,VIP,A1\nSiti Rahma,081298765432,Rekan Kerja,Entah,B2\n,0811,Teman,Reguler,C3\nDewi,,Aneh,vvip,\n";
        $file = UploadedFile::fake()->createWithContent('tamu.csv', $csv);

        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => $file])->assertSessionHas('success');

        $this->assertSame(3, $inv->guests()->count());
        $budi = $inv->guests()->where('name', 'Budi Santoso')->first();
        $this->assertSame(['081234567890', 'keluarga', 'vip', 'A1'], [$budi->phone, $budi->group, $budi->tier, $budi->table_number]);
        $siti = $inv->guests()->where('name', 'Siti Rahma')->first();
        $this->assertSame(['rekan_kerja', 'reguler'], [$siti->group, $siti->tier]);
        $dewi = $inv->guests()->where('name', 'Dewi')->first();
        $this->assertSame(['lainnya', 'vvip'], [$dewi->group, $dewi->tier]);
        $this->assertNotNull($budi->qr);
    }

    public function test_import_semicolon_csv_and_missing_name_column(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => UploadedFile::fake()->createWithContent('a.csv', "Nama;Telepon\nAni;0811\n")])->assertSessionHas('success');
        $this->assertSame(1, $inv->guests()->count());

        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => UploadedFile::fake()->createWithContent('b.csv', "Foo,Bar\n1,2\n")])->assertSessionHas('error');
        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => UploadedFile::fake()->createWithContent('c.pdf', 'x')])->assertSessionHas('error');
    }

    public function test_import_xlsx(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $path = tempnam(sys_get_temp_dir(), 'x').'.xlsx';
        $zip = new \ZipArchive();
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><si><t>Nama</t></si><si><t>Kategori</t></si><si><t>Rina Wulandari</t></si><si><t>Teman</t></si></sst>');
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'
            .'<row r="1"><c r="A1" t="s"><v>0</v></c><c r="B1" t="s"><v>1</v></c></row>'
            .'<row r="2"><c r="A2" t="s"><v>2</v></c><c r="B2" t="s"><v>3</v></c></row></sheetData></worksheet>');
        $zip->close();

        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => new UploadedFile($path, 'tamu.xlsx', null, null, true)])->assertSessionHas('success');
        $g = $inv->guests()->first();
        $this->assertSame(['Rina Wulandari', 'teman'], [$g->name, $g->group]);
    }

    public function test_import_respects_quota(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c, [], null);
        $rows = "Nama\n".collect(range(1, 40))->map(fn ($i) => "Tamu $i")->implode("\n");
        $this->actingAs($c)->post(route('guests.import', $inv), ['file' => UploadedFile::fake()->createWithContent('t.csv', $rows)]);
        $this->assertSame(25, $inv->guests()->count());
    }

    public function test_export_and_template_download(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->guest($inv, ['name' => 'Budi "Si Bos"']);
        $this->actingAs($c)->get(route('guests.export', $inv))->assertOk()->assertSee('Budi ""Si Bos""', false);
        $this->actingAs($c)->get(route('guests.template'))->assertOk()->assertSee('Nama,Telepon');
    }

    public function test_qr_pages_and_regenerate_invalidates_old_token(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $g = $this->guest($inv);
        $old = $g->qr->token;

        $this->actingAs($c)->get(route('qr.index', $inv))->assertOk()->assertSee('<svg', false);
        $this->actingAs($c)->get(route('qr.svg', [$inv, $g]))->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
        $this->get(route('qr.guest', $old))->assertOk()->assertSee($g->name);

        $this->actingAs($c)->post(route('qr.regenerate', [$inv, $g]))->assertRedirect();
        $this->assertNotSame($old, $g->qr()->first()->token);
        $this->get(route('qr.guest', $old))->assertNotFound();
    }

    public function test_sidebar_menu_redirects_to_current_invitation(): void
    {
        $c = $this->customer();
        $this->actingAs($c)->get('/app/tamu')->assertRedirect(route('invitations.create'));
        $inv = $this->invitation($c);
        $this->actingAs($c)->get('/app/tamu')->assertRedirect(route('guests.index', $inv));
        $this->actingAs($c)->get('/app/statistik')->assertRedirect(route('stats.show', $inv));
    }

    public function test_stats_page_renders_with_data(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $g = $this->guest($inv, ['group' => 'teman']);
        $g->forceFill(['checked_in_at' => now()])->save();
        $g->rsvp()->create(['status' => 'hadir', 'total_person' => 2, 'responded_at' => now()]);
        $this->actingAs($c)->get(route('stats.show', $inv))->assertOk()->assertSee('100%')->assertSee('Teman');
    }
}
