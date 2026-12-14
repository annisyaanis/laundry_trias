<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - TRIAS LAUNDRY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-neutral-100 text-neutral-900 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md bg-white border border-neutral-200 rounded-2xl p-6 shadow-md">
    <div class="flex items-start justify-between gap-3 mb-4">
        <div>
            <h1 class="text-xl font-bold text-neutral-900">Daftar Akun Baru</h1>
            <p class="text-xs text-neutral-500 mt-0.5">Buat akun pelanggan untuk minta jemput cucian</p>
        </div>
        <a
            href="{{ route('landing') }}"
            class="px-3 py-1.5 text-xs font-medium text-neutral-700 bg-neutral-100 hover:bg-neutral-200 border border-neutral-300 rounded-lg transition"
        >
            &larr; Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3.5 text-xs text-rose-800 bg-rose-50 border border-rose-200 rounded-xl">
            <p class="font-semibold mb-1">Pendaftaran belum berhasil:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
        @csrf

        <div>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama lengkap"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
            @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                value="{{ old('no_hp') }}"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="15"
                autocomplete="off"
                placeholder="Nomor HP (contoh: 081234567890)"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
            @error('no_hp')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input
                type="text"
                name="alamat"
                value="{{ old('alamat') }}"
                placeholder="Alamat penjemputan"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
            @error('alamat')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                placeholder="Username"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
            @error('username')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Password"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Konfirmasi Password"
                required
                class="w-full px-3.5 py-2.5 text-sm bg-white border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-neutral-800"
            >
        </div>

        <p class="text-xs text-neutral-500">Password harus ada huruf kapital (A–Z), mengandung huruf, dan angka.</p>

        <button
            type="submit"
            class="w-full py-2.5 text-sm font-semibold text-white bg-neutral-800 hover:bg-neutral-900 rounded-xl transition cursor-pointer"
        >
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-xs text-neutral-500 mt-4">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-neutral-900 underline">Login</a>
    </p>
</div>

<script>
(function () {
    const cleanDigits = (val) => String(val || '').replace(/[^0-9]/g, '').slice(0, 15);

    const isPhoneInput = (el) => {
        if (!el || el.tagName !== 'INPUT') return false;
        const type = (el.type || '').toLowerCase();
        if (['password', 'email', 'hidden', 'checkbox', 'radio'].includes(type)) return false;
        const info = `${el.name || ''} ${el.id || ''} ${el.placeholder || ''}`.toLowerCase();
        return /no_?hp|nomor_?hp|telepon|telp|phone|wa|whatsapp/.test(info);
    };

    document.addEventListener('beforeinput', function (e) {
        if (!isPhoneInput(e.target)) return;
        if (typeof e.data === 'string' && e.data.length > 0 && !/^[0-9]+$/.test(e.data)) {
            e.preventDefault();
        }
    }, true);

    document.addEventListener('keydown', function (e) {
        if (!isPhoneInput(e.target)) return;
        if (e.ctrlKey || e.metaKey || e.altKey) return;
        const allowed = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
        if (allowed.includes(e.key)) return;
        if (e.key.length === 1 && !/^[0-9]$/.test(e.key)) e.preventDefault();
    }, true);

    const enforceDigits = function (e) {
        if (!isPhoneInput(e.target)) return;
        const cleaned = cleanDigits(e.target.value);
        if (e.target.value !== cleaned) {
            const pos = e.target.selectionStart;
            e.target.value = cleaned;
            if (typeof pos === 'number') {
                const next = Math.min(pos, cleaned.length);
                e.target.setSelectionRange(next, next);
            }
        }
    };

    document.addEventListener('input', enforceDigits, true);
    document.addEventListener('keyup', enforceDigits, true);
    document.addEventListener('paste', function (e) {
        if (!isPhoneInput(e.target)) return;
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
        const start = e.target.selectionStart ?? e.target.value.length;
        const end = e.target.selectionEnd ?? e.target.value.length;
        e.target.value = cleanDigits(e.target.value.slice(0, start) + pasted + e.target.value.slice(end));
    }, true);
})();
</script>
</body>
</html>
