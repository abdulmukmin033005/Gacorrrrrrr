<?php

namespace Tests\Feature;

use App\Models\BarterOffer;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarterOfferTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_when_submitting_offer_or_toggling_status(): void
    {
        $owner = User::factory()->create(['phone' => '081234567890']);
        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Sepeda Balap',
            'deskripsi' => 'Kondisi mulus.',
            'image' => 'programs/sepeda.jpg',
        ]);

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('Masuk untuk Ajukan Barter');

        $this->post(route('programs.offers.store', $program), [
            'offered_item_name' => 'Kamera',
        ])->assertRedirect(route('login'));

        $this->patch(route('programs.status', $program))->assertRedirect(route('login'));
    }

    public function test_member_can_propose_barter_and_owner_can_accept_updating_homepage_stats(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik', 'phone' => '081234567890']);
        $proposerA = User::factory()->create(['name' => 'Penawar A', 'phone' => '081299990001']);
        $proposerB = User::factory()->create(['name' => 'Penawar B', 'phone' => '081299990002']);

        $targetProgram = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Mobil F1 Diecast',
            'deskripsi' => 'Edisi kolektor.',
            'image' => 'programs/f1.jpg',
            'status' => 'open',
        ]);

        $proposerProgram = Program::create([
            'user_id' => $proposerA->id,
            'nama' => 'Helm Balap',
            'deskripsi' => 'Helm full-face.',
            'image' => 'programs/helm.jpg',
            'status' => 'open',
        ]);

        // Pemilik tidak bisa menawar barang miliknya sendiri
        $this->actingAs($owner)
            ->post(route('programs.offers.store', $targetProgram), [
                'offered_item_name' => 'Barang Sendiri',
            ])
            ->assertRedirect(route('programs.show', $targetProgram))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('barter_offers', 0);

        // Penawar A mengajukan tawaran memakai barang katalognya
        $this->actingAs($proposerA)
            ->post(route('programs.offers.store', $targetProgram), [
                'offered_program_id' => $proposerProgram->id,
                'message' => 'Siap COD akhir pekan.',
            ])
            ->assertRedirect(route('programs.show', $targetProgram))
            ->assertSessionHas('success');

        // Penawar B mengajukan tawaran manual
        $this->actingAs($proposerB)
            ->post(route('programs.offers.store', $targetProgram), [
                'offered_item_name' => 'Keyboard Mechanical',
                'message' => 'Fullset box.',
            ])
            ->assertRedirect(route('programs.show', $targetProgram));

        $offerA = BarterOffer::query()->where('proposer_id', $proposerA->id)->firstOrFail();
        $offerB = BarterOffer::query()->where('proposer_id', $proposerB->id)->firstOrFail();

        $this->assertSame('Helm Balap', $offerA->offered_item_name);
        $this->assertSame('pending', $offerA->status);

        // Penawar lain tidak boleh menerima tawaran
        $this->actingAs($proposerB)
            ->patch(route('barter-offers.accept', $offerA))
            ->assertForbidden();

        // Pemilik melihat daftar tawaran masuk & WhatsApp penawar, lalu menerima tawaran A
        $this->actingAs($owner)
            ->get(route('programs.show', $targetProgram))
            ->assertOk()
            ->assertSee('Penawar A')
            ->assertSee('https://wa.me/6281299990001', false);

        $this->actingAs($owner)
            ->patch(route('barter-offers.accept', $offerA))
            ->assertRedirect(route('programs.show', $targetProgram))
            ->assertSessionHas('success');

        $offerA->refresh();
        $offerB->refresh();
        $targetProgram->refresh();
        $proposerProgram->refresh();

        $this->assertSame('accepted', $offerA->status);
        $this->assertSame('rejected', $offerB->status);
        $this->assertSame('traded', $targetProgram->status);
        $this->assertSame('traded', $proposerProgram->status);

        // Statistik beranda ikut terupdate (2 barang traded)
        $this->get('/')
            ->assertOk()
            ->assertSee('<strong id="total-listings">2</strong>', false)
            ->assertSee('<strong id="open-listings">0</strong>', false)
            ->assertSee('<strong id="traded-listings">2</strong>', false);
    }

    public function test_owner_can_reject_offer_and_toggle_item_status(): void
    {
        $owner = User::factory()->create();
        $proposer = User::factory()->create();

        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Jersey Bola',
            'deskripsi' => 'Original.',
            'image' => 'programs/jersey.jpg',
            'status' => 'open',
        ]);

        $offer = BarterOffer::create([
            'program_id' => $program->id,
            'proposer_id' => $proposer->id,
            'offered_item_name' => 'Sepatu Futsal',
            'status' => 'pending',
        ]);

        $this->actingAs($proposer)
            ->patch(route('programs.status', $program))
            ->assertForbidden();

        $this->actingAs($owner)
            ->patch(route('barter-offers.reject', $offer))
            ->assertRedirect(route('programs.show', $program));

        $this->assertSame('rejected', $offer->fresh()->status);
        $this->assertSame('open', $program->fresh()->status);

        $this->actingAs($owner)
            ->patch(route('programs.status', $program))
            ->assertRedirect(route('programs.show', $program));

        $this->assertSame('traded', $program->fresh()->status);

        $this->actingAs($owner)
            ->patch(route('programs.status', $program))
            ->assertRedirect(route('programs.show', $program));

        $this->assertSame('open', $program->fresh()->status);
    }
}
