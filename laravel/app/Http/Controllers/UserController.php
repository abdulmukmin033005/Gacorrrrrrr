<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withCount(['items', 'programs'])
            ->latest()
            ->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $isAdmin = (bool) $request->user()?->isAdmin();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'password' => 'required|string|min:8',
        ];

        if ($isAdmin) {
            $rules['role'] = ['nullable', 'in:admin,member'];
        }

        $validated = $request->validate($rules, $this->validationMessages());
        $validated['role'] = $isAdmin ? ($validated['role'] ?? 'member') : 'member';

        $user = User::create($validated);

        if ($isAdmin) {
            return redirect()->route('users.index')
                ->with('success', 'Anggota berhasil ditambahkan.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Selamat datang di Barterin, ' . $user->name . '!');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'role' => ['required', 'in:admin,member'],
            'password' => 'nullable|string|min:8',
        ], $this->validationMessages());

        if ($user->id === $request->user()?->id && $validated['role'] !== 'admin') {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['role' => 'Anda tidak dapat menurunkan peran admin akun Anda sendiri.']);
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan anggota lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal :min karakter.',
            'phone.max' => 'Nomor telepon maksimal :max karakter.',
            'phone.regex' => 'Format nomor telepon hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
            'role.required' => 'Peran anggota wajib dipilih.',
            'role.in' => 'Peran hanya boleh admin atau member.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal :min karakter.',
        ];
    }
}
