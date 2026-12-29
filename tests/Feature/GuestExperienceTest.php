<?php

namespace Tests\Feature;

use Tests\TestCase;

class GuestExperienceTest extends TestCase
{
    public function test_personal_link_greets_guest_and_records_view(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $g = $this->guest($inv, ['name' => 'Dewi Lestari']);

        $this->get('/undangan/'.$inv->slug.'?to='.$g->qr->token)->assertOk()->assertSee('Dewi Lestari')->assertSee('QR Check-in Anda');
        $this->get('/undangan/'.$inv->slug)->assertOk()->assertDontSee('QR Check-in Anda');
        $this->assertSame(2, $inv->views()->count());
        $this->assertSame($g->id, $inv->views()->first()->guest_id);
    }

    public function test_token_from_other_invitation_is_ignored(): void
    {
        $owner = $this->customer();
        $a = $this->publish($this->invitation($owner));
        $b = $this->publish($this->invitation($owner));
        $g = $this->guest($b, ['name' => 'Tamu B']);
        $this->get('/undangan/'.$a->slug.'?to='.$g->qr->token)->assertOk()->assertDontSee('Tamu B');
    }

    public function test_rsvp_with_token_updates_single_row(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $g = $this->guest($inv);

        $this->post('/undangan/'.$inv->slug.'/rsvp', ['to' => $g->qr->token, 'status' => 'hadir', 'total_person' => 3])->assertRedirect();
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['to' => $g->qr->token, 'status' => 'tidak_hadir'])->assertRedirect();

        $this->assertSame(1, $g->rsvp()->count());
        $this->assertSame(['tidak_hadir', 1], [$g->rsvp->fresh()->status, (int) $g->rsvp->fresh()->total_person]);
    }

    public function test_rsvp_without_token_creates_guest_by_name_once(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['name' => 'Tamu Baru', 'status' => 'hadir', 'total_person' => 2])->assertRedirect();
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['name' => 'tamu baru', 'status' => 'ragu'])->assertRedirect();

        $this->assertSame(1, $inv->guests()->count());
        $this->assertSame('ragu', $inv->guests()->first()->rsvp->status);
    }

    public function test_rsvp_validation_and_person_limit(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['status' => 'hadir'])->assertSessionHasErrors('name');
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['name' => 'A', 'status' => 'mungkin'])->assertSessionHasErrors('status');
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['name' => 'A', 'status' => 'hadir', 'total_person' => 99])->assertSessionHasErrors('total_person');
    }

    public function test_rsvp_blocked_when_draft(): void
    {
        $inv = $this->invitation($this->customer());
        $this->post('/undangan/'.$inv->slug.'/rsvp', ['name' => 'A', 'status' => 'hadir'])->assertNotFound();
    }

    public function test_wish_flow_and_moderation(): void
    {
        $owner = $this->customer();
        $inv = $this->publish($this->invitation($owner));
        $this->post('/undangan/'.$inv->slug.'/ucapan', ['sender_name' => 'Ahmad', 'message' => 'Selamat berbahagia'])->assertRedirect();
        $this->get('/undangan/'.$inv->slug)->assertSee('Selamat berbahagia');

        $wish = $inv->wishes()->first();
        $this->actingAs($owner)->post(route('wishes.toggle', [$inv, $wish]))->assertRedirect();
        $this->get('/undangan/'.$inv->slug)->assertDontSee('Selamat berbahagia');
        $this->actingAs($owner)->get(route('wishes.index', $inv))->assertSee('Selamat berbahagia')->assertSee('Disembunyikan');
    }

    public function test_wish_requires_message_and_escapes_html(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $this->post('/undangan/'.$inv->slug.'/ucapan', ['sender_name' => 'X', 'message' => ''])->assertSessionHasErrors('message');
        $this->post('/undangan/'.$inv->slug.'/ucapan', ['sender_name' => '<b>Hacker</b>', 'message' => '<script>alert(1)</script>']);
        $this->get('/undangan/'.$inv->slug)->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    }

    public function test_hidden_sections_are_not_rendered_and_order_is_respected(): void
    {
        $owner = $this->customer();
        $inv = $this->publish($this->invitation($owner));
        $content = $inv->content;
        $cfg = $content->config;
        $cfg['sections'] = [['key' => 'closing', 'enabled' => true], ['key' => 'hero', 'enabled' => true], ['key' => 'rsvp', 'enabled' => false]];
        $content->update(['config' => $cfg]);

        $html = $this->get('/undangan/'.$inv->slug)->assertOk()->getContent();
        $this->assertStringNotContainsString('id="rsvp"', $html);
        $this->assertLessThan(strpos($html, 'id="hero"'), strpos($html, 'id="closing"'));
    }

    public function test_guest_qr_page_shows_event_and_notice(): void
    {
        $inv = $this->publish($this->invitation($this->customer()));
        $inv->events()->create(['type' => 'akad', 'name' => 'Akad Nikah', 'event_date' => '2027-05-20', 'start_time' => '08:00', 'venue_name' => 'Masjid Raya']);
        $g = $this->guest($inv, ['name' => 'Budi', 'guest_code' => 'TS-001']);
        $this->get(route('qr.guest', $g->qr->token))->assertOk()->assertSee('Budi')->assertSee('TS-001')->assertSee('Masjid Raya')->assertSee('satu kali scan');
        $this->get(route('qr.guest.download', $g->qr->token))->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
        $this->get(route('qr.guest', 'tokentidakada'))->assertNotFound();
    }
}
