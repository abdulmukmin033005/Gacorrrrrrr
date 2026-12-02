<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_crud_can_create_read_update_and_delete_programs(): void
    {
        $this->get(route('programs.index'))->assertOk();
        $this->get(route('programs.create'))->assertOk();

        $this->post(route('programs.store'), [
            'nama' => 'Lingkungan',
            'deskripsi' => 'Program di bidang lingkungan.',
        ])->assertRedirect(route('programs.index'));

        $program = Program::query()->firstOrFail();
        $this->get(route('programs.index'))->assertSee('Lingkungan');
        $this->get(route('programs.edit', $program->id))->assertOk();

        $this->put(route('programs.update', $program->id), [
            'nama' => 'Lingkungan Bersih',
            'deskripsi' => 'Program pengelolaan lingkungan.',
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
