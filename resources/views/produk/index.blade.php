<x-app-layout>
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Produk</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola daftar barang dan harga untuk sistem kasir.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-md border border-green-200 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Form Tambah -->
            <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm h-fit">
                <h3 class="font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Tambah Barang Baru</h3>
                
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Produk</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 border border-slate-200 rounded-md p-1">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input type="number" name="stok" required class="w-full border border-slate-300 rounded-md p-2 text-sm focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div class="pt-2">
                        <button type="submit" class="w-full flex justify-center items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Produk -->
            <div class="bg-white border border-slate-200 rounded-lg shadow-sm md:col-span-2 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="p-4 font-semibold text-slate-600">Info Barang</th>
                                <th class="p-4 font-semibold text-slate-600">Harga</th>
                                <th class="p-4 font-semibold text-slate-600 text-center">Stok</th>
                                <th class="p-4 font-semibold text-slate-600 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($produk as $p)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center">
                                        @if($p->gambar)
                                            <img src="{{ asset('storage/' . $p->gambar) }}" alt="img" class="w-12 h-12 object-cover rounded border border-slate-200 mr-3">
                                        @else
                                            <div class="w-12 h-12 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 mr-3">No Img</div>
                                        @endif
                                        <div>
                                            <div class="font-medium text-slate-800">{{ $p->nama_produk }}</div>
                                            <div class="text-xs text-slate-500">ID: {{ $p->id_produk }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-slate-600 font-medium">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $p->stok > 5 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $p->stok }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Tombol Edit (Icon Pen) -->
                                        <a href="{{ route('produk.edit', $p->id_produk) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-md transition-colors" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        
                                        <!-- Tombol Hapus (Icon Trash) -->
                                        <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-slate-500 text-sm">
                                    Belum ada data produk. Silakan tambahkan di sebelah kiri.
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