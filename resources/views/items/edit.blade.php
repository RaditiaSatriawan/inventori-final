@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data"
        class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Barang</label>
                <input type="text" name="code" value="{{ old('code', $item->code) }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Barang</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $item->category) }}"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Supplier</label>
                <select name="suppliers[]" multiple
                    class="border-gray-300 rounded-lg w-full px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ in_array($supplier->id, $item->suppliers->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $item->stock) }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $item->price) }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 px-4 py-2">{{ old('description', $item->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar</label>
                @if ($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}" alt="Gambar Barang"
                        class="w-32 h-32 object-cover rounded-lg mb-2 border border-gray-200">
                @endif
                <input type="file" name="image" class="w-full text-sm text-gray-700">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('items.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                Batal
            </a>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm">
                Update Barang
            </button>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new TomSelect('select[name="suppliers[]"]', {
        plugins: ['remove_button'],
        placeholder: 'Pilih supplier...',
    });
});
</script>
@endsection
