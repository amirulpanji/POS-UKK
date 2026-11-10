<x-app-layout>
    <!-- Background utama pekat & Font Monospace -->
    <div class="min-h-screen bg-gray-900 font-mono text-gray-300 p-6">
        
        <!-- Header Sederhana -->
        <h2 class="text-xl font-bold text-emerald-600 mb-6 border-b border-gray-700 pb-2 uppercase tracking-wider">
            [ Manajemen Produk ]
        </h2>

        <!-- Notifikasi Sukses Ala Terminal -->
        @if(session('success'))
            <div class="bg-emerald-900 border border-emerald-600 text-emerald-400 p-3 mb-6 rounded-none text-sm">
                > SYSTEM_MSG: {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- AREA KIRI: Form Tambah Produk -->
            <div class="bg-gray-800 border border-gray-700 p-5 rounded-none h-fit">
                <h3 class="font-bold text-gray-400 mb-4 border-b border-gray-700 pb-2 uppercase text-sm">
                    + Input Barang Baru
                </h3>
                
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <!-- Input Gambar -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">IMAGE_FILE //:</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-1 rounded-none text-xs file:bg-gray-800 file:text-emerald-500 file:border file:border-gray-600 file:px-2 file:py-1 file:mr-2 file:rounded-none hover:file:bg-gray-700 cursor-pointer">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">NAMA_PRODUK //:</label>
                        <input type="text" name="nama_produk" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">HARGA_SATUAN (Rp) //:</label>
                        <input type="number" name="harga" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">STOK_AWAL //:</label>
                        <input type="number" name="stok" required
                            class="w-full bg-gray-900 border border-gray-600 text-gray-200 p-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0 text-sm">
                    </div>
                    
                    <div class="pt-2">
                        <button type="submit" 
                            class="w-full bg-emerald-800 hover:bg-emerald-700 text-gray-100 border border-emerald-600 px-4 py-2 rounded-none uppercase text-sm font-bold transition-colors">
                            > Simpan Data
                        </button>
                    </div>
                </form>
            </div>

            <!-- AREA KANAN: Tabel Daftar Produk -->
            <div class="bg-gray-800 border border-gray-700 p-5 rounded-none md:col-span-2 overflow-x-auto">
                <h3 class="font-bold text-gray-400 mb-4 border-b border-gray-700 pb-2 uppercase text-sm">
                    Database Produk
                </h3>
                
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-900 border-b border-gray-700 text-gray-400 uppercase text-xs">
                            <th class="p-3 font-normal">ID</th>
                            <th class="p-3 font-normal">IMG</th>
                            <th class="p-3 font-normal">Produk</th>
                            <th class="p-3 font-normal">Harga</th>
                            <th class="p-3 font-normal text-center">Stok</th>
                            <th class="p-3 font-normal text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produk as $p)
                        <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition-colors">
                            <td class="p-3 text-gray-500">#{{ $p->id_produk }}</td>
                            <td class="p-3">
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="img" class="w-12 h-12 object-cover border border-gray-600 grayscale hover:grayscale-0 transition-all cursor-crosshair">
                                @else
                                    <div class="w-12 h-12 border border-dashed border-gray-600 flex items-center justify-center text-[10px] text-gray-500">[NULL]</div>
                                @endif
                            </td>
                            <td class="p-3 text-gray-200">{{ $p->nama_produk }}</td>
                            <td class="p-3 text-gray-400">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="p-3 text-center">
                                <span class="{{ $p->stok > 5 ? 'text-gray-300' : 'text-red-400 font-bold' }}">
                                    {{ $p->stok }}
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit: Warna netral abu-abu -->
                                    <a href="{{ route('produk.edit', $p->id_produk) }}" 
                                        class="bg-gray-700 hover:bg-gray-600 text-gray-200 border border-gray-500 px-2 py-1 rounded-none text-xs transition-colors">
                                        [ EDIT ]
                                    </a>
                                    
                                    <!-- Tombol Hapus: Merah gelap ala darknet -->
                                    <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini secara permanen?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="bg-red-900 hover:bg-red-800 text-red-200 border border-red-700 px-2 py-1 rounded-none text-xs transition-colors">
                                            [ DEL ]
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-600 text-xs uppercase">
                                [ Tabel Produk Kosong ]
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</x-app-layout>