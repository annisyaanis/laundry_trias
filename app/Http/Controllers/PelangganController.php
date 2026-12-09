<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'pelanggan');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $pelanggan = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'no_hp' => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp')),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'no_hp'    => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required'     => 'Nama pelanggan wajib diisi.',
            'no_hp.required'    => 'Nomor HP wajib diisi.',
            'no_hp.regex'     => 'Nomor HP hanya boleh berisi angka (9–15 digit).',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'] ?? null,
            'username' => $validated['username'],
            'role'     => 'pelanggan',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $request->merge([
            'no_hp' => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp')),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'no_hp'    => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($pelanggan->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required'     => 'Nama pelanggan wajib diisi.',
            'no_hp.required'    => 'Nomor HP wajib diisi.',
            'no_hp.regex'     => 'Nomor HP hanya boleh berisi angka (9–15 digit).',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah terdaftar.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $dataUpdate = [
            'name'     => $validated['name'],
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'] ?? null,
            'username' => $validated['username'],
        ];

        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $pelanggan->update($dataUpdate);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}