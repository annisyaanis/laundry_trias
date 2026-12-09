<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ThemeController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        $theme =$request->input('theme');
        session(['theme' => $theme]);

        if (Auth::check() && Schema::hasColumn('users', 'theme')) {
            Auth::user()->update(['theme' => $theme]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'theme' => $theme,
            ]);
        }

        return back();
    }
}