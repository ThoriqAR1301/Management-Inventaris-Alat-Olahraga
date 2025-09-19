<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pinjam;
use App\Models\Product;

class PinjamController extends Controller
{
    public function index()
    {
        $selesai = Pinjam::where('waktu_kembali', '<', now())
                        ->where('status', 'Disetujui')
                        ->get();
        
        foreach ($selesai as $pinjam) {
            $pinjam->update(['status' => 'Selesai']);
            $pinjam->product->increment('jumlah_barang', 1);
        }

        $pinjams = Pinjam::with('product')->latest()->paginate(10);

        return view('pinjam.index', compact('pinjams'));
    }

    public function create($id)
    {
        $product = Product::findOrFail($id);
        return view('pinjam.create', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'nama_peminjam' => 'required|string|max:255',
            'waktu_pinjam' => 'required|date',
            'waktu_kembali' => 'required|date|after_or_equal:waktu_pinjam',
        ]);

        Pinjam::create([
            'product_id' => $request->product_id,
            'nama_peminjam' => $request->nama_peminjam,
            'waktu_pinjam' => $request->waktu_pinjam,
            'waktu_kembali' => $request->waktu_kembali,
            'status' => 'Pending',
        ]);

        return redirect()->route('welcome')
                            ->with('success', 'Peminjaman Berhasil Dicatat, Menunggu Persetujuan Admin');
    }

    public function approve($id)
    {
        $pinjam = Pinjam::findOrFail($id);
        $pinjam->status = 'Disetujui';
        $pinjam->save();

        $product = $pinjam->product;
        if ($product && $product->jumlah_barang > 0) {
            $product->jumlah_barang -= 1;
            $product->save();
        }

        return redirect()->route('pinjam.index')->with('success', 'Peminjaman Disetujui!');
    }

    public function decline($id)
    {
        $pinjam = Pinjam::findOrFail($id);
        $pinjam->status = 'Ditolak';
        $pinjam->save();

        return redirect()->route('pinjam.index')->with('success', 'Peminjaman Ditolak!');
    }

    public function complete($id)
    {
        $pinjam = Pinjam::findOrFail($id);
        $pinjam->status = 'Selesai';
        $pinjam->save();

        $product = $pinjam->product;
        if ($product) {
            $product->jumlah_barang += 1;
            $product->save();
        }

        return redirect()->route('pinjam.index')->with('success', 'Peminjaman Selesai!');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
