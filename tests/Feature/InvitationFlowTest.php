<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Package;
use App\Models\Template;
use Tests\TestCase;

class InvitationFlowTest extends TestCase
{
    public function test_create_invitation_makes_content_and_default_events(): void
    {
        $c = $this->customer();
        $res = $this->actingAs($c)->post('/app/undangan', [
            'template_id' => Template::where('slug', 'floral')->value('id'),
            'groom_name' => 'Rizky', 'bride_name' => 'Dinda', 'wedding_date' => '2027-06-15',
        ]);

        $inv = Invitation::where('user_id', $c->id)->firstOrFail();
        $res->assertRedirect(route('invitations.editor', $inv));
        $this->assertSame('rizky-dinda', $inv->slug);
        $this->assertSame('draft', $inv->status);
        $this->assertCount(2, $inv->events);
        $this->assertNotNull($inv->content);
        $this->actingAs($c)->get(route('invitations.editor', $inv))->assertOk()->assertSee('Rizky');
    }

    public function test_slug_is_unique(): void
    {
        $c = $this->customer();
        $data = ['template_id' => Template::first()->id, 'groom_name' => 'Rizky', 'bride_name' => 'Dinda'];
        $this->actingAs($c)->post('/app/undangan', $data);
        $this->actingAs($c)->post('/app/undangan', $data);
        $this->assertEqualsCanonicalizing(['rizky-dinda', 'rizky-dinda-2'], Invitation::pluck('slug')->all());
    }

    public function test_editor_update_saves_config_events_and_ignores_unknown(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $ev = $inv->events()->create(['type' => 'akad', 'name' => 'Akad', 'event_date' => '2027-05-20', 'start_time' => '08:00', 'venue_name' => 'Lama']);
        $inv->events()->create(['type' => 'resepsi', 'name' => 'Resepsi', 'event_date' => '2027-05-20', 'start_time' => '11:00', 'venue_name' => 'Dihapus']);

        $sections = collect(config('mirae.sections'))->keys()->map(fn ($k) => ['key' => $k, 'enabled' => $k !== 'gallery'])->reverse()->values()->all();

        $this->actingAs($c)->putJson(route('invitations.update', $inv), [
            'invitation' => ['title' => 'Judul Baru', 'groom_name' => 'Andi', 'bride_name' => 'Sarah', 'wedding_date' => '2027-05-21'],
            'config' => [
                'theme' => ['color' => '#9B3D52', 'font' => 'Lora'],
                'hero' => ['title' => 'Walimatul Ursy', 'tagline' => 'Halo'],
                'love_story' => ['items' => [['date' => '2020', 'title' => 'Bertemu', 'text' => 'Cerita']]],
                'sections' => $sections,
                'evil' => 'abaikan',
            ],
            'events' => [['id' => $ev->id, 'type' => 'akad', 'name' => 'Akad Nikah', 'event_date' => '2027-05-21', 'start_time' => '09:00', 'venue_name' => 'Masjid Baru', 'maps_url' => 'https://maps.example.com/x']],
        ])->assertOk()->assertJson(['ok' => true]);

        $inv->refresh();
        $this->assertSame('Judul Baru', $inv->title);
        $this->assertSame('2027-05-21', $inv->wedding_date->toDateString());
        $this->assertCount(1, $inv->events);
        $this->assertSame('Masjid Baru', $inv->events->first()->venue_name);
        $cfg = $inv->config;
        $this->assertSame('#9B3D52', $cfg['theme']['color']);
        $this->assertSame('Walimatul Ursy', $cfg['hero']['title']);
        $this->assertSame('Bertemu', $cfg['love_story']['items'][0]['title']);
        $this->assertSame('closing', $cfg['sections'][0]['key']);
        $this->assertFalse(collect($cfg['sections'])->firstWhere('key', 'gallery')['enabled']);
        $this->assertArrayNotHasKey('evil', $inv->content->config);
    }

    public function test_editor_update_validates(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($c)->putJson(route('invitations.update', $inv), [
            'invitation' => ['title' => '', 'groom_name' => 'A', 'bride_name' => 'B'],
            'config' => ['theme' => ['color' => 'merah', 'font' => 'Comic Sans'], 'sections' => []],
        ])->assertUnprocessable()->assertJsonValidationErrors(['invitation.title', 'config.theme.color', 'config.theme.font']);
    }

    public function test_cannot_touch_someone_elses_invitation(): void
    {
        $owner = $this->customer();
        $inv = $this->invitation($owner);
        $other = $this->customer();

        $this->actingAs($other)->get(route('invitations.editor', $inv))->assertNotFound();
        $this->actingAs($other)->get(route('guests.index', $inv))->assertNotFound();
        $this->actingAs($other)->delete(route('invitations.destroy', $inv))->assertNotFound();
        $this->actingAs($other)->get(route('invitations.preview', $inv))->assertNotFound();
        $this->assertDatabaseHas('invitations', ['id' => $inv->id]);
    }

    public function test_publish_requires_package_then_free_package_unlocks(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c, [], null);

        $this->actingAs($c)->post(route('invitations.publish', $inv))->assertRedirect(route('invitations.package', $inv));
        $this->assertSame('draft', $inv->fresh()->status);
        $this->get('/undangan/'.$inv->slug)->assertNotFound();

        $this->actingAs($c)->post(route('invitations.package.store', $inv), ['package_id' => Package::where('name', 'Gratis')->value('id')]);
        $this->assertNotNull($inv->fresh()->package_id);

        $this->post(route('invitations.publish', $inv))->assertRedirect();
        $this->assertSame('published', $inv->fresh()->status);
        $this->get('/undangan/'.$inv->slug)->assertOk()->assertSee('Andi')->assertSee('Sarah');
    }

    public function test_paid_package_stays_pending_until_admin_confirms(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c, [], null);
        $premium = Package::where('name', 'Premium')->first();

        $this->actingAs($c)->post(route('invitations.package.store', $inv), ['package_id' => $premium->id]);
        $payment = $inv->payments()->first();
        $this->assertSame('pending', $payment->status);
        $this->assertNull($inv->fresh()->package_id);

        $this->actingAs($c)->put(route('admin.payments.update', $payment), ['status' => 'paid'])->assertRedirect();
        $this->assertSame('pending', $payment->fresh()->status);

        $this->actingAs($this->admin())->put(route('admin.payments.update', $payment), ['status' => 'paid'])->assertRedirect();
        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame($premium->id, $inv->fresh()->package_id);
    }

    public function test_private_preview_for_owner_draft_renders_all_enabled_sections(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $inv->events()->create(['type' => 'akad', 'name' => 'Akad Nikah', 'event_date' => '2027-05-20', 'start_time' => '08:00', 'venue_name' => 'Masjid Raya']);

        $this->actingAs($c)->get(route('invitations.preview', $inv))->assertOk()->assertSee('Masjid Raya')->assertSee('Pratinjau');
        $this->assertSame(0, $inv->views()->count());
    }

    public function test_expired_invitation_returns_410(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c, [], 'Gratis');
        $inv->update(['status' => 'published', 'published_at' => now()->subDays(40)]);
        $this->get('/undangan/'.$inv->slug)->assertStatus(410);
    }

    public function test_delete_removes_everything(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $g = $this->guest($inv);
        $this->actingAs($c)->delete(route('invitations.destroy', $inv))->assertRedirect(route('invitations.index'));
        $this->assertDatabaseMissing('invitations', ['id' => $inv->id]);
        $this->assertDatabaseMissing('guests', ['id' => $g->id]);
        $this->assertDatabaseMissing('guest_qr_codes', ['guest_id' => $g->id]);
    }
}
