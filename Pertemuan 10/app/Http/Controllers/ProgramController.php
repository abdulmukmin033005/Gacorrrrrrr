<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->get();

        return view('programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('programs.create');
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        Program::create($request->validated());

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $program = Program::findOrFail($id);

        return view('programs.edit', compact('program'));
    }

    public function update(ProgramRequest $request, int $id): RedirectResponse
    {
        $program = Program::findOrFail($id);
        $program->update($request->validated());

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Program::findOrFail($id)->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }
}
