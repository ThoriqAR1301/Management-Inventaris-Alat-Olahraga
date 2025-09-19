<x-app-layout>
    <div class="py-8 px-4 max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        {{-- Bagian Olahraga --}}
        <div class="mb-10">
            <h2 class="text-xl font-semibold mb-4">Daftar Alat Olahraga</h2>
            <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded shadow">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Nama Barang</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="px-4 py-2">{{ $product->nama_barang }}</td>
                            <td class="px-4 py-2">{{ $product->status_barang }}</td>
                            <td class="px-4 py-2">{{ $product->jumlah_barang }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bagian Peminjaman --}}
        <div>
            <h2 class="text-xl font-semibold mb-4">Daftar Peminjaman</h2>
            <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded shadow">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Nama Peminjam</th>
                            <th class="px-4 py-2">Barang</th>
                            <th class="px-4 py-2">Waktu Pinjam</th>
                            <th class="px-4 py-2">Waktu Kembali</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pinjams as $pinjam)
                        <tr>
                            <td class="px-4 py-2">{{ $pinjam->nama_peminjam }}</td>
                            <td class="px-4 py-2">{{ $pinjam->product->nama_barang ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $pinjam->waktu_pinjam }}</td>
                            <td class="px-4 py-2">{{ $pinjam->waktu_kembali }}</td>
                            <td class="px-4 py-2">{{ $pinjam->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>