@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <a href="/products" class="text-blue-600 hover:underline">&lt; Kembali</a>
    <h1 class="text-2xl font-bold">Tambah Data Inventory</h1>
</div>

<div class="bg-white shadow rounded-lg p-6">
    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="/products" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Gambar -->
        <div>
            <label class="block font-medium mb-1">Upload Gambar (Max 2MB)</label>
            <input type="file" name="gambar"
                accept="image/*"
                class="border w-full px-3 py-2 rounded-lg">
        </div>

        <!-- Nama Barang -->
        <div>
            <label class="block font-medium mb-1">Nama Barang</label>
            <input type="text" name="name"
                class="border w-full px-3 py-2 rounded-lg"
                placeholder="Contoh: Kertas A4" required>
        </div>

        <!-- Kategori -->
        <div>
            <label class="block font-medium mb-1">Kategori</label>
            <select name="category"
                class="border w-full px-3 py-2 rounded-lg" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="ATK">ATK</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Kebersihan">Kebersihan</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <!-- SKU -->
        <div>
            <label class="block font-medium mb-1">SKU</label>
            <input type="text" name="sku"
                class="border w-full px-3 py-2 rounded-lg"
                placeholder="Contoh: BRG001" required>
        </div>

        <!-- Stok -->
        <div>
            <label class="block font-medium mb-1">Stok</label>
            <input type="number" min="0" name="stock"
                class="border w-full px-3 py-2 rounded-lg"
                placeholder="Masukkan jumlah stok" required>
        </div>

        <!-- Harga -->
        <div>
            <label class="block font-medium mb-1">Harga</label>
            <input type="number" min="0" name="price"
                class="border w-full px-3 py-2 rounded-lg"
                placeholder="Masukkan harga barang" required>
        </div>

        <!-- Keterangan -->
        <div>
            <label class="block font-medium mb-1">Keterangan (Opsional)</label>
            <textarea name="description"
                class="border w-full px-3 py-2 rounded-lg"
                rows="3"
                placeholder="Contoh: Barang digunakan untuk kebutuhan kantor"></textarea>
        </div>

        <!-- Tombol Submit -->
        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>

    </form>
</div>

@endsection