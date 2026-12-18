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
        $validated['user_id'] = auth('api')->id();
        $validated['image'] = $request->file('image')->store('programs', 'public');

        $program = Program::create($validated);

        return response()->json([
            'data' => $this->programData($program),
            'message' => 'Barang berhasil ditambahkan.',
        ], 201);
    }

    public function show(Program $program): JsonResponse
    {
        return response()->json(['data' => $this->programData($program)]);
    }

    public function update(UpdateProgramRequest $request, Program $program): JsonResponse
    {
        if (! $program->isOwnedBy(auth('api')->user())) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk mengubah barang ini.',
            ], 403);
        }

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
            'message' => 'Barang berhasil diperbarui.',
        ]);
    }

    public function destroy(Program $program): JsonResponse
    {
        if (! $program->isOwnedBy(auth('api')->user())) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk menghapus barang ini.',
            ], 403);
        }

        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return response()->json(['message' => 'Barang berhasil dihapus.']);
    }

    /**
     * @return array{id: int, user_id: ?int, nama: string, deskripsi: string, image: ?string, image_url: string}
     */
    private function programData(Program $program): array
    {
        $hasImage = $program->image && Storage::disk('public')->exists($program->image);

        return [
            'id' => $program->id,
            'user_id' => $program->user_id,
            'nama' => $program->nama,
            'deskripsi' => $program->deskripsi,
            'image' => $program->image,
            'image_url' => $hasImage
                ? asset('storage/'.$program->image)
                : asset('images/default-program.svg'),
        ];
    }
}
