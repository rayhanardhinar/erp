@extends('layouts.app')

@section('content')
<!-- TOPBAR -->
<div class="flex justify-between items-center mb-8">
    <input type="text" placeholder="Search..."
        class="w-1/3 p-2 border rounded-lg shadow-sm">
    <div class="flex items-center gap-4">
        <button class="text-gray-600">🔔</button>
        <div class="flex items-center gap-2">
            <span class="font-medium">Admin</span>
            <img src="https://via.placeholder.com/35"
                class="rounded-full w-9 h-9">
        </div>
    </div>
</div>

<!-- KPI CARDS -->
<div class="grid grid-cols-4 gap-6 mb-8">
    <div class="p-6 bg-white shadow rounded-xl">
        <p class="text-gray-500">Total Produk</p>
        <h2 class="text-3xl font-bold">{{$totalProduk}}</h2>
    </div>
    <div class="p-6 bg-white shadow rounded-xl">
        <p class="text-gray-500">Stok Minimum</p>
        <h2 class="text-3xl font-bold">8</h2>
    </div>
    <div class="p-6 bg-white shadow rounded-xl">
        <p class="text-gray-500">Purchase Pending</p>
        <h2 class="text-3xl font-bold">4</h2>
    </div>
    <div class="p-6 bg-white shadow rounded-xl">
        <p class="text-gray-500">Sales Today</p>
        <h2 class="text-3xl font-bold">Rp 3.200.000</h2>
    </div>
</div>

<!-- CONTENT SECTIONS -->
<div class="grid grid-cols-3 gap-6">

    <!-- CHART AREA -->
    <div class="col-span-2 p-6 bg-white shadow rounded-xl h-64">
        <h3 class="text-lg font-bold mb-4">Statistik Penjualan</h3>
        <div class="w-full h-full bg-gray-100 rounded-lg flex items-center justify-center">
            <p class="text-gray-400">[chart]</p>
        </div>
    </div>

    <!-- LOW STOCK ALERT -->
    <div class="p-6 bg-white shadow rounded-xl">
        <h3 class="text-lg font-bold mb-4">Stok Menipis</h3>

        <ul class="space-y-3">
            <li class="flex justify-between p-3 bg-red-50 border-l-4 border-red-400">
                <span>Mouse Wireless</span>
                <span class="font-bold text-red-600">2</span>
            </li>
            <li class="flex justify-between p-3 bg-red-50 border-l-4 border-red-400">
                <span>Kabel HDMI</span>
                <span class="font-bold text-red-600">4</span>
            </li>
        </ul>
    </div>
</div>
@endsection