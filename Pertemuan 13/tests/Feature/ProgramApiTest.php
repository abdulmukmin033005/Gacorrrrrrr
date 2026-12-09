<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_api_supports_crud_and_preserves_or_replaces_images(): void
    {
        Storage::fake('public');

        $this->getJson('/api/programs')
            ->assertOk()
            ->assertExactJson(['data' => []]);

        $this->post('/api/programs', [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program lingkungan.',
            'image' => UploadedFile::fake()->image('lingkungan.jpg'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.nama', 'Lingkungan')
            ->assertJsonPath('data.deskripsi', 'Program lingkungan.');

        $program = Program::query()->firstOrFail();
        $oldImage = $program->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->post("/api/programs/{$program->id}", [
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

        $this->deleteJson("/api/programs/{$program->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Program berhasil dihapus.');

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($program->image);
    }

    public function test_program_api_validates_required_image_and_returns_json_errors(): void
    {
        $this->postJson('/api/programs', [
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
}
