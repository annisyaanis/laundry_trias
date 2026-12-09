@extends('layouts.app')
@section('title', 'Login - Trias Laundry')
@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-neutral-200">
    <div class="w-full max-w-md bg-white border border-neutral-300 rounded-xl shadow-sm p-8">
        <div class="w-full h-32 bg-neutral-200 border border-neutral-300 rounded-lg flex flex-col items-center justify-center mb-6">
            <span class="text-xl font-bold tracking-widest text-neutral-700">TRIAS LAUNDRY</span>
            <span class="text-xs text-neutral-500 mt-1">Sistem Informasi Manajemen Laundry</span>
        </div>

        <h2 class="text-center text-lg font-bold text-neutral-800 mb-4">Login</h2>

        @if($errors->any())
            <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-neutral-800 text-sm rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="password" name="password" placeholder="Password" required
                class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <button type="submit"
                class="w-full py-2.5 bg-neutral-700 hover:bg-neutral-800 text-white text-sm font-medium rounded-md transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-neutral-600 mt-5">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold underline text-neutral-800">Daftar</a>
        </p>

        <p class="text-center text-xs text-neutral-500 mt-3">
            <a href="{{ route('landing') }}" class="hover:underline text-neutral-700">
                &larr; Kembali ke Halaman Utama
            </a>
        </p>
    </div>
</div>
@endsection