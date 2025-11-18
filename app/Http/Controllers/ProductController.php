<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required',
            'category'   => 'nullable',
            'sku'        => 'required|unique:products,sku',
            'description' => 'nullable',
            'price'      => 'required|numeric|min:0',
            'stock'      => 'required|integer|min:0',
            'image'      => 'nullable|image|max:2048',
        ]);

        // jika upload gambar → simpan
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            $validated['image'] = null;  // <-- penting agar tidak error
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'       => 'required',
            'sku'        => 'required|unique:products,sku,' . $product->id,
            'category'   => 'nullable',
            'description' => 'nullable',
            'price'      => 'required|numeric|min:0',
            'stock'      => 'required|integer|min:0',
            'image'      => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'sku', 'category', 'price', 'stock', 'description']);

        // jika upload gambar baru
        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }

            // simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
