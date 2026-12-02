<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_form_rejects_empty_and_overlong_program_names(): void
    {
        $this->withHeader('Accept', 'text/html')
            ->from(route('programs.create'))
            ->post(route('programs.store'), [
                'nama' => '',
                'deskripsi' => '',
            ])
            ->assertSessionHasErrors(['nama', 'deskripsi']);

        $this->withHeader('Accept', 'text/html')
            ->from(route('programs.create'))
            ->post(route('programs.store'), [
                'nama' => str_repeat('a', 101),
                'deskripsi' => 'Deskripsi valid.',
            ])
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_api_returns_422_and_does_not_store_invalid_programs(): void
    {
        $this->postJson('/api/programs', [
            'nama' => '',
            'deskripsi' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        $this->postJson('/api/programs', [
            'nama' => str_repeat('a', 101),
            'deskripsi' => 'Deskripsi valid.',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama']);

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_api_rejects_invalid_update_without_changing_the_program(): void
    {
        $program = Program::create([
            'nama' => 'Lingkungan',
            'deskripsi' => 'Deskripsi awal.',
        ]);

        $this->putJson("/api/programs/{$program->id}", [
            'nama' => str_repeat('a', 101),
            'deskripsi' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Lingkungan',
            'deskripsi' => 'Deskripsi awal.',
        ]);
    }
}
