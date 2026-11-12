<x-app-layout>
    <div class="max-w-2xl mx-auto bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] p-6 md:p-8">
        
        <div class="mb-8 border-b border-dashed border-[#D5D1C3] pb-4 flex items-center gap-3">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            <h2 class="text-xl font-retro font-bold text-gray-800 tracking-tight">Edit Data Produk</h2>
        </div>

        <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="mb-6" x-data="{ imageUrl: '{{ $produk->gambar ? asset('storage/' . $produk->gambar) . '?v=' . time() : '' }}' }">
                <label class="block text-xs font-bold text-gray-600 mb-2 font-retro">Item Image</label>
                
                <div class="flex items-start gap-5">
                    <!-- Preview Kotak Estetik -->
                    <div class="w-28 h-28 bg-[#EAE6D8] border border-[#D5D1C3] rounded-sm overflow-hidden flex-shrink-0 flex items-center justify-center p-1">
                        <template x-if="imageUrl">
                            <img :src="imageUrl" alt="img" class="w-full h-full object-cover rounded-sm">
                        </template>
                        <template x-if="!imageUrl">
                            <span class="text-[10px] font-retro text-gray-400">no_img</span>
                        </template>
                    </div>
                    
                    <div class="flex-1 pt-2">
                        <input type="file" name="gambar" accept="image/*"
                            @change="if($event.target.files.length > 0) imageUrl = URL.createObjectURL($event.target.files[0])"
                            class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-sm file:border-0 file:text-xs file:font-retro file:bg-[#EAE6D8] file:text-gray-800 hover:file:bg-[#DCD8C8] border border-[#D5D1C3] bg-cream rounded-sm p-1">
                        <p class="text-[11px] text-gray-400 mt-2 font-retro">* Leave empty to keep current image</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Item Name</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
            </div>

            <!-- Dropdown Kategori Dinamis -->
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Category</label>
                <select name="kategori" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800 font-retro">
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->nama_kategori }}" {{ $produk->kategori == $kat->nama_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Price (Rp)</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Current Stock</label>
                <input type="number" name="stok" value="{{ $produk->stok }}" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
            </div>
            
            <div class="flex gap-4 pt-6 border-t border-dashed border-[#D5D1C3]">
                <button type="submit" class="flex-1 flex justify-center items-center bg-gray-800 hover:bg-black text-white font-retro font-bold py-3 rounded-sm shadow-[2px_2px_0px_rgba(0,0,0,0.15)] active:shadow-none active:translate-y-[2px] transition-all text-sm">
                    UPDATE ITEM
                </button>
                <a href="{{ route('produk.index') }}" class="flex-1 flex justify-center items-center bg-[#EAE6D8] hover:bg-[#DCD8C8] text-gray-800 font-retro font-bold py-3 rounded-sm border border-[#D5D1C3] transition-all text-sm">
                    CANCEL
                </a>
            </div>
        </form>
    </div>
</x-app-layout>