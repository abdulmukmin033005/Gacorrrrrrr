<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_user_management(): void
    {
        $member = User::factory()->create();

        $this->get('/users')->assertRedirect(route('login'));
        $this->get(route('users.edit', $member))->assertRedirect(route('login'));
        $this->put(route('users.update', $member), ['name' => 'Hack'])->assertRedirect(route('login'));
        $this->delete(route('users.destroy', $member))->assertRedirect(route('login'));
    }

    public function test_non_admin_member_is_forbidden_from_managing_users(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $other = User::factory()->create();

        $this->actingAs($member)->get('/users')->assertForbidden();
        $this->actingAs($member)->get(route('users.edit', $other))->assertForbidden();
        $this->actingAs($member)->put(route('users.update', $other), [
            'name' => 'Diubah Member',
            'email' => $other->email,
            'phone' => '081234567890',
            'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($member)->delete(route('users.destroy', $other))->assertForbidden();
    }

    public function test_guest_can_register_as_member_only_and_cannot_escalate_to_admin(): void
    {
        $this->get('/users/create')
            ->assertOk()
            ->assertSee('Gabung Barterin')
            ->assertSee('Nomor telepon')
            ->assertDontSee('name="role"', false);

        $response = $this->post('/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'role' => 'member',
        ]);

        $this->get('/users')->assertForbidden();
    }

    public function test_admin_can_login_view_create_update_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Barterin')
            ->assertSee('noindex, nofollow', false);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('users.index'));

        $this->assertAuthenticatedAs($admin);

        User::factory()->create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'phone' => '081234567890',
        ]);

        $this->get('/users')
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('081234567890')
            ->assertSee('Kelola Anggota')
            ->assertSee('noindex, nofollow', false);

        $this->post('/users', [
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'phone' => '081299998888',
            'role' => 'member',
            'password' => 'secret123',
        ])->assertRedirect(route('users.index'));

        $rina = User::query()->where('email', 'rina@example.com')->firstOrFail();

        $this->get(route('users.edit', $rina))
            ->assertOk()
            ->assertSee('Edit Anggota')
            ->assertSee('081299998888');

        $this->put(route('users.update', $rina), [
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'phone' => '089876543210',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect(route('users.index'));

        $rina->refresh();
        $this->assertSame('Rina Wijaya', $rina->name);
        $this->assertSame('089876543210', $rina->phone);
        $this->assertSame('admin', $rina->role);
        $this->assertTrue(Hash::check('secret123', $rina->password));

        $this->delete(route('users.destroy', $rina))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $rina->id]);

        // Admin tidak bisa menghapus dirinya sendiri
        $this->delete(route('users.destroy', $admin))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_user_create_renders_validation_errors(): void
    {
        $this->from('/users/create')
            ->followingRedirects()
            ->post('/users', [
                'name' => '',
                'email' => 'bukan-email',
                'phone' => 'abc',
                'password' => '123',
            ])
            ->assertOk()
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('Nomor telepon');
    }
}
