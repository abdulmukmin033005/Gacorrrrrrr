<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $programs = Program::query()
            ->with('user:id,name')
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            $user = $request->user();

            return response()->json([
                'data' => $programs->map(function (Program $program) use ($user): array {
                    $hasImage = $program->image && Storage::disk('public')->exists($program->image);
                    $canManage = $program->isOwnedBy($user);

                    return [
                        'id' => $program->id,
                        'nama' => $program->nama,
                        'deskripsi' => $program->deskripsi,
                        'owner_name' => $program->user?->name,
                        'image_url' => $hasImage
                            ? asset('storage/'.$program->image)
                            : asset('images/default-program.svg'),
                        'can_edit' => $canManage,
                        'can_delete' => $canManage,
                    ];
                })->values(),
            ]);
        }

        return view('programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('programs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        $validated['image'] = $request->file('image')
            ->store('programs', 'public');
        Program::create($validated);

        return redirect()->route('programs.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program): View
    {
        $program->loadMissing('user:id,name');

        return view('programs.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Program $program): View
    {
        if (! $program->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit barang ini.');
        }

        return view('programs.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        if (! $program->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah barang ini.');
        }

        $validated = $request->validated();
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $oldImage = $program->image;
            $validated['image'] = $request->file('image')
                ->store('programs', 'public');
            $program->update($validated);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            $program->update($validated);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Program $program): RedirectResponse|JsonResponse
    {
        if (! $program->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus barang ini.');
        }

        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Barang berhasil dihapus.',
            ]);
        }

        return redirect()->route('programs.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
