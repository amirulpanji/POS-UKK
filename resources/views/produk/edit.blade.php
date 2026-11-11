<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-lg shadow-sm p-6">
        
        <div class="mb-6 border-b border-slate-100 pb-4">
            <h2 class="text-xl font-bold text-slate-800">Edit Data Produk</h2>
            <p class="text-slate-500 text-sm mt-1">Perbarui informasi barang dan harga di bawah ini.</p>
        </div>

        <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            
            <!-- Live Preview Gambar dengan Alpine.js -->
            <div class="mb-4" x-data="{ imageUrl: '{{ $produk->gambar ? asset('storage/' . $produk->gambar) . '?v=' . time() : '' }}' }">
                <label class="block text-sm font-medium text-slate-700 mb-2">Foto Saat Ini</label>
                
                <div class="flex items-start gap-4">
                    <template x-if="imageUrl">
                        <img :src="imageUrl" alt="img" class="w-24 h-24 object-cover rounded-md border border-slate-200 shadow-sm">
                    </template>
                    <template x-if="!imageUrl">
                        <div class="w-24 h-24 rounded-md bg-slate-50 border border-slate-200 flex items-center justify-center text-xs text-slate-400">Tanpa Foto</div>
                    </template>
                    
                    <div class="flex-1">
                        <input type="file" name="gambar" accept="image/*"
                            @change="if($event.target.files.length > 0) imageUrl = URL.createObjectURL($event.target.files[0])"
                            class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 border border-slate-200 rounded-md p-1">
                        <p class="text-xs text-slate-400 mt-2">* Kosongkan jika tidak ingin mengubah foto</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp)</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Saat Ini</label>
                <input type="number" name="stok" value="{{ $produk->stok }}" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
            </div>
            
            <div class="flex gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="flex-1 flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('produk.index') }}" class="flex-1 flex justify-center items-center bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-md text-sm font-medium transition-colors border border-slate-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>