<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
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
        $user = Auth::user();

        $request->merge([
            'no_hp' => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp')),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'no_hp'    => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.regex'      => 'Nomor HP hanya boleh berisi angka (9–15 digit).',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $dataUpdate = [
            'name'   => $validated['name'],
            'no_hp'  => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataUpdate);

        return redirect()->back()
            ->with('success', 'Profil akun berhasil diperbarui.');
    }
}