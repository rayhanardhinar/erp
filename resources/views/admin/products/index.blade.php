@extends('layouts.app')

@section('content')

<header class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Inventory</h1>
</header>

<div class="flex items-center justify-between mb-4">
    <input type="text" placeholder="Cari barang..."
        class="border px-3 py-2 rounded-lg w-1/3">

    <div class="flex items-center gap-2">

        <select class="border px-3 py-2 rounded-lg">
            <option value="">Semua Kategori</option>
            <option value="ATK">ATK</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Kebersihan">Kebersihan</option>
        </select>

        <a href="{{ route('products.create') }}"
            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Data
        </a>

    </div>
</div>

<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b text-left">
                <th class="p-3 w-12 text-left">No</th>
                <th class="p-3 w-20 text-left">Gambar</th>
                <th class="p-3 w-48 text-left">Nama Barang</th>
                <th class="p-3 w-32 text-left">SKU</th>
                <th class="p-3 w-32 text-left">Kategori</th>
                <th class="p-3 w-20 text-left">Stok</th>
                <th class="p-3 w-32 text-left">Harga</th>
                <th class="p-3 w-28 text-left">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $index => $product)
            <tr class="border-b hover:bg-gray-50">

                <!-- Nomor -->
                <td class="p-3 align-middle whitespace-nowrap">
                    {{ $products->firstItem() + $index }}
                </td>

                <!-- Gambar -->
                <td class="p-3 align-middle">
                    @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                        class="w-12 h-12 object-cover rounded border">
                    @else
                    <span class="text-gray-400 text-sm">Tidak ada</span>
                    @endif
                </td>

                <!-- Nama -->
                <td class="p-3 align-middle whitespace-nowrap">{{ $product->name }}</td>

                <!-- SKU -->
                <td class="p-3 align-middle whitespace-nowrap">
                    <span class="font-mono bg-gray-100 px-2 py-1 rounded text-sm">
                        {{ $product->sku }}
                    </span>
                </td>

                <!-- Kategori -->
                <td class="p-3 align-middle whitespace-nowrap">{{ $product->category ?? '-' }}</td>

                <!-- Stok -->
                <td class="p-3 align-middle whitespace-nowrap">{{ $product->stock }}</td>

                <!-- Harga -->
                <td class="p-3 align-middle whitespace-nowrap">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </td>

                <!-- Aksi -->
                <td class="p-3 align-middle whitespace-nowrap">
                    <div class="flex gap-2 items-center">
                        <a href="{{ route('products.edit', $product->id) }}"
                            class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="8" class="p-4 text-center text-gray-500">
                    Tidak ada data produk
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


<div class="mt-4">
    {{ $products->links() }}
</div>

@endsection