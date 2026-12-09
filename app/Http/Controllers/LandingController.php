<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Pesanan;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::where('status_aktif', 1)->get();

        $hasilCek = null;
        if ($request->filled('kode_pesanan')) {
            $hasilCek = Pesanan::with(['user', 'details.layanan'])
                ->where('kode_pesanan', trim($request->kode_pesanan))
                ->first();
        }

        $activeModal = null;
        if ($request->routeIs('login')) {
            $activeModal = 'login';
        } elseif ($request->routeIs('register')) {
            $activeModal = 'register';
        }

        return view('landing.index', compact('layanan', 'hasilCek', 'activeModal'));
    }
}