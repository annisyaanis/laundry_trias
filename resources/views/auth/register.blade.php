@extends('layouts.app')
@section('title', 'Daftar Akun - Trias Laundry')
@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-neutral-200">
    <div class="w-full max-w-md bg-white border border-neutral-300 rounded-xl shadow-sm p-8">
        <h2 class="text-center text-lg font-bold text-neutral-800 mb-1">Daftar Akun</h2>
        <p class="text-center text-xs text-neutral-500 mb-5">Buat akun baru pelanggan Trias Laundry</p>

        @if($errors->any())
            <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-neutral-800 text-sm rounded">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
            @csrf
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="No. HP" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="password" name="password" placeholder="Password (min. 6 karakter)" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="password" name="password_confirmation" placeholder="Ulangi Password" required
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <button type="submit"
                class="w-full py-2.5 bg-neutral-700 hover:bg-neutral-800 text-white text-sm font-medium rounded-md transition">
                Daftar
            </button>
        </form>

        <p class="text-center text-xs text-neutral-600 mt-4">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold underline text-neutral-800">Login</a>
        </p>
    </div>
</div>
@endsection