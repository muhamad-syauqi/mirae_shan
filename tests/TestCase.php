<?php

namespace Tests;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Database\Seeders\BaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(BaseSeeder::class);
    }

    protected function customer(array $attrs = []): User
    {
        return User::factory()->create($attrs + ['role' => 'customer']);
    }

    protected function admin(): User
    {
        return User::where('email', 'admin@mirae.test')->first();
    }

    protected function invitation(User $user, array $attrs = [], ?string $package = 'Basic'): Invitation
    {
        $inv = Invitation::create($attrs + [
            'user_id' => $user->id,
            'template_id' => Template::where('slug', 'luxury')->value('id'),
            'package_id' => $package ? Package::where('name', $package)->value('id') : null,
            'title' => 'Andi & Sarah', 'slug' => 'andi-sarah'.uniqid(),
            'groom_name' => 'Andi', 'bride_name' => 'Sarah', 'wedding_date' => '2027-05-20',
            'status' => 'draft',
        ]);
        $inv->ensureContent();

        return $inv;
    }

    protected function guest(Invitation $inv, array $attrs = []): Guest
    {
        return Guest::create($attrs + [
            'invitation_id' => $inv->id, 'guest_code' => Guest::nextCode($inv->id), 'name' => 'Budi Santoso',
        ]);
    }

    protected function publish(Invitation $inv): Invitation
    {
        $inv->update(['status' => 'published', 'published_at' => now()]);

        return $inv->fresh();
    }
}
