<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'LIKE', "%{$search}%")
                    ->orWhere('status_barang', 'LIKE', "%{$search}%");
        }

        $products = $query->latest()->paginate(5);

        return view('olahraga.index', compact('products'));
    }

    public function create()
    {
        return view('olahraga.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer',
            'gambar_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('gambar_barang')) {
            $image = $request->file('gambar_barang');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/assetimg'), $imageName);
            $validatedData['gambar_barang'] = 'uploads/assetimg/' . $imageName;
        }

        Product::create($validatedData);

        return redirect()->route('olahraga.index')->with('success', 'Produk Baru Berhasil Ditambahkan!');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('olahraga.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer',
            'gambar_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('gambar_barang')) {
            if ($product->gambar_barang && file_exists(public_path($product->gambar_barang))) {
                unlink(public_path($product->gambar_barang));
            }

            $image = $request->file('gambar_barang');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/assetimg'), $imageName);
            $validatedData['gambar_barang'] = 'uploads/assetimg/' . $imageName;
        }

        $product->update($validatedData);

        return redirect()->route('olahraga.index')->with('success', 'Produk Berhasil Diperbarui!');
    }

    public function destroy(string $id)
    {
        
        $product = Product::findOrFail($id);

        if ($product->gambar_barang && file_exists(public_path($product->gambar_barang))) {
            unlink(public_path($product->gambar_barang));
        }

        $product->delete();

        return redirect()->route('olahraga.index')->with('success', 'Produk Berhasil Dihapus!');
    }

    public function show(string $id)
    {
        //
    }
}
