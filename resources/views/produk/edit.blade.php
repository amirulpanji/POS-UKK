<x-app-layout>
    <!-- Background utama pekat & Font Monospace -->
    <div class="min-h-screen bg-gray-900 font-mono text-gray-300 p-6 flex justify-center items-start pt-10">
        
        <div class="w-full max-w-xl">
            <!-- Header Sederhana -->
            <h2 class="text-xl font-bold text-emerald-600 mb-6 border-b border-gray-700 pb-2 uppercase tracking-wider">
                [ Edit Database Produk ]
            </h2>

            <div class="bg-gray-800 border border-gray-700 p-6 rounded-none">
                <!-- WAJIB: tambahkan enctype untuk upload file -->
                <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <!-- Preview & Update Gambar (Dilengkapi Live Preview Alpine.js) -->
                    <div class="mb-4" x-data="{ imageUrl: '{{ $produk->gambar ? asset('storage/' . $produk->gambar) . '?v=' . time() : '' }}' }">
                        <label class="block text-xs font-bold text-gray-400 mb-2">CURRENT_IMAGE //:</label>
                        
                        <!-- Gambar akan muncul otomatis sesuai file yang dipilih -->
                        <template x-if="imageUrl">
                            <img :src="imageUrl" alt="img" class="w-32 h-32 object-cover border border-gray-600 grayscale hover:grayscale-0 transition-all cursor-crosshair mb-3">
                        </template>
                        
                        <!-- Box ini muncul kalau belum ada gambar sama sekali -->
                        <template x-if="!imageUrl">
                            <div class="w-32 h-32 border border-dashed border-gray-600 flex items-center justify-center text-xs text-gray-500 mb-3">[NO_IMAGE_FOUND]</div>
                        </template>
                        
                        <!-- @change akan langsung mengganti gambar di atas saat user milih file baru -->
                        <input type="file" name="gambar" accept="image/*"
                            @change="if($event.target.files.length > 0) imageUrl = URL.createObjectURL($event.target.files[0])"
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-1 rounded-none text-xs file:bg-gray-800 file:text-emerald-500 file:border file:border-gray-600 file:px-2 file:py-1 file:mr-2 file:rounded-none hover:file:bg-gray-700 cursor-pointer">
                        <p class="text-[10px] text-gray-500 mt-1">* Pilih file baru untuk langsung melihat preview perubahannya.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">NAMA_PRODUK //:</label>
                        <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">HARGA_SATUAN (Rp) //:</label>
                        <input type="number" name="harga" value="{{ $produk->harga }}" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">STOK_SAAT_INI //:</label>
                        <input type="number" name="stok" value="{{ $produk->stok }}" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="flex gap-4 pt-4 border-t border-gray-700">
                        <button type="submit" 
                            class="w-full bg-emerald-800 hover:bg-emerald-700 text-gray-100 border border-emerald-600 px-4 py-2 rounded-none uppercase text-sm font-bold transition-colors">
                            > OVERWRITE_DATA
                        </button>
                        <a href="{{ route('produk.index') }}" 
                            class="w-full bg-gray-700 hover:bg-gray-600 text-gray-200 border border-gray-500 px-4 py-2 rounded-none uppercase text-sm font-bold text-center flex items-center justify-center transition-colors">
                            [ CANCEL ]
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>