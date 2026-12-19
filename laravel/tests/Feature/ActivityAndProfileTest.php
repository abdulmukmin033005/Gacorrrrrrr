<?php

namespace Tests\Feature;

use App\Models\BarterOffer;
use App\Models\Item;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ActivityAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_supports_search_and_status_filtering(): void
    {
        $owner = User::factory()->create();

        Program::create([
            'user_id' => $owner->id,
            'nama' => 'Sepeda Balap Polygon',
            'deskripsi' => 'Siap gowes.',
            'image' => 'programs/sepeda.jpg',
            'status' => 'open',
        ]);

        Program::create([
            'user_id' => $owner->id,
            'nama' => 'Jersey Barcelona',
            'deskripsi' => 'Original.',
            'image' => 'programs/jersey.jpg',
            'status' => 'traded',
        ]);

        $this->get('/programs?q=Polygon')
            ->assertOk()
            ->assertSee('Sepeda Balap Polygon')
            ->assertDontSee('Jersey Barcelona');

        $this->get('/programs?status=traded')
            ->assertOk()
            ->assertSee('Jersey Barcelona')
            ->assertDontSee('Sepeda Balap Polygon');
    }

    public function test_catalog_also_displays_api_items_matching_search_and_status(): void
    {
        $owner = User::factory()->create(['name' => 'Admin Barterin', 'phone' => '081100001111']);

        Item::factory()->create([
            'user_id' => $owner->id,
            'nama' => 'Laptop ThinkPad Uji',
            'deskripsi' => 'RAM 16GB SSD 512GB',
            'barang_dicari' => 'Kamera Mirrorless',
            'status' => 'open',
        ]);

        $this->get('/programs')
            ->assertOk()
            ->assertSee('Laptop ThinkPad Uji')
            ->assertSee('Kamera Mirrorless')
            ->assertSee('https://wa.me/6281100001111', false);

        $this->get('/programs?q=ThinkPad')
            ->assertOk()
            ->assertSee('Laptop ThinkPad Uji');

        $this->get('/programs?status=traded')
            ->assertOk()
            ->assertDontSee('Laptop ThinkPad Uji');
    }

    public function test_owner_and_admin_can_toggle_status_and_delete_api_items_from_catalog(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Item', 'phone' => '081234567890']);
        $other = User::factory()->create(['name' => 'Anggota Lain']);
        $admin = User::factory()->admin()->create(['name' => 'Admin Barterin']);

        $item = Item::factory()->create([
            'user_id' => $owner->id,
            'nama' => 'Laptop ThinkPad Uji',
            'status' => 'open',
        ]);

        // Guest tidak boleh hapus atau ubah status
        $this->delete(route('items.destroy', $item))->assertRedirect(route('login'));
        $this->patch(route('items.status', $item))->assertRedirect(route('login'));

        // Anggota lain tidak boleh hapus atau ubah status
        $this->actingAs($other)
            ->get('/programs')
            ->assertOk()
            ->assertDontSee(route('items.destroy', $item), false);
        $this->actingAs($other)->delete(route('items.destroy', $item))->assertForbidden();
        $this->actingAs($other)->patch(route('items.status', $item))->assertForbidden();

        // Pemilik melihat tombol hapus & bisa mengubah status
        $this->actingAs($owner)
            ->get('/programs')
            ->assertOk()
            ->assertSee(route('items.destroy', $item), false)
            ->assertSee(route('items.status', $item), false);

        $this->actingAs($owner)
            ->patch(route('items.status', $item))
            ->assertRedirect(route('programs.index'));
        $this->assertSame('traded', $item->fresh()->status);

        // Admin juga bisa menghapus barang milik user lain
        $this->actingAs($admin)
            ->get('/programs')
            ->assertOk()
            ->assertSee(route('items.destroy', $item), false);

        $this->actingAs($admin)
            ->delete(route('items.destroy', $item))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_activity_page_requires_auth_and_shows_incoming_outgoing_and_owned_items(): void
    {
        $this->get('/aktivitas')->assertRedirect(route('login'));

        $owner = User::factory()->create(['name' => 'Pemilik', 'phone' => '081234567890']);
        $proposer = User::factory()->create(['name' => 'Penawar', 'phone' => '081299998888']);

        $myProgram = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Kamera Mirrorless',
            'deskripsi' => 'Lensa kit.',
            'image' => 'programs/kamera.jpg',
            'status' => 'open',
        ]);

        $otherProgram = Program::create([
            'user_id' => $proposer->id,
            'nama' => 'Sepeda Lipat',
            'deskripsi' => 'Terawat.',
            'image' => 'programs/sepeda.jpg',
            'status' => 'open',
        ]);

        BarterOffer::create([
            'program_id' => $myProgram->id,
            'proposer_id' => $proposer->id,
            'offered_item_name' => 'Sepeda Lipat',
            'message' => 'Ayo tukar.',
            'status' => 'pending',
        ]);

        BarterOffer::create([
            'program_id' => $otherProgram->id,
            'proposer_id' => $owner->id,
            'offered_item_name' => 'Keyboard Gaming',
            'status' => 'accepted',
        ]);

        $this->actingAs($owner)
            ->get('/aktivitas')
            ->assertOk()
            ->assertSee('Aktivitas Barter Saya')
            ->assertSee('Kamera Mirrorless')
            ->assertSee('Ayo tukar.')
            ->assertSee('Keyboard Gaming')
            ->assertSee('https://wa.me/6281299998888', false);
    }

    public function test_member_can_update_own_profile_without_escalating_role(): void
    {
        $this->get('/profil')->assertRedirect(route('login'));

        $member = User::factory()->create([
            'name' => 'Nama Lama',
            'phone' => '081111111111',
            'role' => 'member',
        ]);

        $this->actingAs($member)
            ->get('/profil')
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee($member->email);

        $this->actingAs($member)
            ->put('/profil', [
                'name' => 'Nama Baru',
                'phone' => '081234567899',
                'role' => 'admin',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect(route('profile.edit'));

        $member->refresh();
        $this->assertSame('Nama Baru', $member->name);
        $this->assertSame('081234567899', $member->phone);
        $this->assertSame('member', $member->role);
        $this->assertTrue(Hash::check('passwordbaru123', $member->password));
    }
}
