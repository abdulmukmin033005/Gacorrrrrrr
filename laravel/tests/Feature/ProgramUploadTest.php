<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_crud_and_image_upload_work(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();

        $this->actingAs($owner)->get(route('programs.index'))->assertOk();

        $this->actingAs($owner)->post(route('programs.store'), [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program lingkungan.',
            'image' => UploadedFile::fake()->image('lingkungan.jpg'),
        ])->assertRedirect(route('programs.index'));

        $program = Program::query()->firstOrFail();
        $oldImage = $program->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($owner)->get(route('programs.show', $program))->assertOk();
        $this->actingAs($owner)->get(route('programs.edit', $program))->assertOk();

        $this->actingAs($owner)->put(route('programs.update', $program), [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program lingkungan diperbarui.',
        ])->assertRedirect(route('programs.index'));
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($owner)->put(route('programs.update', $program), [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program lingkungan diperbarui.',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('programs.index'));

        $program->refresh();
        $this->assertNotSame($oldImage, $program->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($program->image);

        $this->actingAs($owner)->delete(route('programs.destroy', $program))
            ->assertRedirect(route('programs.index'));
        Storage::disk('public')->assertMissing($program->image);
        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }

    public function test_store_rejects_missing_pdf_and_oversized_images(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();

        $this->actingAs($owner)->from(route('programs.create'))
            ->post(route('programs.store'), [
                'nama' => 'Tanpa Gambar',
                'deskripsi' => 'Deskripsi.',
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($owner)->post(route('programs.store'), [
            'nama' => 'PDF',
            'deskripsi' => 'Deskripsi.',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->actingAs($owner)->post(route('programs.store'), [
            'nama' => 'Gambar Besar',
            'deskripsi' => 'Deskripsi.',
            'image' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('programs', 0);
    }

    public function test_uploaded_public_image_is_served_via_storage_fallback_route(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('programs/contoh.jpg', 'fake-image-bytes');

        $this->get('/storage/programs/contoh.jpg')
            ->assertOk();

        $this->get('/storage/programs/tidak-ada.jpg')
            ->assertNotFound();
    }
}
