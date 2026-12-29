<?php

namespace Tests\Unit;

use App\Models\Guest;
use App\Services\InvitationConfig;
use Tests\TestCase;

class InvitationConfigTest extends TestCase
{
    public function test_defaults_contain_all_known_sections_enabled(): void
    {
        $cfg = InvitationConfig::merge([], []);
        $this->assertSame(array_keys(config('mirae.sections')), array_column($cfg['sections'], 'key'));
        $this->assertTrue(collect($cfg['sections'])->every(fn ($s) => $s['enabled']));
    }

    public function test_saved_values_override_template_which_overrides_defaults(): void
    {
        $tpl = ['theme' => ['color' => '#111111', 'font' => 'Lora'], 'hero' => ['title' => 'Dari Template']];
        $saved = ['theme' => ['color' => '#222222'], 'love_story' => ['items' => [['title' => 'A']]]];
        $cfg = InvitationConfig::merge($tpl, $saved);

        $this->assertSame('#222222', $cfg['theme']['color']);
        $this->assertSame('Lora', $cfg['theme']['font']);
        $this->assertSame('Dari Template', $cfg['hero']['title']);
        $this->assertSame('A', $cfg['love_story']['items'][0]['title']);
    }

    public function test_saved_list_replaces_instead_of_merging_by_index(): void
    {
        $cfg = InvitationConfig::merge(
            ['love_story' => ['items' => [['title' => 'T1'], ['title' => 'T2'], ['title' => 'T3']]]],
            ['love_story' => ['items' => [['title' => 'S1']]]],
        );
        $this->assertCount(1, $cfg['love_story']['items']);
    }

    public function test_normalize_sections_drops_unknown_dedupes_and_appends_missing_disabled(): void
    {
        $out = InvitationConfig::normalizeSections([
            ['key' => 'closing', 'enabled' => true], ['key' => 'hack', 'enabled' => true],
            ['key' => 'closing', 'enabled' => false], ['key' => 'hero', 'enabled' => false],
        ]);
        $this->assertSame(['closing', 'hero'], array_slice(array_column($out, 'key'), 0, 2));
        $this->assertCount(count(config('mirae.sections')), $out);
        $this->assertTrue($out[0]['enabled']);
        $this->assertFalse($out[1]['enabled']);
        $this->assertFalse(collect($out)->firstWhere('key', 'rsvp')['enabled']);
    }

    public function test_guest_code_skips_taken_codes(): void
    {
        $user = $this->customer();
        $inv = $this->invitation($user);
        Guest::create(['invitation_id' => $inv->id, 'guest_code' => 'TS-002', 'name' => 'X']);
        $this->assertSame('TS-003', Guest::nextCode($inv->id));
    }
}
