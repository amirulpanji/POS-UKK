<x-app-layout>
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-6 flex items-center gap-3">
            <svg class="w-6 h-6 text-gray-800 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
            </svg>
            <h2 class="text-2xl font-retro font-bold tracking-tight">Data Produk</h2>
        </div>

        @if(session('success'))
            <div class="bg-[#EAE6D8] text-gray-800 p-4 rounded-sm border border-[#D5D1C3] mb-6 flex items-center font-retro text-sm shadow-[2px_2px_0px_rgba(0,0,0,0.05)]">
                <svg class="w-5 h-5 mr-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                >_ {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Form Tambah (Kiri) -->
            <div class="bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] p-5 h-fit">
                <h3 class="font-retro font-bold text-gray-800 mb-4 border-b border-dashed border-[#D5D1C3] pb-2 text-sm">
                    + Add New Item
                </h3>
                
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Image Upload</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-sm file:border-0 file:text-xs file:font-retro file:bg-[#EAE6D8] file:text-gray-800 hover:file:bg-[#DCD8C8] border border-[#D5D1C3] bg-cream rounded-sm p-1">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Item Name</label>
                        <input type="text" name="nama_produk" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
                    </div>

                    <!-- Dropdown Kategori Dinamis -->
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Category</label>
                        <select name="kategori" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800 font-retro">
                            <option value="" disabled selected>-- Select Category --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Price (Rp)</label>
                        <input type="number" name="harga" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Initial Stock</label>
                        <input type="number" name="stok" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
                    </div>
                    
                    <div class="pt-3">
                        <button type="submit" class="w-full flex justify-center items-center bg-gray-800 hover:bg-black text-white font-retro font-bold py-2.5 rounded-sm shadow-[2px_2px_0px_rgba(0,0,0,0.15)] active:shadow-none active:translate-y-[2px] transition-all text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            SAVE DATA
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Produk (Kanan) -->
            <div class="bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] md:col-span-2 overflow-hidden flex flex-col">
                <div class="overflow-x-auto flex-1 custom-scrollbar">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-[#EAE6D8] border-b border-[#D5D1C3]">
                            <tr class="font-retro text-xs text-gray-600 uppercase tracking-wide">
                                <th class="p-4 font-bold">Item Info</th>
                                <th class="p-4 font-bold">Price</th>
                                <th class="p-4 font-bold text-center">Stock</th>
                                <th class="p-4 font-bold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E8E4D9]">
                            @forelse($produk as $p)
                            <tr class="hover:bg-cream transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center">
                                        <!-- Thumbnail -->
                                        <div class="w-12 h-12 bg-[#EAE6D8] rounded-sm border border-[#E8E4D9] flex items-center justify-center mr-3 overflow-hidden flex-shrink-0">
                                            @if($p->gambar)
                                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="img" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[9px] font-retro text-gray-400">no_img</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800">{{ $p->nama_produk }}</div>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <div class="text-xs text-gray-500 font-retro">ID_{{ $p->id_produk }}</div>
                                                <!-- Badge Kategori Terpasang -->
                                                <div class="px-1.5 py-0.5 text-[9px] font-retro bg-[#DCD8C8] text-gray-700 border border-[#D5D1C3] rounded-sm">{{ $p->kategori ?? 'Umum' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-gray-700 font-medium">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="p-4 text-center">
                                    <!-- Badge Stok ala Sticker -->
                                    <span class="px-2.5 py-1 text-[10px] font-retro font-bold bg-white border border-gray-800 rounded-sm shadow-[1.5px_1.5px_0px_rgba(31,41,55,1)] {{ $p->stok > 5 ? 'text-gray-800' : 'text-red-600' }}">
                                        {{ $p->stok }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Edit SVG -->
                                        <a href="{{ route('produk.edit', $p->id_produk) }}" class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <!-- Hapus SVG -->
                                        <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-400 font-retro text-sm">
                                    [ database empty ]
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>