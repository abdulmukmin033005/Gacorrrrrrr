<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(): JsonResponse
    {
        $programs = Program::query()
            ->latest()
            ->get()
            ->map(fn (Program $program): array => $this->programData($program));

        return response()->json(['data' => $programs]);
    }

    public function store(StoreProgramRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['image'] = $request->file('image')->store('programs', 'public');

        $program = Program::create($validated);

        return response()->json([
            'data' => $this->programData($program),
            'message' => 'Program berhasil ditambahkan.',
        ], 201);
    }

    public function show(Program $program): JsonResponse
    {
        return response()->json(['data' => $this->programData($program)]);
    }

    public function update(UpdateProgramRequest $request, Program $program): JsonResponse
    {
        $validated = $request->validated();
        $newImage = $request->file('image');
        $oldImage = $program->image;
        unset($validated['image']);

        if ($newImage) {
            $validated['image'] = $newImage->store('programs', 'public');
        }

        $program->update($validated);

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return response()->json([
            'data' => $this->programData($program->refresh()),
            'message' => 'Program berhasil diperbarui.',
        ]);
    }

    public function destroy(Program $program): JsonResponse
    {
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json(['message' => 'Program berhasil dihapus.']);
    }

    /**
     * @return array{id: int, nama: string, deskripsi: string, image: ?string, image_url: string}
     */
    private function programData(Program $program): array
    {
        return [
            'id' => $program->id,
            'nama' => $program->nama,
            'deskripsi' => $program->deskripsi,
            'image' => $program->image,
            'image_url' => $program->image
                ? Storage::disk('public')->url($program->image)
                : asset('images/default-program.svg'),
        ];
    }
}
