<x-app-layout>
    <div class="max-w-7xl mx-auto bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] overflow-hidden">
        
        <!-- Header -->
        <div class="p-6 border-b border-[#D5D1C3] flex justify-between items-center bg-[#EAE6D8]">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-gray-800 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-xl font-retro font-bold text-gray-800 tracking-tight">Histori Transaksi</h2>
            </div>
            <!-- Badge Total Estetik -->
            <div class="bg-white text-gray-800 px-3 py-1 rounded-sm text-xs font-retro border border-[#D5D1C3] shadow-[1.5px_1.5px_0px_rgba(0,0,0,0.05)]">
                Records: {{ $transaksi->count() }}
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-paper border-b border-[#E8E4D9] text-gray-500 font-retro text-xs uppercase tracking-wider">
                        <th class="p-4 font-bold">TRX_ID</th>
                        <th class="p-4 font-bold">Timestamp</th>
                        <th class="p-4 font-bold">Total Amount</th>
                        <th class="p-4 font-bold text-center">Status</th>
                        <th class="p-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody x-data="{ expanded: null }" class="divide-y divide-[#E8E4D9]">
                    @forelse($transaksi as $trx)
                        <!-- Baris Induk -->
                        <tr class="hover:bg-cream transition-colors cursor-pointer group"
                            @click="expanded = expanded === {{ $trx->id_transaksi }} ? null : {{ $trx->id_transaksi }}">
                            <td class="p-4 font-bold text-gray-800 font-retro">#{{ $trx->id_transaksi }}</td>
                            <td class="p-4 text-gray-500 text-xs">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 font-semibold text-gray-800">Rp {{ number_format($trx->grand_total ?? $trx->total, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <span class="bg-[#EAE6D8] border border-[#D5D1C3] text-emerald-700 px-2.5 py-1 rounded-sm text-[10px] font-retro font-bold">SUCCESS</span>
                            </td>
                            <td class="p-4 text-right text-gray-400 text-xs font-retro group-hover:text-gray-800 transition-colors">
                                <span x-show="expanded !== {{ $trx->id_transaksi }}" class="flex items-center justify-end">
                                    Expand <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </span>
                                <span x-show="expanded === {{ $trx->id_transaksi }}" class="flex items-center justify-end text-gray-800">
                                    Close <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                </span>
                            </td>
                        </tr>

                        <!-- Baris Detail (Hanya muncul jika Expand diklik) -->
                        <tr x-show="expanded === {{ $trx->id_transaksi }}" x-transition class="bg-cream border-b border-[#E8E4D9]">
                            <td colspan="5" class="p-0">
                                <div class="p-6 md:px-8">
                                    <h4 class="text-xs font-retro font-bold text-gray-500 mb-3 uppercase tracking-wider flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                        Receipt Details
                                    </h4>
                                    
                                    <div class="bg-paper border-2 border-[#E8E4D9] rounded-sm overflow-hidden">
                                        <table class="w-full text-sm text-gray-700">
                                            <thead class="bg-[#EAE6D8] border-b border-[#D5D1C3]">
                                                <tr class="font-retro text-[11px] text-gray-600">
                                                    <th class="py-2.5 px-4 text-left font-bold">Item</th>
                                                    <th class="py-2.5 px-4 text-center font-bold">Qty</th>
                                                    <th class="py-2.5 px-4 text-right font-bold">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-dashed divide-[#D5D1C3]">
                                                @foreach($trx->detail_transaksi as $detail)
                                                <tr class="hover:bg-cream transition-colors">
                                                    <td class="py-3 px-4">
                                                        <div class="flex items-center gap-3">
                                                            <!-- Thumbnail Kotak -->
                                                            <div class="w-10 h-10 bg-[#EAE6D8] rounded-sm border border-[#D5D1C3] flex flex-shrink-0 items-center justify-center overflow-hidden p-0.5">
                                                                @if($detail->produk && $detail->produk->gambar)
                                                                    <img src="{{ asset('storage/' . $detail->produk->gambar) }}" alt="img" class="w-full h-full object-cover rounded-sm">
                                                                @else
                                                                    <span class="text-[8px] font-retro text-gray-400">no_img</span>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="font-bold text-gray-800 text-sm">
                                                                {{ $detail->produk->nama_produk ?? 'Deleted_Item' }}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="py-3 px-4 text-center">
                                                        <span class="bg-[#EAE6D8] px-2 py-0.5 rounded-sm font-mono text-xs border border-[#D5D1C3]">{{ $detail->jumlah_beli ?? $detail->qty ?? 0 }}</span>
                                                    </td>
                                                    <td class="py-3 px-4 text-right font-semibold text-gray-800">
                                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="mt-4 text-right text-xs space-y-1.5 bg-[#EAE6D8] border border-[#D5D1C3] p-3 rounded-sm w-fit ml-auto font-retro">
                                        <p class="text-gray-500">Tax (10%) : <span class="font-bold text-gray-800">Rp {{ number_format($trx->pajak ?? 0, 0, ',', '.') }}</span></p>
                                        <p class="text-gray-500">Discount  : <span class="font-bold text-emerald-700">Rp {{ number_format($trx->diskon ?? 0, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400 font-retro text-sm">
                                [ log empty ]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>