<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('mahasiswa.kampus')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $kampus = Kampus::all();
        return view('admin.users.create', compact('kampus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,mahasiswa',
            'nim' => 'required_if:role,mahasiswa|nullable|string|unique:mahasiswas,nim',
            'kampus_id' => 'required_if:role,mahasiswa|nullable|exists:kampus,id',
            'prodi' => 'required_if:role,mahasiswa|nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        if ($validated['role'] === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'kampus_id' => $validated['kampus_id'],
                'nim' => $validated['nim'],
                'prodi' => $validated['prodi'],
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User "' . $user->name . '" berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('mahasiswa.kampus');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $kampus = Kampus::all();
        $user->load('mahasiswa');
        return view('admin.users.edit', compact('user', 'kampus'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,mahasiswa',
            'password' => 'nullable|string|min:8|confirmed',
            'nim' => 'nullable|string|unique:mahasiswas,nim,' . optional($user->mahasiswa)->id,
            'kampus_id' => 'nullable|exists:kampus,id',
            'prodi' => 'nullable|string',
        ]);

        $dataUser = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $dataUser['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUser);

        if ($validated['role'] === 'mahasiswa') {
            $user->mahasiswa()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => $validated['nim'] ?? optional($user->mahasiswa)->nim,
                    'kampus_id' => $validated['kampus_id'] ?? optional($user->mahasiswa)->kampus_id,
                    'prodi' => $validated['prodi'] ?? optional($user->mahasiswa)->prodi,
                ]
            );
        }

        return redirect()->route('admin.users.index')->with('success', 'User "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Cegah admin menghapus akunnya sendiri saat sedang login
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $namaUser = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User "' . $namaUser . '" berhasil dihapus.');
    }
}