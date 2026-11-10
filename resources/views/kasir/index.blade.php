<x-app-layout>
    <!-- Background utama pekat & Font Monospace, Data Alpine tetap jalan -->
    <div class="min-h-screen bg-gray-900 font-mono text-gray-300 p-6" x-data="kasirApp()">
        
        <!-- Header Sederhana -->
        <div class="flex justify-between items-end border-b border-gray-700 pb-2 mb-6">
            <h2 class="text-xl font-bold text-emerald-600 uppercase tracking-wider">
                [ Terminal Kasir POS ]
            </h2>
            <div class="text-xs text-gray-500">SYSTEM_TIME: {{ \Carbon\Carbon::now()->format('H:i:s') }}</div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-900 border border-emerald-600 text-emerald-400 p-3 mb-6 rounded-none text-sm">
                > SYSTEM_MSG: {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Sisi Kiri: Daftar Produk -->
            <div class="bg-gray-800 border border-gray-700 p-5 rounded-none h-fit">
                <h3 class="font-bold text-gray-400 mb-4 border-b border-gray-700 pb-2 uppercase text-sm">
                    Katalog Produk
                </h3>
                
                <ul class="space-y-2">
                    @foreach($produk as $p)
                    <li class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-gray-900 border border-gray-700 p-3 hover:border-gray-500 transition-colors gap-3">
                        
                        <!-- Wrapper Gambar & Teks -->
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <!-- Area Thumbnail Gambar -->
                            <div class="flex-shrink-0">
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="img" class="w-10 h-10 object-cover border border-gray-600 grayscale hover:grayscale-0 transition-all cursor-crosshair">
                                @else
                                    <div class="w-10 h-10 border border-dashed border-gray-600 flex items-center justify-center text-[8px] text-gray-500">[NULL]</div>
                                @endif
                            </div>

                            <!-- Area Teks Detail -->
                            <div class="mb-1 sm:mb-0">
                                <div class="font-bold text-gray-200 text-sm">> {{ $p->nama_produk }}</div>
                                <div class="text-xs text-gray-500">
                                    STOK: <span class="{{ $p->stok > 5 ? 'text-gray-400' : 'text-red-400' }}">{{ $p->stok }}</span> | Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Add -->
                        <button 
                            @click="tambahKeKeranjang({{ $p->id_produk }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }})"
                            class="w-full sm:w-auto bg-gray-800 hover:bg-gray-700 text-emerald-500 border border-emerald-700 hover:border-emerald-500 px-3 py-2 text-xs font-bold uppercase transition-colors flex-shrink-0 mt-2 sm:mt-0">
                            [ + ADD ]
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Sisi Kanan: Keranjang & Pembayaran -->
            <div class="bg-gray-800 border border-gray-700 p-5 rounded-none flex flex-col h-full">
                <h3 class="font-bold text-gray-400 mb-4 border-b border-gray-700 pb-2 uppercase text-sm">
                    Keranjang Transaksi
                </h3>
                
                <div class="flex-grow overflow-x-auto">
                    <table class="w-full mb-4 text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b border-gray-700 text-xs">
                                <th class="py-2 font-normal">ITEM</th>
                                <th class="py-2 font-normal text-center">QTY</th>
                                <th class="py-2 font-normal text-right">SUBTOTAL</th>
                                <th class="py-2 font-normal text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Keranjang Kosong -->
                            <tr x-show="keranjang.length === 0">
                                <td colspan="4" class="py-6 text-center text-gray-600 text-xs uppercase border-b border-dashed border-gray-700">
                                    [ Menunggu Input... ]
                                </td>
                            </tr>
                            
                            <!-- Isi Keranjang -->
                            <template x-for="(item, index) in keranjang" :key="index">
                                <tr class="border-b border-gray-700 text-gray-300">
                                    <td class="py-3" x-text="item.nama"></td>
                                    <td class="py-3 text-center">
                                        <input type="number" x-model.number="item.qty" @change="updateQty(index)" min="1" :max="item.stok_max" 
                                            class="w-16 bg-gray-900 border border-gray-600 text-emerald-400 text-center p-1 rounded-none focus:outline-none focus:border-emerald-500 text-xs">
                                    </td>
                                    <td class="py-3 text-right" x-text="'Rp ' + item.subtotal.toLocaleString('id-ID')"></td>
                                    <td class="py-3 text-right">
                                        <button @click="hapusItem(index)" class="text-red-500 hover:text-red-400 text-xs uppercase font-bold">
                                            [ DEL ]
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-700 text-sm">
                    <!-- Ringkasan Harga -->
                    <div class="space-y-1 text-right mb-6">
                        <div class="text-gray-400 flex justify-between">
                            <span>TOTAL_AWAL:</span> 
                            <span x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="text-emerald-500 flex justify-between">
                            <span>DISCOUNT:</span> 
                            <span x-text="'- Rp ' + diskon.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="text-red-400 flex justify-between">
                            <span>TAX (10%):</span> 
                            <span x-text="'+ Rp ' + pajak.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="border-t border-dashed border-gray-600 mt-2 pt-2 flex justify-between text-lg font-bold text-gray-100">
                            <span>GRAND_TOTAL:</span> 
                            <span x-text="'Rp ' + grandTotal.toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <!-- Form Submit -->
                    <form action="{{ route('kasir.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="keranjang" :value="JSON.stringify(keranjang)">
                        <input type="hidden" name="total" :value="total">
                        <input type="hidden" name="diskon" :value="diskon">
                        <input type="hidden" name="pajak" :value="pajak">
                        
                        <button type="submit" 
                            class="w-full bg-emerald-800 text-gray-100 border border-emerald-600 py-3 uppercase font-bold tracking-widest disabled:opacity-50 disabled:cursor-not-allowed hover:bg-emerald-700 transition-colors" 
                            :disabled="keranjang.length === 0">
                            > KONFIRMASI PEMBAYARAN
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Script Alpine.js bawaan kamu, tetap sama 100% logic-nya -->
    <script>
        function kasirApp() {
            return {
                keranjang: [],
                total: 0,
                diskon: 0,
                pajak: 0,
                grandTotal: 0,

                tambahKeKeranjang(id, nama, harga, stok) {
                    let index = this.keranjang.findIndex(i => i.id_produk === id);
                    if (index !== -1) {
                        if(this.keranjang[index].qty < stok) {
                            this.keranjang[index].qty++;
                            this.keranjang[index].subtotal = this.keranjang[index].qty * harga;
                        } else {
                            alert('SYSTEM_ERR: STOK TIDAK MENCUKUPI');
                        }
                    } else {
                        this.keranjang.push({
                            id_produk: id, nama: nama, harga: harga, qty: 1, subtotal: harga, stok_max: stok
                        });
                    }
                    this.hitungSemua();
                },

                updateQty(index) {
                    let item = this.keranjang[index];
                    if (item.qty > item.stok_max) {
                        alert('SYSTEM_ERR: MELEBIHI STOK MAKSIMAL');
                        item.qty = item.stok_max;
                    }
                    item.subtotal = item.qty * item.harga;
                    this.hitungSemua();
                },

                hapusItem(index) {
                    this.keranjang.splice(index, 1);
                    this.hitungSemua();
                },

                hitungSemua() {
                    this.total = this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);

                    if (this.total >= 200000) {
                        this.diskon = this.total * 0.10;
                    } else if (this.total >= 100000) {
                        this.diskon = this.total * 0.05;
                    } else {
                        this.diskon = 0;
                    }

                    let hargaSetelahDiskon = this.total - this.diskon;
                    this.pajak = hargaSetelahDiskon * 0.10;
                    this.grandTotal = hargaSetelahDiskon + this.pajak;
                }
            }
        }
    </script>
</x-app-layout>