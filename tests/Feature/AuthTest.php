<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_register_creates_customer_and_logs_in(): void
    {
        $this->post('/daftar', ['name' => 'Rina', 'email' => 'rina@example.com', 'password' => 'password123', 'password_confirmation' => 'password123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertSame('customer', User::where('email', 'rina@example.com')->value('role'));
    }

    public function test_register_cannot_set_role(): void
    {
        $this->post('/daftar', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin']);
        $this->assertSame('customer', User::where('email', 'x@example.com')->value('role'));
    }

    public function test_login_redirects_by_role_and_rejects_bad_password(): void
    {
        $c = $this->customer(['password' => 'secret123']);
        $this->post('/login', ['email' => $c->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $c->email, 'password' => 'secret123'])->assertRedirect(route('dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'admin@mirae.test', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $c = $this->customer(['password' => 'secret123', 'is_active' => false]);
        $this->post('/login', ['email' => $c->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_boundaries(): void
    {
        $this->get('/app/dashboard')->assertRedirect(route('login'));

        $c = $this->customer();
        $this->actingAs($c)->get('/admin')->assertRedirect(route('dashboard'));
        $this->actingAs($c)->get('/app/dashboard')->assertOk()->assertSee($c->name);

        $this->actingAs($this->admin())->get('/app/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }
}
