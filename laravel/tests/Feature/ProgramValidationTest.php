<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_web_form_rejects_empty_and_overlong_program_names(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)->from(route('programs.create'))
            ->post(route('programs.store'), [
                'nama' => '',
                'deskripsi' => '',
                'image' => UploadedFile::fake()->image('program.jpg'),
            ])
            ->assertSessionHasErrors(['nama', 'deskripsi']);

        $this->actingAs($owner)->from(route('programs.create'))
            ->post(route('programs.store'), [
                'nama' => str_repeat('a', 101),
                'deskripsi' => 'Deskripsi valid.',
                'image' => UploadedFile::fake()->image('program.jpg'),
            ])
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_api_returns_422_and_does_not_store_invalid_programs(): void
    {
        $owner = User::factory()->create();
        $token = auth('api')->login($owner);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/programs', [
                'nama' => '',
                'deskripsi' => '',
                'image' => UploadedFile::fake()->image('program.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/programs', [
                'nama' => str_repeat('a', 101),
                'deskripsi' => 'Deskripsi valid.',
                'image' => UploadedFile::fake()->image('program.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nama');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_api_rejects_invalid_update_without_changing_the_program(): void
    {
        Storage::disk('public')->put('programs/uji.jpg', 'fake-image');
        $owner = User::factory()->create();
        $token = auth('api')->login($owner);

        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Lingkungan',
            'deskripsi' => 'Deskripsi awal.',
            'image' => 'programs/uji.jpg',
        ]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post("/api/programs/{$program->id}", [
                '_method' => 'PUT',
                'nama' => str_repeat('a', 101),
                'deskripsi' => '',
                'image' => UploadedFile::fake()->image('baru.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Lingkungan',
            'deskripsi' => 'Deskripsi awal.',
        ]);
    }
}
