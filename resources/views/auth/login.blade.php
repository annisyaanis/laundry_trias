<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun - TRIAS LAUNDRY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-neutral-950 text-neutral-100 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md bg-neutral-900 border border-neutral-800 rounded-2xl p-6 shadow-xl">
    <div class="flex items-start justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold text-white">Login Akun</h1>
            <p class="text-xs text-neutral-400 mt-0.5">Masuk untuk pesan antar jemput &amp; cek pesanan</p>
        </div>
        <a
            href="{{ url('/') }}"
            class="px-3 py-1.5 text-xs font-medium text-neutral-200 bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 rounded-lg transition"
        >
            &larr; Kembali
        </a>
    </div>

    @if($errors->has('login') || $errors->any())
        <div class="mb-4 px-4 py-3 text-sm text-neutral-100 bg-neutral-800/90 border border-neutral-700 rounded-xl">
            {{ $errors->first('login') ?: $errors->first() }}
        </div>
    @endif

    @if(session('status') || session('success'))
        <div class="mb-4 px-4 py-3 text-sm text-emerald-200 bg-emerald-950/60 border border-emerald-800 rounded-xl">
            {{ session('status') ?? session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="username" class="sr-only">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Username"
                autocomplete="username"
                required
                class="w-full px-4 py-3 text-sm bg-neutral-900 text-white placeholder-neutral-500 border border-neutral-700 rounded-xl focus:outline-none focus:border-neutral-500"
            >
        </div>

        <div>
            <label for="password" class="sr-only">Password</label>
            <div class="relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                    class="w-full px-4 py-3 pr-11 text-sm bg-neutral-900 text-white placeholder-neutral-500 border border-neutral-700 rounded-xl focus:outline-none focus:border-neutral-500"
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    aria-label="Tampilkan atau sembunyikan password"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-neutral-400 hover:text-white cursor-pointer"
                >
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="w-full py-3 text-sm font-semibold text-white bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 rounded-xl transition cursor-pointer"
        >
            Masuk
        </button>
    </form>

    <p class="text-center text-xs text-neutral-400 mt-5">
        Belum punya akun?
        <a href="{{ url('/register') }}" class="font-semibold text-white underline underline-offset-4 hover:text-neutral-200">
            Daftar Akun
        </a>
    </p>
</div>

<script>
(function () {
    const btn = document.getElementById('togglePasswordBtn');
    const input = document.getElementById('password');
    if (btn && input) {
        btn.addEventListener('click', function () {
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    }
})();
</script>
</body>
</html>
