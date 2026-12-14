<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $namaInput = trim((string) $request->input('nama', $request->input('name', '')));

        $request->merge([
            'nama'     => $namaInput,
            'no_hp'    => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp', '')),
            'alamat'   => trim((string) $request->input('alamat', '')),
            'username' => trim((string) $request->input('username', '')),
        ]);

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'no_hp'    => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
            'alamat'   => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[a-zA-Z])(?=.*[0-9]).+$/',
            ],
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.regex'      => 'Nomor HP hanya boleh berisi angka (8–15 digit).',
            'alamat.required'    => 'Alamat penjemputan wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex'     => 'Password harus ada huruf kapital (A–Z), mengandung huruf, dan angka.',
        ]);

        $userModel = new User();
        $casts = $userModel->getCasts();
        $passwordValue = (($casts['password'] ?? null) === 'hashed')
            ? $validated['password']
            : Hash::make($validated['password']);

        $dataCreate = [
            'nama'     => $validated['nama'],
            'username' => $validated['username'],
            'password' => $passwordValue,
            'role'     => 'pelanggan',
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'],
        ];

        if (in_array('created_at', $userModel->getFillable(), true)) {
            $dataCreate['created_at'] = now();
        }

        $user = User::create($dataCreate);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.beranda')
            ->with('success', 'Registrasi berhasil. Selamat datang di Trias Laundry!');
    }
}
