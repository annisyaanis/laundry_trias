@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('admin_content')
@php
    $searchValue = $search ?? request('search', '');
@endphp

<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-lg font-bold text-neutral-800 dark:text-neutral-100">Data Pelanggan</h1>

        <button
            type="button"
            onclick="openModal('modalTambahPelanggan')"
            class="px-4 py-2 text-sm font-medium text-white bg-neutral-800 hover:bg-neutral-900 rounded-lg cursor-pointer"
        >
            + Tambah Pelanggan
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 text-sm text-rose-800 bg-rose-50 border border-rose-200 rounded-lg">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('pelanggan.index') }}" class="flex flex-wrap items-center gap-2">
        <input
            type="text"
            name="search"
            value="{{ $searchValue }}"
            placeholder="Cari nama, username, atau no HP..."
            class="w-full sm:w-72 px-3 py-2 text-sm bg-white dark:bg-neutral-800 border border-neutral-300 dark:border-neutral-700 rounded-lg"
        >
        <button
            type="submit"
            class="px-4 py-2 text-sm font-medium text-white bg-neutral-700 hover:bg-neutral-800 rounded-lg cursor-pointer"
        >
            Cari
        </button>
        <a
            href="{{ route('pelanggan.index') }}"
            class="px-4 py-2 text-sm font-medium text-neutral-700 dark:text-neutral-200 bg-neutral-100 dark:bg-neutral-700 hover:bg-neutral-200 dark:hover:bg-neutral-600 rounded-lg"
        >
            Reset
        </a>
    </form>

    <div class="bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-neutral-50 dark:bg-neutral-900/50 border-b border-neutral-200 dark:border-neutral-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold w-14">No</th>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Username</th>
                        <th class="px-4 py-3 font-semibold">Nomor HP</th>
                        <th class="px-4 py-3 font-semibold">Alamat</th>
                        <th class="px-4 py-3 font-semibold text-right w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse($pelanggan as $index => $item)
                        @php
                            $rowId = data_get($item, 'id') ?? data_get($item, 'id_user') ?? data_get($item, 'id_pelanggan');
                            $rowNumber = method_exists($pelanggan, 'firstItem')
                                ? ($pelanggan->firstItem() + $index)
                                : ($loop->iteration);
                            $namaVal = data_get($item, 'name') ?? data_get($item, 'nama') ?? '-';
                            $hpVal = data_get($item, 'no_hp') ?? data_get($item, 'telepon') ?? '-';
                            $alamatVal = data_get($item, 'alamat') ?? '-';
                        @endphp
                        <tr>
                            <td class="px-4 py-3">{{ $rowNumber }}</td>
                            <td class="px-4 py-3 font-medium">{{ $namaVal }}</td>
                            <td class="px-4 py-3">{{ data_get($item, 'username') ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $hpVal }}</td>
                            <td class="px-4 py-3">{{ $alamatVal }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @if(!empty($rowId))
                                    <button
                                        type="button"
                                        onclick="openModal('modalEditPelanggan{{ $rowId }}')"
                                        class="px-2.5 py-1 text-xs font-medium bg-amber-100 text-amber-800 hover:bg-amber-200 rounded cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form
                                        action="{{ route('pelanggan.destroy', ['pelanggan' => $rowId]) }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Hapus data pelanggan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-xs font-medium bg-rose-100 text-rose-700 hover:bg-rose-200 rounded cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-neutral-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-neutral-500">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($pelanggan, 'links'))
        <div>
            {{ $pelanggan->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Pelanggan -->
<div
    id="modalTambahPelanggan"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
    onclick="if(event.target === this) closeModal('modalTambahPelanggan')"
>
    <div class="w-full max-w-md bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-3">
            <h2 class="text-base font-bold">Tambah Pelanggan</h2>
            <button type="button" onclick="closeModal('modalTambahPelanggan')" class="text-lg leading-none cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nomor HP</label>
                <input
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="15"
                    autocomplete="off"
                    placeholder="081234567890"
                    required
                    class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg"
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">{{ old('alamat') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalTambahPelanggan')" class="px-4 py-2 text-sm bg-neutral-100 dark:bg-neutral-700 rounded-lg cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-neutral-800 hover:bg-neutral-900 rounded-lg cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
@foreach($pelanggan as $item)
    @php
        $rowId = data_get($item, 'id') ?? data_get($item, 'id_user') ?? data_get($item, 'id_pelanggan');
    @endphp
    @if(!empty($rowId))
        <div
            id="modalEditPelanggan{{ $rowId }}"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
            onclick="if(event.target === this) closeModal('modalEditPelanggan{{ $rowId }}')"
        >
            <div class="w-full max-w-md bg-white dark:bg-neutral-800 rounded-xl border border-neutral-200 dark:border-neutral-700 p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-neutral-200 dark:border-neutral-700 pb-3">
                    <h2 class="text-base font-bold">Edit Pelanggan</h2>
                    <button type="button" onclick="closeModal('modalEditPelanggan{{ $rowId }}')" class="text-lg leading-none cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('pelanggan.update', ['pelanggan' => $rowId]) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" name="name" value="{{ old('name', data_get($item, 'name') ?? data_get($item, 'nama')) }}" required class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Nomor HP</label>
                        <input
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp', data_get($item, 'no_hp') ?? data_get($item, 'telepon')) }}"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="15"
                            autocomplete="off"
                            placeholder="081234567890"
                            required
                            class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', data_get($item, 'username')) }}" required class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">{{ old('alamat', data_get($item, 'alamat')) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3 py-2 text-sm bg-white dark:bg-neutral-900 border border-neutral-300 dark:border-neutral-700 rounded-lg">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('modalEditPelanggan{{ $rowId }}')" class="px-4 py-2 text-sm bg-neutral-100 dark:bg-neutral-700 rounded-lg cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-neutral-800 hover:bg-neutral-900 rounded-lg cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.classList.add('flex');
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.classList.remove('flex');
}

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
    document.addEventListener('compositionend', enforceDigits, true);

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
@endsection
