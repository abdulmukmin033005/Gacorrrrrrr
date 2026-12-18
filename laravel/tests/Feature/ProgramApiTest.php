<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_api_requires_jwt_for_write_and_enforces_ownership(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $program = Program::create([
            'user_id' => $owner->id,
            'nama' => 'Sepeda Balap',
            'deskripsi' => 'Kondisi mulus.',
            'image' => 'programs/sepeda.jpg',
        ]);

        $this->postJson('/api/programs', [
            'nama' => 'Tanpa Login',
            'deskripsi' => 'Ditolak.',
        ])->assertUnauthorized();

        $this->deleteJson("/api/programs/{$program->id}")->assertUnauthorized();

        $otherToken = auth('api')->login($other);

        $this->withHeader('Authorization', 'Bearer '.$otherToken)
            ->deleteJson("/api/programs/{$program->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('programs', ['id' => $program->id]);
    }

    public function test_program_api_supports_crud_and_preserves_or_replaces_images(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $token = auth('api')->login($owner);

        $this->getJson('/api/programs')
            ->assertOk()
            ->assertExactJson(['data' => []]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/programs', [
                'nama' => 'Lingkungan',
                'deskripsi' => 'Program lingkungan.',
                'image' => UploadedFile::fake()->image('lingkungan.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.nama', 'Lingkungan')
            ->assertJsonPath('data.user_id', $owner->id)
            ->assertJsonPath('data.deskripsi', 'Program lingkungan.');

        $program = Program::query()->firstOrFail();
        $oldImage = $program->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post("/api/programs/{$program->id}", [
                '_method' => 'PUT',
                'nama' => 'Lingkungan Bersih',
                'deskripsi' => 'Program diperbarui.',
                'image' => UploadedFile::fake()->image('lingkungan-baru.jpg'),
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.nama', 'Lingkungan Bersih');

        $program->refresh();
        $this->assertSame('Program diperbarui.', $program->deskripsi);
        $this->assertNotSame($oldImage, $program->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($program->image);

        $this->getJson('/api/programs')
            ->assertOk()
            ->assertJsonPath('data.0.id', $program->id)
            ->assertJsonPath('data.0.nama', 'Lingkungan Bersih');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Barang berhasil dihapus.');

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($program->image);
    }

    public function test_program_api_validates_required_image_and_returns_json_errors(): void
    {
        $owner = User::factory()->create();
        $token = auth('api')->login($owner);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/programs', [
                'nama' => 'Tanpa gambar',
                'deskripsi' => 'Deskripsi.',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_cors_preflight_allows_the_configured_frontend_origin(): void
    {
        $this->withHeaders([
            'Origin' => 'http://localhost:5173',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'content-type',
        ])->options('/api/programs')
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');

        $this->withHeaders([
            'Origin' => 'http://untrusted.example',
            'Access-Control-Request-Method' => 'POST',
        ])->options('/api/programs')
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_program_api_falls_back_to_default_image_when_file_is_missing(): void
    {
        Storage::fake('public');

        $program = Program::create([
            'nama' => 'Program Tanpa File',
            'deskripsi' => 'Deskripsi.',
            'image' => 'programs/hilang.jpg',
        ]);

        $this->getJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('data.image_url', asset('images/default-program.svg'));
    }
}
