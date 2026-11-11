<x-app-layout>
    <div class="h-full flex flex-col md:flex-row gap-6" x-data="kasirApp()">
        
        <!-- Sisi Kiri: Katalog Produk (Gambar Diperbesar) -->
        <div class="w-full md:w-2/3 bg-white border border-slate-200 rounded-lg shadow-sm flex flex-col h-full overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-800">Katalog Produk</h3>
            </div>
            
            <div class="p-4 overflow-y-auto flex-1">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($produk as $p)
                    <div class="border border-slate-200 rounded-lg overflow-hidden hover:shadow-md transition-all bg-white flex flex-col h-full">
                        
                        <!-- Area Gambar Besar di Atas -->
                        <div class="h-32 bg-slate-100 flex-shrink-0 border-b border-slate-100 relative">
                            @if($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-slate-400">No Img</div>
                            @endif
                            
                            <!-- Badge Stok menimpa ujung gambar -->
                            <div class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold bg-white/90 shadow-sm {{ $p->stok > 5 ? 'text-green-600' : 'text-red-500' }}">
                                Stok: {{ $p->stok }}
                            </div>
                        </div>
                        
                        <!-- Area Info Produk -->
                        <div class="p-3 flex flex-col flex-1 justify-between">
                            <div>
                                <div class="font-semibold text-slate-800 text-sm leading-tight mb-1">{{ $p->nama_produk }}</div>
                                <div class="text-xs text-slate-500 font-medium mb-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                            </div>
                            
                            <!-- Lempar URL gambar ke fungsi Alpine.js -->
                            <button @click="tambahKeKeranjang({{ $p->id_produk }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }}, '{{ $p->gambar ? asset('storage/' . $p->gambar) : '' }}')" 
                                class="w-full flex justify-center items-center text-xs bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white px-3 py-2 rounded font-medium transition-colors border border-blue-100 hover:border-blue-600">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Struk Keranjang (Ditambah Gambar & Tombol Qty) -->
        <div class="w-full md:w-1/3 bg-white border border-slate-200 rounded-lg shadow-sm flex flex-col h-full">
            <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Struk Pembelian</h3>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            
            <div class="p-4 flex-1 overflow-y-auto bg-slate-50">
                <div class="text-center text-sm text-slate-400 mt-10" x-show="keranjang.length === 0">
                    Keranjang masih kosong.
                </div>
                
                <!-- List Keranjang -->
                <ul class="space-y-3">
                    <template x-for="(item, index) in keranjang" :key="index">
                        <li class="flex items-center gap-3 bg-white p-3 rounded-lg border border-slate-200 shadow-sm text-sm">
                            
                            <!-- Thumbnail Produk di Struk -->
                            <div class="flex-shrink-0 w-12 h-12 bg-slate-50 rounded border border-slate-200 overflow-hidden flex items-center justify-center">
                                <template x-if="item.gambar">
                                    <img :src="item.gambar" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.gambar">
                                    <span class="text-[9px] text-slate-400">No Img</span>
                                </template>
                            </div>

                            <!-- Info Nama & Harga -->
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-slate-800 truncate" x-text="item.nama"></div>
                                <div class="text-xs text-slate-500" x-text="'Rp ' + item.harga.toLocaleString('id-ID')"></div>
                            </div>
                            
                            <!-- Kontrol Qty dan Tombol Hapus -->
                            <div class="flex items-center gap-2">
                                <div class="flex items-center border border-slate-200 rounded bg-slate-50 overflow-hidden">
                                    <!-- Tombol Kurang -->
                                    <button type="button" @click="kurangiItem(index)" class="px-2 py-1 text-slate-600 hover:bg-slate-200 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    
                                    <!-- Teks Qty -->
                                    <span class="px-1 text-xs font-medium w-5 text-center" x-text="item.qty"></span>
                                    
                                    <!-- Tombol Tambah -->
                                    <button type="button" @click="tambahQty(index)" class="px-2 py-1 text-slate-600 hover:bg-slate-200 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                                
                                <!-- Tombol Hapus Utuh -->
                                <button type="button" @click="hapusItem(index)" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded transition-colors" title="Hapus Barang">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </li>
                    </template>
                </ul>

                <!-- Ringkasan Harga -->
                <div x-show="keranjang.length > 0" class="mt-6 border-t border-slate-200 pt-4 space-y-2">
                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Subtotal:</span>
                        <span x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-sm text-green-600 font-medium">
                        <span>Diskon:</span>
                        <span x-text="'- Rp ' + diskon.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Pajak (10%):</span>
                        <span x-text="'+ Rp ' + pajak.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between font-bold text-slate-800 mt-2 pt-2 border-t border-slate-200 text-lg">
                        <span>Grand Total:</span>
                        <span x-text="'Rp ' + (total - diskon + pajak).toLocaleString('id-ID')"></span>
                    </div>
                </div>
            </div>
            
            <div class="p-4 border-t border-slate-200 bg-white">
                <form action="{{ route('kasir.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="keranjang" :value="JSON.stringify(keranjang)">
                    <input type="hidden" name="total" :value="total">
                    <input type="hidden" name="pajak" :value="pajak">
                    <input type="hidden" name="diskon" :value="diskon">
                    
                    <button type="submit" :disabled="keranjang.length === 0" class="w-full flex justify-center items-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-md shadow-sm transition-colors text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Skrip Alpine.js (Updated) -->
    <script>
        function kasirApp() {
            return {
                keranjang: [],
                total: 0,
                pajak: 0,
                diskon: 0,

                // Tambahan parameter gambarUrl di bagian akhir
                tambahKeKeranjang(id, nama, harga, stok, gambarUrl) {
                    let itemIndex = this.keranjang.findIndex(i => i.id_produk === id);
                    
                    if (itemIndex > -1) {
                        if (this.keranjang[itemIndex].qty < stok) {
                            this.keranjang[itemIndex].qty++;
                            this.keranjang[itemIndex].subtotal = this.keranjang[itemIndex].qty * harga;
                        } else {
                            alert('Stok barang di toko tidak mencukupi!');
                        }
                    } else {
                        if (stok > 0) {
                            this.keranjang.push({
                                id_produk: id,
                                nama: nama,
                                harga: harga,
                                stok: stok, // Menyimpan stok ke keranjang untuk limitasi tombol [+]
                                gambar: gambarUrl, // Menyimpan URL gambar ke keranjang
                                qty: 1,
                                subtotal: harga
                            });
                        } else {
                            alert('Stok barang habis!');
                        }
                    }
                    this.hitungTotal();
                },

                // Fungsi baru: Tambah Qty langsung dari keranjang
                tambahQty(index) {
                    if (this.keranjang[index].qty < this.keranjang[index].stok) {
                        this.keranjang[index].qty++;
                        this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
                        this.hitungTotal();
                    } else {
                        alert('Stok barang di toko tidak mencukupi!');
                    }
                },

                // Fungsi baru: Mengurangi Qty langsung dari keranjang
                kurangiItem(index) {
                    if (this.keranjang[index].qty > 1) {
                        this.keranjang[index].qty--;
                        this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
                    } else {
                        // Jika Qty tinggal 1 dan ditekan minus, hapus barang dari keranjang
                        this.keranjang.splice(index, 1);
                    }
                    this.hitungTotal();
                },

                hapusItem(index) {
                    this.keranjang.splice(index, 1);
                    this.hitungTotal();
                },

                hitungTotal() {
                    this.total = this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);
                    
                    if (this.total > 500000) {
                        this.diskon = this.total * 0.15;
                    } else if (this.total > 200000) {
                        this.diskon = this.total * 0.10;
                    } else if (this.total > 100000) {
                        this.diskon = this.total * 0.05;
                    } else {
                        this.diskon = 0;
                    }

                    let totalSetelahDiskon = this.total - this.diskon;
                    this.pajak = totalSetelahDiskon * 0.10;
                }
            }
        }
    </script>
</x-app-layout>