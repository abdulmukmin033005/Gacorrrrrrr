<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_and_shows_programs_as_json(): void
    {
        $program = Program::create([
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program di bidang lingkungan.',
        ]);

        $this->getJson('/api/programs')
            ->assertOk()
            ->assertJsonPath('data.0.id', $program->id)
            ->assertHeader('content-type', 'application/json');

        $this->getJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('data.nama', 'Lingkungan');
    }

    public function test_api_can_create_update_and_delete_programs(): void
    {
        $this->postJson('/api/programs', [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program di bidang lingkungan.',
        ])->assertCreated()
            ->assertJsonPath('data.nama', 'Lingkungan');

        $program = Program::query()->firstOrFail();

        $this->putJson("/api/programs/{$program->id}", [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program pengelolaan lingkungan.',
        ])->assertOk()
            ->assertJsonPath('data.nama', 'Lingkungan Bersih');

        $this->patchJson("/api/programs/{$program->id}", [
            'nama' => 'Lingkungan Lestari',
            'deskripsi' => 'Program berkelanjutan.',
        ])->assertOk()
            ->assertJsonPath('data.nama', 'Lingkungan Lestari');

        $this->deleteJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Program berhasil dihapus.');

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }

    public function test_api_returns_json_404_for_a_missing_program(): void
    {
        $this->getJson('/api/programs/999')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
