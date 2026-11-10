<x-app-layout>
    <!-- Pastikan script Alpine.js dari CDN sudah ada di layout utama -->
    <div class="p-6" x-data="kasirApp()">
        
        <h2 class="text-2xl font-bold mb-4">Kasir POS</h2>

        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-2 gap-6">
            <!-- Sisi Kiri: Daftar Produk -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold mb-2">Pilih Produk</h3>
                <ul>
                    @foreach($produk as $p)
                    <li class="flex justify-between items-center border-b py-2">
                        <span>{{ $p->nama_produk }} (Stok: {{ $p->stok }}) - Rp {{ $p->harga }}</span>
                        <button 
                            @click="tambahKeKeranjang({{ $p->id_produk }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }})"
                            class="bg-blue-500 text-white px-3 py-1 rounded">
                            Tambah
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Sisi Kanan: Keranjang & Pembayaran -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold mb-2">Keranjang Belanja</h3>
                
                <table class="w-full mb-4">
                    <thead><tr><th class="text-left">Item</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <template x-for="(item, index) in keranjang" :key="index">
                            <tr class="text-center">
                                <td class="text-left" x-text="item.nama"></td>
                                <td>
                                    <input type="number" x-model.number="item.qty" @change="updateQty(index)" min="1" :max="item.stok_max" class="w-16 border rounded text-center">
                                </td>
                                <td x-text="item.subtotal"></td>
                                <td><button @click="hapusItem(index)" class="text-red-500">Hapus</button></td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <hr class="my-4">
                
                <!-- Ringkasan Harga -->
                <div class="text-right">
                    <p>Total Harga: Rp <span x-text="total"></span></p>
                    <p class="text-green-600">Diskon: Rp <span x-text="diskon"></span></p>
                    <p class="text-red-600">Pajak (10%): Rp <span x-text="pajak"></span></p>
                    <h2 class="text-xl font-bold mt-2">Grand Total: Rp <span x-text="grandTotal"></span></h2>
                </div>

                <!-- Form Submit ke Laravel -->
                <form action="{{ route('kasir.store') }}" method="POST" class="mt-4 text-right">
                    @csrf
                    <!-- Data JSON dan Total dikirim lewat input hidden -->
                    <input type="hidden" name="keranjang" :value="JSON.stringify(keranjang)">
                    <input type="hidden" name="total" :value="total">
                    <input type="hidden" name="diskon" :value="diskon">
                    <input type="hidden" name="pajak" :value="pajak">
                    
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded text-lg font-bold w-full" :disabled="keranjang.length === 0">
                        Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Logika Alpine.js -->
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
                            alert('Stok tidak mencukupi!');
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
                        alert('Melebihi stok maksimal!');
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
                    // 1. Hitung Subtotal Utama
                    this.total = this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);

                    // 2. Logika Diskon Bertingkat (Contoh: > 200k diskon 10%, > 100k diskon 5%)
                    if (this.total >= 200000) {
                        this.diskon = this.total * 0.10;
                    } else if (this.total >= 100000) {
                        this.diskon = this.total * 0.05;
                    } else {
                        this.diskon = 0;
                    }

                    // 3. Pajak 10% dari (Total - Diskon)
                    let hargaSetelahDiskon = this.total - this.diskon;
                    this.pajak = hargaSetelahDiskon * 0.10;

                    // 4. Grand Total
                    this.grandTotal = hargaSetelahDiskon + this.pajak;
                }
            }
        }
    </script>
</x-app-layout>