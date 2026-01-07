@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari barang..."
                class="border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Cari</button>
        </form>

        <a href="{{ route('items.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Barang
        </a>
    </div>

    <div class="mb-6">
        <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Cari Barang</label>
                <input type="text" name="q" value="{{ request('q') }}" 
                    class="border-gray-300 rounded-lg w-64" placeholder="Nama atau kode barang...">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Kategori</label>
                <select name="category" class="border-gray-300 rounded-lg w-48">
                    <option value="">Semua</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Harga Min</label>
                <input type="number" name="min_price" value="{{ request('min_price') }}" 
                    class="border-gray-300 rounded-lg w-32">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Harga Max</label>
                <input type="number" name="max_price" value="{{ request('max_price') }}" 
                    class="border-gray-300 rounded-lg w-32">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Filter
            </button>
            <a href="{{ route('items.index') }}" class="text-gray-500 underline text-sm">Reset</a>
        </form>
    </div>

    <div class="mb-4">
        <a href="{{ route('items.export.pdf') }}" 
            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition inline-block">
            📄 Export PDF
        </a>
    </div>

    <table class="w-full border-collapse text-sm">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="p-3 text-left">Kode</th>
                <th class="p-3 text-left">Nama</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-left">Jumlah</th>
                <th class="p-3 text-left">Harga</th>
                <th class="p-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $item->code }}</td>
                    <td class="p-3">{{ $item->name }}</td>
                    <td class="p-3">{{ $item->category }}</td>
                    <td class="p-3">{{ $item->stock }}</td>
                    <td class="p-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:underline">Lihat</a>
                        <a href="{{ route('items.edit', $item) }}" class="text-yellow-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('items.destroy', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline"
                                onclick="return confirm('Hapus barang ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
@endsection
