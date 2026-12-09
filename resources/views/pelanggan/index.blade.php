@extends('layouts.admin')
@section('title', 'Data Pelanggan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Data Pelanggan</h1>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari pelanggan..."
        class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm">
</form>

<a href="{{ route('pelanggan.create') }}"
   class="block w-full text-center py-2.5 bg-neutral-700 hover:bg-neutral-800 text-white text-sm font-medium rounded-md mb-4">
    + Tambah Pelanggan
</a>

<div class="border border-neutral-300 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead class="bg-neutral-200 border-b border-neutral-300">
            <tr>
                <th class="p-3 w-14 text-center">No</th>
                <th class="p-3">Nama</th>
                <th class="p-3">No. HP</th>
                <th class="p-3">Alamat</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($pelanggan as $index => $plg)
            <tr>
                <td class="p-3 text-center font-semibold text-neutral-700">{{ $index + 1 }}</td>
                <td class="p-3 font-medium">{{ $plg->nama }}</td>
                <td class="p-3">{{ $plg->no_hp }}</td>
                <td class="p-3">{{ $plg->alamat }}</td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('pelanggan.show', $plg->id_user) }}" class="px-2.5 py-1 bg-neutral-100 border border-neutral-300 text-neutral-800 text-xs rounded">Detail</a>
                    <a href="{{ route('pelanggan.edit', $plg->id_user) }}" class="px-2.5 py-1 bg-neutral-200 text-neutral-800 text-xs rounded">Edit</a>
                    <form action="{{ route('pelanggan.destroy', $plg->id_user) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
                        @csrf @method('DELETE')
                        <button class="px-2.5 py-1 bg-neutral-700 text-white text-xs rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-4 text-center text-neutral-500">Belum ada data pelanggan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection