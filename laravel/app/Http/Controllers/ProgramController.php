<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Item;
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
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $query = Program::query()
            ->with('user:id,name')
            ->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            });
        }

        if (in_array($statusFilter, ['open', 'traded'], true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = '';
        }

        $programs = $query->get();

        $itemQuery = Item::query()
            ->with('user:id,name,phone')
            ->latest();

        if ($search !== '') {
            $itemQuery->where(function ($builder) use ($search): void {
                $builder->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%')
                    ->orWhere('barang_dicari', 'like', '%'.$search.'%');
            });
        }

        if ($statusFilter !== '') {
            $itemQuery->where('status', $statusFilter);
        }

        $items = $itemQuery->get();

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
                        'status' => $program->status ?? 'open',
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

        return view('programs.index', compact('programs', 'items', 'search', 'statusFilter'));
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
    public function show(Request $request, Program $program): View
    {
        $program->loadMissing([
            'user:id,name,phone',
            'offers' => fn ($query) => $query->latest(),
            'offers.proposer:id,name,phone',
            'offers.offeredProgram:id,nama,image',
        ]);

        $myOpenPrograms = $request->user()
            ? Program::query()
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $program->id)
                ->where('status', 'open')
                ->latest()
                ->get(['id', 'nama'])
            : collect();

        return view('programs.show', compact('program', 'myOpenPrograms'));
    }

    public function toggleStatus(Request $request, Program $program): RedirectResponse
    {
        if (! $program->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status barang ini.');
        }

        $nextStatus = $program->isTraded() ? 'open' : 'traded';
        $program->update(['status' => $nextStatus]);

        $message = $nextStatus === 'traded'
            ? 'Barang ditandai Sudah Ditukar.'
            : 'Barang dibuka kembali untuk barter.';

        return redirect()
            ->route('programs.show', $program)
            ->with('success', $message);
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
