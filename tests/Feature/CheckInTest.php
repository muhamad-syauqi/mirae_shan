<?php

namespace Tests\Feature;

use App\Models\ScanLog;
use App\Models\User;
use App\Services\CheckInService;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    private function setup_event(): array
    {
        $owner = $this->customer();
        $inv = $this->publish($this->invitation($owner));
        $guest = $this->guest($inv, ['name' => 'Budi', 'tier' => 'vip']);
        $scanner = User::factory()->create(['role' => 'scanner']);
        $inv->staff()->attach($scanner);

        return [$owner, $inv, $guest, $scanner];
    }

    public function test_service_success_then_duplicate_then_invalid(): void
    {
        [, $inv, $guest, $scanner] = $this->setup_event();
        $svc = app(CheckInService::class);

        $r = $svc->scan($inv, $guest->qr->token, $scanner);
        $this->assertSame('success', $r['result']);
        $this->assertNotNull($guest->fresh()->checked_in_at);

        $first = $guest->fresh()->checked_in_at;
        $this->assertSame('duplicate', $svc->scan($inv, $guest->qr->token, $scanner)['result']);
        $this->assertEquals($first, $guest->fresh()->checked_in_at);

        $this->assertSame('invalid', $svc->scan($inv, 'tokenngawur', $scanner)['result']);
        $this->assertSame(['success', 'duplicate', 'invalid'], ScanLog::orderBy('id')->pluck('result')->all());
    }

    public function test_service_accepts_url_payload_and_guest_code_and_rejects_foreign_qr(): void
    {
        [$owner, $inv, $guest, $scanner] = $this->setup_event();
        $svc = app(CheckInService::class);
        $other = $this->guest($inv, ['name' => 'Siti']);

        $this->assertSame('success', $svc->scan($inv, 'https://x.test/qr/'.$guest->qr->token, $scanner)['result']);
        $this->assertSame('success', $svc->scan($inv, $other->guest_code, $scanner)['result']);

        $inv2 = $this->publish($this->invitation($owner));
        $g2 = $this->guest($inv2);
        $this->assertSame('invalid', $svc->scan($inv, $g2->qr->token, $scanner)['result']);
        $this->assertNull($g2->fresh()->checked_in_at);

        $g3 = $this->guest($inv, ['name' => 'Nonaktif']);
        $g3->qr->update(['is_active' => false]);
        $this->assertSame('invalid', $svc->scan($inv, $g3->qr->token, $scanner)['result']);
    }

    public function test_api_login_scan_and_sync(): void
    {
        [, $inv, $guest, $scanner] = $this->setup_event();
        $scanner->update(['password' => 'rahasia123']);

        $this->postJson('/api/login', ['email' => $scanner->email, 'password' => 'salah'])->assertUnprocessable();
        $token = $this->postJson('/api/login', ['email' => $scanner->email, 'password' => 'rahasia123'])->assertOk()->json('token');
        $h = ['Authorization' => 'Bearer '.$token];

        $this->getJson('/api/invitations')->assertUnauthorized();
        $this->getJson('/api/invitations', $h)->assertOk()->assertJsonPath('data.0.id', $inv->id);
        $this->getJson("/api/invitations/{$inv->id}/guests", $h)->assertOk()->assertJsonPath('data.0.token', $guest->qr->token)->assertJsonPath('data.0.tier', 'vip');

        $this->postJson("/api/invitations/{$inv->id}/scan", ['value' => $guest->qr->token], $h)->assertOk()->assertJsonPath('result', 'success')->assertJsonPath('guest.name', 'Budi')->assertJsonPath('present', 1);
        $this->postJson("/api/invitations/{$inv->id}/scan", ['value' => $guest->qr->token], $h)->assertStatus(409)->assertJsonPath('result', 'duplicate');
        $this->postJson("/api/invitations/{$inv->id}/scan", ['value' => 'x'], $h)->assertStatus(404)->assertJsonPath('result', 'invalid');
        $this->postJson("/api/invitations/{$inv->id}/scan", [], $h)->assertUnprocessable();
    }

    public function test_api_denies_unassigned_scanner_and_admin_login(): void
    {
        [, $inv, $guest] = $this->setup_event();
        $stranger = User::factory()->create(['role' => 'scanner', 'password' => 'rahasia123']);
        $token = $this->postJson('/api/login', ['email' => $stranger->email, 'password' => 'rahasia123'])->json('token');
        $h = ['Authorization' => 'Bearer '.$token];

        $this->getJson("/api/invitations/{$inv->id}/guests", $h)->assertForbidden();
        $this->postJson("/api/invitations/{$inv->id}/scan", ['value' => $guest->qr->token], $h)->assertForbidden();
        $this->assertNull($guest->fresh()->checked_in_at);

        $this->postJson('/api/login', ['email' => 'admin@mirae.test', 'password' => 'password'])->assertUnprocessable();
    }

    public function test_web_scanner_for_staff_and_owner_only(): void
    {
        [$owner, $inv, $guest, $scanner] = $this->setup_event();

        $this->actingAs($scanner)->get('/scanner')->assertOk()->assertSee($inv->title);
        $this->actingAs($scanner)->get(route('scanner.show', $inv))->assertOk();
        $this->actingAs($scanner)->postJson(route('scanner.scan', $inv), ['value' => $guest->qr->token])->assertOk()->assertJsonPath('result', 'success');

        $this->actingAs($owner)->get(route('scanner.show', $inv))->assertOk();
        $this->actingAs($this->customer())->get(route('scanner.show', $inv))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'scanner']))->get(route('scanner.show', $inv))->assertForbidden();
        $this->actingAs($scanner)->get('/app/dashboard')->assertRedirect(route('scanner.index'));
    }

    public function test_staff_management_by_owner(): void
    {
        $owner = $this->customer();
        $inv = $this->invitation($owner);

        $this->actingAs($owner)->post(route('staff.store', $inv), ['name' => 'Petugas A', 'email' => 'pa@example.com', 'password' => 'password123'])->assertRedirect();
        $u = User::where('email', 'pa@example.com')->first();
        $this->assertSame('scanner', $u->role);
        $this->assertTrue($inv->staff()->whereKey($u->id)->exists());

        $this->actingAs($this->customer())->delete(route('staff.destroy', [$inv, $u]))->assertNotFound();
        $this->actingAs($owner)->delete(route('staff.destroy', [$inv, $u]))->assertRedirect();
        $this->assertDatabaseMissing('users', ['email' => 'pa@example.com']);
    }

    public function test_dashboard_counts_checked_in(): void
    {
        [$owner, $inv, $guest, $scanner] = $this->setup_event();
        app(CheckInService::class)->scan($inv, $guest->qr->token, $scanner);
        $this->actingAs($owner)->get('/app/dashboard')->assertOk()->assertSee('100%');
    }
}
