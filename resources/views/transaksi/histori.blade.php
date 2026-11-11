<x-app-layout>
    <div class="max-w-7xl mx-auto bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Riwayat Transaksi</h2>
                <p class="text-slate-500 text-sm mt-1">Daftar semua transaksi penjualan kasir.</p>
            </div>
            <div class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold border border-blue-100">
                Total Record: {{ $transaksi->count() }}
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 font-semibold text-xs uppercase tracking-wider">
                        <th class="p-4">ID Transaksi</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Grand Total</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody x-data="{ expanded: null }" class="divide-y divide-slate-200">
                    @forelse($transaksi as $trx)
                        <!-- Baris Induk -->
                        <tr class="hover:bg-slate-50 transition-colors cursor-pointer"
                            @click="expanded = expanded === {{ $trx->id_transaksi }} ? null : {{ $trx->id_transaksi }}">
                            <td class="p-4 font-medium text-slate-800">#{{ $trx->id_transaksi }}</td>
                            <td class="p-4 text-slate-600">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 font-semibold text-slate-800">Rp {{ number_format($trx->grand_total ?? $trx->total, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Berhasil</span>
                            </td>
                            <td class="p-4 text-right text-blue-600 text-xs font-medium">
                                <span x-show="expanded !== {{ $trx->id_transaksi }}" class="flex items-center justify-end">
                                    Lihat Detail
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </span>
                                <span x-show="expanded === {{ $trx->id_transaksi }}" class="flex items-center justify-end text-slate-500">
                                    Tutup Detail
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                </span>
                            </td>
                        </tr>

                        <!-- Baris Detail Expandable -->
                        <tr x-show="expanded === {{ $trx->id_transaksi }}" x-transition class="bg-slate-50 border-b border-slate-200">
                            <td colspan="5" class="p-0">
                                <div class="p-6">
                                    <h4 class="text-sm font-semibold text-slate-800 mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                        Rincian Pembelian
                                    </h4>
                                    
                                    <div class="bg-white border border-slate-200 rounded-md overflow-hidden">
                                        <table class="w-full text-sm text-slate-600">
                                            <thead class="bg-slate-50 border-b border-slate-200">
                                                <tr>
                                                    <th class="py-3 px-4 text-left font-medium">Barang</th>
                                                    <th class="py-3 px-4 text-center font-medium">Qty</th>
                                                    <th class="py-3 px-4 text-right font-medium">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                @foreach($trx->detail_transaksi as $detail)
                                                <tr class="hover:bg-slate-50 transition-colors">
                                                    <td class="py-3 px-4">
                                                        <div class="flex items-center gap-3">
                                                            <!-- Menampilkan Gambar Produk -->
                                                            @if($detail->produk && $detail->produk->gambar)
                                                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}" alt="img" class="w-10 h-10 object-cover rounded border border-slate-200 flex-shrink-0">
                                                            @else
                                                                <div class="w-10 h-10 rounded bg-slate-100 border border-slate-200 flex flex-shrink-0 items-center justify-center text-[9px] text-slate-400">No Img</div>
                                                            @endif
                                                            
                                                            <div class="font-medium text-slate-800">
                                                                {{ $detail->produk->nama_produk ?? 'Barang Dihapus' }}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <!-- Memanggil Qty dengan fungsi fallback agar pasti muncul -->
                                                    <td class="py-3 px-4 text-center font-semibold text-slate-700">
                                                        {{ $detail->jumlah_beli ?? $detail->qty ?? 0 }}
                                                    </td>
                                                    <td class="py-3 px-4 text-right font-medium text-slate-800">
                                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="mt-4 text-right text-sm space-y-1 bg-white border border-slate-200 p-3 rounded-md w-fit ml-auto">
                                        <p class="text-slate-500">Pajak (10%): <span class="font-medium text-slate-800">Rp {{ number_format($trx->pajak ?? 0, 0, ',', '.') }}</span></p>
                                        <p class="text-slate-500">Diskon: <span class="font-medium text-slate-800">Rp {{ number_format($trx->diskon ?? 0, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-500">
                                Belum ada riwayat transaksi yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>