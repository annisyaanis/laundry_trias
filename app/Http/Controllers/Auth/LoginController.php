<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $request->session()->regenerateToken();

        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function login(Request $request)
    {
        $usernameInput = trim((string) $request->input('username', ''));
        $passwordInput = (string) $request->input('password', '');

        $request->merge([
            'username' => $usernameInput,
        ]);

        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $usernameInput)->first()
            ?? User::whereRaw('LOWER(username) = ?', [mb_strtolower($usernameInput)])->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Username atau password salah.',
                ]);
        }

        $storedPassword = (string) $user->password;
        $passwordValid = false;

        if ($storedPassword !== '' && password_get_info($storedPassword)['algo'] !== null) {
            $passwordValid = Hash::check($passwordInput, $storedPassword);
        } else {
            $passwordValid = hash_equals($storedPassword, $passwordInput);
            if ($passwordValid) {
                $user->update(['password' => $passwordInput]);
            }
        }

        if (!$passwordValid) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Username atau password salah.',
                ]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $request->session()->forget('url.intended');

        Auth::guard('web')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('landing')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    protected function redirectByRole(User $user)
    {
        $role = strtolower(trim((string) ($user->role ?? 'pelanggan')));

        if ($role === 'admin') {
            return redirect()->route('dashboard.index');
        }

        return redirect()->route('portal.beranda');
    }
}
