<?php

namespace Tests\Feature;

use App\Models\Program;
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

    public function test_web_crud_can_create_read_update_and_delete_programs(): void
    {
        $this->get(route('programs.index'))->assertOk();
        $this->get(route('programs.create'))->assertOk();

        $this->post(route('programs.store'), [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program di bidang lingkungan.',
            'image' => UploadedFile::fake()->image('lingkungan.jpg'),
        ])->assertRedirect(route('programs.index'));

        $program = Program::query()->firstOrFail();
        $this->get(route('programs.index'))->assertSee('Lingkungan');
        $this->get(route('programs.edit', $program->id))->assertOk();
        $this->get(route('programs.show', $program))->assertOk();

        $this->put(route('programs.update', $program->id), [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program pengelolaan lingkungan.',
            'image' => UploadedFile::fake()->image('bersih.jpg'),
        ])->assertRedirect(route('programs.index'));

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Lingkungan Bersih',
        ]);

        $this->delete(route('programs.destroy', $program->id))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }
}
