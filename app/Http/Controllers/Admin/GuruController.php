<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with('user')->paginate(10);
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'guru',
        ]);

        Guru::create([
            'user_id' => $user->id,
            'nip' => $data['nip'] ?? null,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru ditambahkan');
    }

    public function edit(Guru $guru)
    {
        $guru->load('user');
        return view('admin.guru.edit', compact('guru'));
    }

    public function show(Guru $guru)
    {
        $guru->load('user');
        $absensis = $guru->user->absensis()->orderByDesc('tanggal')->paginate(20);
        return view('admin.guru.show', compact('guru', 'absensis'));
    }

    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guru->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $guru->update([
            'nip' => $data['nip'] ?? null,
        ]);

        $guru->user->update([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'] ? bcrypt($data['password']) : $guru->user->password,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru diperbarui');
    }

    public function destroy(Guru $guru)
    {
        $guru->user()->delete();
        $guru->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Guru dihapus');
    }
}
