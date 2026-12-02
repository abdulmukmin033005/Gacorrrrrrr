<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    // Menampilkan semua data program
    public function index()
    {
        $programs = Program::query()->get();

        return view('programs.index', compact('programs'));
    }

    // Menampilkan halaman tambah program
    public function create()
    {
        return view('programs.create');
    }

    // Menyimpan data program
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        Program::create($validated);

        return redirect()->route('programs.index');
    }

    // Menampilkan halaman edit
    public function edit(int $id)
    {
        $program = Program::findOrFail($id);

        return view('programs.edit', compact('program'));
    }

    // Memperbarui data program
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        $program = Program::findOrFail($id);

        $program->update($validated);

        return redirect()->route('programs.index');
    }

    // Menghapus data program
    public function destroy(int $id)
    {
        $program = Program::findOrFail($id);

        $program->delete();

        return redirect()->route('programs.index');
    }
}