<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Data Produk</h2>

        <div class="bg-white p-6 rounded shadow max-w-lg">
            <!-- Form mengarah ke route update, dan wajib pakai method PUT -->
            <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm mb-1 font-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="w-full border rounded p-2" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm mb-1 font-semibold">Harga Satuan (Rp)</label>
                    <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full border rounded p-2" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm mb-1 font-semibold">Stok Saat Ini</label>
                    <input type="number" name="stok" value="{{ $produk->stok }}" class="w-full border rounded p-2" required>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full font-bold">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('produk.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded w-full text-center font-bold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>