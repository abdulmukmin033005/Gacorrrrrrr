<?php

namespace Tests\Feature;

use App\Models\BarterOffer;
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
