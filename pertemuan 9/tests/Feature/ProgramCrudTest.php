<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_index_page_loads(): void
    {
        Program::create([
            'nama' => 'Webinar',
            'deskripsi' => 'Pelatihan web',
        ]);

        $response = $this->get('/programs');

        $response->assertOk();
        $response->assertSee('Webinar');
    }

    public function test_program_can_be_created_updated_and_deleted(): void
    {
        $this->get(route('programs.create'))->assertOk();

        $this->post(route('programs.store'), [
            'nama' => 'Webinar',
            'deskripsi' => 'Pelatihan web',
        ])->assertRedirect(route('programs.index'));

        $program = Program::where('nama', 'Webinar')->firstOrFail();
        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Webinar',
            'deskripsi' => 'Pelatihan web',
        ]);

        $this->get(route('programs.edit', $program->id))
            ->assertOk()
            ->assertSee('Webinar');

        $this->put(route('programs.update', $program->id), [
            'nama' => 'Webinar Laravel',
            'deskripsi' => 'Pelatihan Laravel',
        ])->assertRedirect(route('programs.index'));

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Webinar Laravel',
            'deskripsi' => 'Pelatihan Laravel',
        ]);

        $this->delete(route('programs.destroy', $program->id))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }
}
