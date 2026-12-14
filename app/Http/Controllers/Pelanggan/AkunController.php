<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('portal_pelanggan.akun', compact('user'));
    }

    public function update(Request $request)
    {
        $authUser = Auth::user();
        $user = User::where('id_user', $authUser->id_user ?? $authUser->id)->firstOrFail();

        $namaInput = trim((string) $request->input('nama', $request->input('name', '')));

        $request->merge([
            'nama'   => $namaInput,
            'no_hp'  => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp', '')),
            'alamat' => trim((string) $request->input('alamat', '')),
        ]);

        $passwordRules = ['nullable', 'string', 'min:6'];
        if ($request->filled('password_confirmation')) {
            $passwordRules[] = 'confirmed';
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'no_hp'    => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => $passwordRules,
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.regex'      => 'Nomor HP hanya boleh berisi angka (8–15 digit).',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->nama   = $validated['nama'];
        $user->no_hp  = $validated['no_hp'];
        $user->alamat = $validated['alamat'] !== '' ? $validated['alamat'] : null;

        if (!empty($validated['password'])) {
            $casts = $user->getCasts();
            $user->password = (($casts['password'] ?? null) === 'hashed')
                ? $validated['password']
                : Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('portal.akun')
            ->with('success', 'Profil akun berhasil diperbarui.');
    }
}
