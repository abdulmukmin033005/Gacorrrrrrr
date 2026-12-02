<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Models\Program;
use Illuminate\Http\JsonResponse;

class ProgramController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Program::query()->get(),
        ]);
    }

    public function store(ProgramRequest $request): JsonResponse
    {
        $program = Program::create($request->validated());

        return response()->json([
            'message' => 'Program berhasil ditambahkan.',
            'data' => $program,
        ], 201);
    }

    public function show(Program $program): JsonResponse
    {
        return response()->json(['data' => $program]);
    }

    public function update(ProgramRequest $request, Program $program): JsonResponse
    {
        $program->update($request->validated());

        return response()->json([
            'message' => 'Program berhasil diperbarui.',
            'data' => $program->refresh(),
        ]);
    }

    public function destroy(Program $program): JsonResponse
    {
        $program->delete();

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ]);
    }
}
