<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = \App\Models\Product::count();
        $totalPinjamAktif = \App\Models\Pinjam::count();
        $pinjamHariIni = \App\Models\Pinjam::whereDate('waktu_pinjam', now())->count();
        $produkRusak = \App\Models\Product::where('status_barang', 'Rusak')->count();
        $recentPinjam = \App\Models\Pinjam::with('product')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalProduk',
            'totalPinjamAktif',
            'pinjamHariIni',
            'produkRusak',
            'recentPinjam'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
