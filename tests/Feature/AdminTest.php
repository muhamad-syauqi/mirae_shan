<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    public function test_admin_pages_render(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($this->admin());
        foreach (['/admin', '/admin/templates', '/admin/templates/create', '/admin/packages', '/admin/packages/create', '/admin/faqs', '/admin/customer', '/admin/undangan', '/admin/pembayaran', '/admin/laporan', '/admin/laporan/export'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/templates/'.Template::first()->id.'/edit')->assertOk();
    }

    public function test_template_crud_with_upload(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/admin/templates', [
            'name' => 'Sakura', 'category' => 'floral', 'tagline' => 'Lembut', 'color' => '#FFAABB', 'font' => 'Lora',
            'is_active' => 1, 'thumbnail' => UploadedFile::fake()->image('t.jpg'),
        ])->assertRedirect('/admin/templates');

        $t = Template::where('slug', 'sakura')->firstOrFail();
        $this->assertSame('#FFAABB', $t->default_config['theme']['color']);
        Storage::disk('public')->assertExists($t->thumbnail);

        $this->put('/admin/templates/'.$t->id, ['name' => 'Sakura 2', 'slug' => 'sakura', 'category' => 'floral', 'color' => '#112233', 'font' => 'Lora', 'is_active' => 1])->assertRedirect();
        $this->assertSame('Sakura 2', $t->fresh()->name);

        $this->delete('/admin/templates/'.$t->id)->assertRedirect();
        $this->assertDatabaseMissing('templates', ['id' => $t->id]);
    }

    public function test_cannot_delete_template_or_package_in_use(): void
    {
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($this->admin());
        $this->delete('/admin/templates/'.$inv->template_id)->assertSessionHas('error');
        $this->delete('/admin/packages/'.$inv->package_id)->assertSessionHas('error');
        $this->assertDatabaseHas('templates', ['id' => $inv->template_id]);
    }

    public function test_package_and_faq_crud(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/packages', ['name' => 'Mini', 'price' => 50000, 'max_guests' => 50, 'active_days' => 30, 'features' => "A\n\nB", 'is_active' => 1])->assertRedirect();
        $this->assertSame(['A', 'B'], Package::where('name', 'Mini')->first()->features);

        $this->post('/admin/faqs', ['question' => 'Q?', 'answer' => 'A.', 'is_published' => 1])->assertRedirect();
        $this->get('/tentang')->assertSee('Q?');
    }

    public function test_toggle_customer_blocks_login(): void
    {
        $c = $this->customer(['password' => 'secret123']);
        $this->actingAs($this->admin())->post('/admin/customer/'.$c->id.'/toggle')->assertRedirect();
        $this->assertFalse($c->fresh()->is_active);

        auth()->logout();
        $this->post('/login', ['email' => $c->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
    }

    public function test_deactivated_logged_in_user_is_kicked_out(): void
    {
        $c = $this->customer();
        $this->actingAs($c)->get('/app/dashboard')->assertOk();
        $c->update(['is_active' => false]);
        $this->get('/app/dashboard')->assertRedirect(route('login'));
    }

    public function test_cannot_toggle_admin_via_customer_route(): void
    {
        $this->actingAs($this->admin())->post('/admin/customer/'.$this->admin()->id.'/toggle')->assertNotFound();
        $this->assertTrue($this->admin()->is_active);
    }

    public function test_profile_update_and_password_change(): void
    {
        Storage::fake('public');
        $c = $this->customer(['password' => 'lama12345']);
        $this->actingAs($c)->put('/app/pengaturan', ['name' => 'Baru', 'email' => $c->email, 'avatar' => UploadedFile::fake()->image('a.png')])->assertRedirect();
        $this->assertSame('Baru', $c->fresh()->name);
        Storage::disk('public')->assertExists($c->fresh()->avatar);

        $this->put('/app/pengaturan', ['name' => 'Baru', 'email' => $c->email, 'current_password' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertSessionHasErrors('current_password');
        $this->put('/app/pengaturan', ['name' => 'Baru', 'email' => $c->email, 'current_password' => 'lama12345', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertRedirect();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('baru12345', $c->fresh()->password));
    }

    public function test_editor_media_upload_and_delete(): void
    {
        Storage::fake('public');
        $c = $this->customer();
        $inv = $this->invitation($c);
        $this->actingAs($c);

        $r = $this->postJson(route('invitations.media', $inv), ['type' => 'photo', 'file' => UploadedFile::fake()->image('f.jpg')])->assertOk();
        $this->assertSame(1, $inv->galleries()->count());
        $this->postJson(route('invitations.media', $inv), ['type' => 'photo', 'file' => UploadedFile::fake()->create('x.pdf', 10)])->assertUnprocessable();
        $this->postJson(route('invitations.media', $inv), ['type' => 'background', 'file' => UploadedFile::fake()->image('bg.jpg')])->assertOk();
        $this->assertNotEmpty($inv->fresh()->config['theme']['background']);

        $this->deleteJson(route('invitations.media.destroy', [$inv, $r->json('id')]))->assertOk();
        $this->assertSame(0, $inv->galleries()->count());
    }
}
