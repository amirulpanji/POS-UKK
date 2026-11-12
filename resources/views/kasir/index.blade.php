<x-app-layout>
    <div class="h-full flex flex-col md:flex-row gap-8" x-data="kasirApp()">
        
        <!-- Sisi Kiri: Katalog Gallery View -->
        <div class="w-full md:w-2/3 flex flex-col h-full">
            <div class="mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 10h16M10 4v16"></path>
                </svg>
                <h2 class="text-2xl font-retro font-bold tracking-tight">Katalog Produk</h2>
            </div>
            
            <div class="overflow-y-auto flex-1 pb-4 pr-2 custom-scrollbar">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($produk as $p)
                    <div class="bg-paper border border-[#E8E4D9] rounded flex flex-col h-full hover:shadow-[3px_3px_0px_rgba(0,0,0,0.05)] transition-shadow">
                        
                        <div class="h-40 bg-[#EAE6D8] border-b border-[#E8E4D9] relative overflow-hidden p-1.5">
                            @if($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="img" class="w-full h-full object-cover rounded-sm">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[10px] text-gray-500 font-retro">img_not_found</div>
                            @endif
                            
                            <!-- Sticker Label Stok -->
                            <div class="absolute top-3 right-3 px-2.5 py-1 text-[10px] font-retro font-bold bg-white border border-gray-800 rounded-sm shadow-[2px_2px_0px_rgba(31,41,55,1)] {{ $p->stok > 5 ? 'text-gray-800' : 'text-red-600' }}">
                                STOK: {{ $p->stok }}
                            </div>
                        </div>
                        
                        <div class="p-4 flex flex-col flex-1 justify-between">
                            <div class="mb-4">
                                <div class="font-retro font-bold text-base text-gray-800 leading-tight mb-1 truncate">{{ $p->nama_produk }}</div>
                                
                                <!-- Tambahan Kategori di sini -->
                                <div class="flex items-center justify-between mt-1.5">
                                    <div class="text-sm text-gray-500">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                    <div class="px-1.5 py-0.5 text-[9px] font-retro bg-[#DCD8C8] text-gray-700 border border-[#D5D1C3] rounded-sm">
                                        {{ $p->kategori ?? 'Umum' }}
                                    </div>
                                </div>
                            </div>
                            
                            <button @click="tambahKeKeranjang({{ $p->id_produk }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }}, '{{ $p->gambar ? asset('storage/' . $p->gambar) : '' }}')" 
                                class="w-full text-center text-xs bg-[#EAE6D8] hover:bg-[#DCD8C8] text-gray-800 py-2 rounded-sm font-medium transition-colors border border-[#D5D1C3]">
                                + Add to List
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Struk Checkout -->
        <div class="w-full md:w-1/3 flex flex-col h-full">
            <div class="mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h2 class="text-2xl font-retro font-bold tracking-tight">Checkout</h2>
            </div>
            
            <div class="bg-paper border-2 border-[#E8E4D9] rounded-lg shadow-[4px_4px_0px_rgba(232,228,217,1)] flex flex-col h-full overflow-hidden">
                
                <div class="p-5 flex-1 overflow-y-auto">
                    <div class="text-center text-sm font-retro text-gray-400 mt-10" x-show="keranjang.length === 0">
                        [ empty cart ]
                    </div>
                    
                    <ul class="space-y-4">
                        <template x-for="(item, index) in keranjang" :key="index">
                            <li class="flex items-start gap-3 text-sm border-b border-dashed border-[#E8E4D9] pb-4 last:border-0 last:pb-0">
                                
                                <div class="flex-shrink-0 w-12 h-12 bg-[#EAE6D8] rounded-sm overflow-hidden flex items-center justify-center border border-[#E8E4D9]">
                                    <template x-if="item.gambar">
                                        <img :src="item.gambar" class="w-full h-full object-cover">
                                    </template>
                                </div>

                                <div class="flex-1 min-w-0 pt-0.5">
                                    <div class="font-bold text-gray-800 truncate" x-text="item.nama"></div>
                                    <div class="text-[11px] text-gray-500 mt-0.5" x-text="'Rp ' + item.harga.toLocaleString('id-ID')"></div>
                                </div>
                                
                                <div class="flex flex-col items-end gap-1.5">
                                    <div class="flex items-center bg-[#EAE6D8] rounded-sm border border-[#D5D1C3] overflow-hidden">
                                        <button type="button" @click="kurangiItem(index)" class="px-2 py-0.5 text-gray-600 hover:bg-[#DCD8C8]">-</button>
                                        <span class="px-2 text-xs font-mono w-7 text-center bg-paper py-0.5" x-text="item.qty"></span>
                                        <button type="button" @click="tambahQty(index)" class="px-2 py-0.5 text-gray-600 hover:bg-[#DCD8C8]">+</button>
                                    </div>
                                    <button type="button" @click="hapusItem(index)" class="text-[10px] text-red-500 hover:underline tracking-wide">Remove</button>
                                </div>
                            </li>
                        </template>
                    </ul>

                    <div x-show="keranjang.length > 0" class="mt-6 p-4 bg-[#F8F5EE] rounded-sm border border-[#E8E4D9] font-retro text-xs space-y-2.5">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between text-emerald-600">
                            <span>Discount</span>
                            <span x-text="'- Rp ' + diskon.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Tax (10%)</span>
                            <span x-text="'+ Rp ' + pajak.toLocaleString('id-ID')"></span>
                        </div>
                        <div class="flex justify-between font-bold text-gray-800 text-sm mt-3 pt-3 border-t border-dashed border-[#D5D1C3]">
                            <span>TOTAL</span>
                            <span x-text="'Rp ' + (total - diskon + pajak).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 bg-paper border-t border-[#E8E4D9]">
                    <form action="{{ route('kasir.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="keranjang" :value="JSON.stringify(keranjang)">
                        <input type="hidden" name="total" :value="total">
                        <input type="hidden" name="pajak" :value="pajak">
                        <input type="hidden" name="diskon" :value="diskon">
                        
                        <button type="submit" :disabled="keranjang.length === 0" class="w-full bg-gray-800 hover:bg-black text-white font-retro font-bold py-3.5 rounded-md shadow-[3px_3px_0px_rgba(0,0,0,0.15)] active:shadow-none active:translate-y-[3px] transition-all text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                            ▶ SIMPAN TRANSAKSI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Alpine.js -->
    <script>
        function kasirApp() {
            return {
                keranjang: [], total: 0, pajak: 0, diskon: 0,
                tambahKeKeranjang(id, nama, harga, stok, gambarUrl) {
                    let itemIndex = this.keranjang.findIndex(i => i.id_produk === id);
                    if (itemIndex > -1) {
                        if (this.keranjang[itemIndex].qty < stok) {
                            this.keranjang[itemIndex].qty++;
                            this.keranjang[itemIndex].subtotal = this.keranjang[itemIndex].qty * harga;
                        } else { alert('Stok habis!'); }
                    } else {
                        if (stok > 0) {
                            this.keranjang.push({ id_produk: id, nama: nama, harga: harga, stok: stok, gambar: gambarUrl, qty: 1, subtotal: harga });
                        } else { alert('Stok habis!'); }
                    }
                    this.hitungTotal();
                },
                tambahQty(index) {
                    if (this.keranjang[index].qty < this.keranjang[index].stok) {
                        this.keranjang[index].qty++;
                        this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
                        this.hitungTotal();
                    } else { alert('Stok habis!'); }
                },
                kurangiItem(index) {
                    if (this.keranjang[index].qty > 1) {
                        this.keranjang[index].qty--;
                        this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
                    } else { this.keranjang.splice(index, 1); }
                    this.hitungTotal();
                },
                hapusItem(index) { this.keranjang.splice(index, 1); this.hitungTotal(); },
                hitungTotal() {
                    this.total = this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);
                    if (this.total > 500000) { this.diskon = this.total * 0.15; } 
                    else if (this.total > 200000) { this.diskon = this.total * 0.10; } 
                    else if (this.total > 100000) { this.diskon = this.total * 0.05; } 
                    else { this.diskon = 0; }
                    this.pajak = (this.total - this.diskon) * 0.10;
                }
            }
        }
    </script>
</x-app-layout>