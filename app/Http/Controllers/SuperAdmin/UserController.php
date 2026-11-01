<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Akun Super Admin (TIK) tidak boleh diubah atau dihapus dari menu ini,
     * karena form hanya menyediakan role Admin, Pembimbing, dan Mahasiswa.
     */
    private function guardSuperAdmin(User $user): void
    {
        abort_if(
            $user->role === 'super_admin',
            403,
            'Akun Super Admin tidak dapat diubah dari menu ini.'
        );
    }

    public function index()
    {
        $users = User::with('mahasiswa.kampus', 'bidang')->latest()->paginate(10);
        return view('super-admin.users.index', compact('users'));
    }

    public function create()
    {
        $kampus = Kampus::all();
        $bidang = Bidang::orderBy('nama_bidang')->get();
        return view('super-admin.users.create', compact('kampus', 'bidang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,pembimbing,mahasiswa',
            'bidang_id' => 'required_if:role,pembimbing|nullable|exists:bidangs,id',
            'nim' => 'required_if:role,mahasiswa|nullable|string|unique:mahasiswas,nim',
            'kampus_id' => 'required_if:role,mahasiswa|nullable|exists:kampus,id',
            'prodi' => 'required_if:role,mahasiswa|nullable|string',
        ], [
            'bidang_id.required_if' => 'Pilih bidang yang akan dibimbing oleh pembimbing ini.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'bidang_id' => $validated['role'] === 'pembimbing' ? $validated['bidang_id'] : null,
            'email_verified_at' => now(), // akun buatan admin langsung terverifikasi
        ]);

        if ($validated['role'] === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'kampus_id' => $validated['kampus_id'],
                'nim' => $validated['nim'],
                'prodi' => $validated['prodi'],
            ]);
        }

        return redirect()->route('super-admin.users.index')
            ->with('success', 'User "' . $user->name . '" berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('mahasiswa.kampus', 'bidang');
        return view('super-admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->guardSuperAdmin($user);

        $kampus = Kampus::all();
        $bidang = Bidang::orderBy('nama_bidang')->get();
        $user->load('mahasiswa');
        return view('super-admin.users.edit', compact('user', 'kampus', 'bidang'));
    }

    public function update(Request $request, User $user)
    {
        $this->guardSuperAdmin($user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,pembimbing,mahasiswa',
            'bidang_id' => 'required_if:role,pembimbing|nullable|exists:bidangs,id',
            'password' => 'nullable|string|min:8|confirmed',
            'nim' => 'nullable|string|unique:mahasiswas,nim,' . optional($user->mahasiswa)->id,
            'kampus_id' => 'nullable|exists:kampus,id',
            'prodi' => 'nullable|string',
        ], [
            'bidang_id.required_if' => 'Pilih bidang yang akan dibimbing oleh pembimbing ini.',
        ]);

        $dataUser = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'bidang_id' => $validated['role'] === 'pembimbing' ? $validated['bidang_id'] : null,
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

        return redirect()->route('super-admin.users.index')
            ->with('success', 'User "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->guardSuperAdmin($user);

        // Cegah menghapus akun sendiri saat sedang login
        if ($user->id === Auth::id()) {
            return redirect()->route('super-admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $namaUser = $user->name;
        $user->delete();

        return redirect()->route('super-admin.users.index')
            ->with('success', 'User "' . $namaUser . '" berhasil dihapus.');
    }
}