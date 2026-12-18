<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_guest_cannot_create_edit_or_delete_programs(): void
    {
        $owner = User::factory()->create();
        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Sepeda Lipat',
            'deskripsi' => 'Kondisi mulus.',
            'image' => 'programs/sepeda.jpg',
        ]);

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('Sepeda Lipat')
            ->assertDontSee(route('programs.edit', $program));

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertDontSee(route('programs.edit', $program));

        $this->get(route('programs.create'))->assertRedirect(route('login'));
        $this->post(route('programs.store'), [])->assertRedirect(route('login'));
        $this->get(route('programs.edit', $program))->assertRedirect(route('login'));
        $this->put(route('programs.update', $program), [])->assertRedirect(route('login'));
        $this->delete(route('programs.destroy', $program))->assertRedirect(route('login'));

        $this->assertDatabaseHas('programs', ['id' => $program->id]);
    }

    public function test_non_owner_member_cannot_edit_or_delete_another_users_program(): void
    {
        $owner = User::factory()->create();
        $otherMember = User::factory()->create();
        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Kamera Analog',
            'deskripsi' => 'Lensa 50mm.',
            'image' => 'programs/kamera.jpg',
        ]);

        $this->actingAs($otherMember)
            ->get(route('programs.index'))
            ->assertOk()
            ->assertDontSee(route('programs.edit', $program));

        $this->actingAs($otherMember)->get(route('programs.edit', $program))->assertForbidden();
        $this->actingAs($otherMember)->put(route('programs.update', $program), [
            'nama' => 'Diubah Orang Lain',
            'deskripsi' => 'Tidak boleh.',
        ])->assertForbidden();
        $this->actingAs($otherMember)->delete(route('programs.destroy', $program))->assertForbidden();

        $this->assertDatabaseHas('programs', ['id' => $program->id, 'nama' => 'Kamera Analog']);
    }

    public function test_owner_and_admin_can_create_read_update_and_delete_programs(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)->get(route('programs.index'))->assertOk();
        $this->actingAs($owner)->get(route('programs.create'))->assertOk();

        $this->actingAs($owner)->followingRedirects()
            ->post(route('programs.store'), [
                'nama' => 'Lingkungan',
                'deskripsi' => 'Program di bidang lingkungan.',
                'image' => UploadedFile::fake()->image('lingkungan.jpg'),
            ])
            ->assertOk()
            ->assertSee('Barang berhasil ditambahkan.');

        $program = Program::query()->firstOrFail();
        $this->assertSame($owner->id, $program->user_id);

        $this->actingAs($owner)->get(route('programs.index'))->assertSee('Lingkungan');
        $this->actingAs($owner)->get(route('programs.edit', $program->id))->assertOk();
        $this->actingAs($owner)->get(route('programs.show', $program))->assertOk();

        $this->actingAs($owner)->put(route('programs.update', $program->id), [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program pengelolaan lingkungan.',
            'image' => UploadedFile::fake()->image('bersih.jpg'),
        ])->assertRedirect(route('programs.index'));

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Lingkungan Bersih',
        ]);

        // Admin juga dapat menghapus barang untuk moderasi
        $this->actingAs($admin)
            ->delete(route('programs.destroy', $program->id))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }
}
