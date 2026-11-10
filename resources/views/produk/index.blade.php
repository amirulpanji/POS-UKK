<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">Kelola Data Produk</h2>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Form Tambah Produk -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold mb-4">Tambah Produk Baru</h3>
                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" class="w-full border rounded p-2" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm mb-1">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" class="w-full border rounded p-2" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm mb-1">Stok Awal</label>
                        <input type="number" name="stok" class="w-full border rounded p-2" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
                        Simpan Produk
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Produk -->
            <div class="bg-white p-4 rounded shadow md:col-span-2">
                <h3 class="font-bold mb-4">Daftar Produk</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-100">
                            <th class="p-2">ID</th>
                            <th class="p-2">Nama Produk</th>
                            <th class="p-2">Harga</th>
                            <th class="p-2">Stok</th>
                            <th class="p-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produk as $p)
                        <tr class="border-b">
                            <td class="p-2">{{ $p->id_produk }}</td>
                            <td class="p-2">{{ $p->nama_produk }}</td>
                            <td class="p-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="p-2">{{ $p->stok }}</td>
                            <td class="p-2 text-center">
                                <a href="{{ route('produk.edit', $p->id_produk) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>
                                <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>