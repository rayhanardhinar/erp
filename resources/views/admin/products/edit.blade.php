@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

@if ($errors->any())
<div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
    <ul class="list-disc ml-5">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.update', $product->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-6 rounded-lg shadow w-full max-w-2xl">

    @csrf
    @method('PUT')

    {{-- Nama --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Nama Produk</label>
        <input type="text"
            name="name"
            class="w-full border px-3 py-2 rounded"
            value="{{ old('name', $product->name) }}"
            required>
    </div>

    {{-- SKU --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">SKU</label>
        <input type="text"
            name="sku"
            class="w-full border px-3 py-2 rounded"
            value="{{ old('sku', $product->sku) }}"
            required>
    </div>

    {{-- Kategori --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Kategori</label>
        <select name="category" class="w-full border px-3 py-2 rounded">
            <option value="" {{ $product->category == '' ? 'selected' : '' }}>Pilih Kategori</option>
            <option value="ATK" {{ $product->category == 'ATK' ? 'selected' : '' }}>ATK</option>
            <option value="Elektronik" {{ $product->category == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
            <option value="Kebersihan" {{ $product->category == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
        </select>
    </div>

    {{-- Harga --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Harga</label>
        <input type="number"
            name="price"
            class="w-full border px-3 py-2 rounded"
            value="{{ old('price', $product->price) }}"
            required>
    </div>

    {{-- Stok --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Stok</label>
        <input type="number"
            name="stock"
            class="w-full border px-3 py-2 rounded"
            value="{{ old('stock', $product->stock) }}"
            required>
    </div>

    {{-- Deskripsi --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Deskripsi</label>
        <textarea name="description"
            class="w-full border px-3 py-2 rounded"
            rows="4">{{ old('description', $product->description) }}</textarea>
    </div>

    {{-- Gambar --}}
    <div class="mb-4">
        <label class="block font-semibold mb-1">Gambar Produk</label>

        @if ($product->image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $product->image) }}"
                alt="Gambar Produk"
                width="120"
                class="rounded shadow">
        </div>
        @endif

        <input type="file"
            name="image"
            class="w-full border px-3 py-2 rounded"
            accept="image/*">
        <p class="text-sm text-gray-500 mt-1">
            *Biarkan kosong jika tidak ingin mengganti gambar (maks. 2MB)
        </p>
    </div>

    <button type="submit"
        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Update
    </button>

</form>

@endsection