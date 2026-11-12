<x-app-layout>
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex items-center gap-3">
            <svg class="w-6 h-6 text-gray-800 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
            <h2 class="text-2xl font-retro font-bold tracking-tight">Kategori Produk</h2>
        </div>

        @if(session('success'))
            <div class="bg-[#EAE6D8] text-gray-800 p-4 rounded-sm border border-[#D5D1C3] mb-6 flex items-center font-retro text-sm shadow-[2px_2px_0px_rgba(0,0,0,0.05)]">
                <svg class="w-5 h-5 mr-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                >_ {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Form Tambah -->
            <div class="bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] p-5 h-fit">
                <h3 class="font-retro font-bold text-gray-800 mb-4 border-b border-dashed border-[#D5D1C3] pb-2 text-sm">+ Add Category</h3>
                <form action="{{ route('kategori.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Category Name</label>
                        <input type="text" name="nama_kategori" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
                    </div>
                    <div class="pt-3">
                        <button type="submit" class="w-full bg-gray-800 hover:bg-black text-white font-retro font-bold py-2.5 rounded-sm shadow-[2px_2px_0px_rgba(0,0,0,0.15)] active:shadow-none active:translate-y-[2px] transition-all text-sm">SAVE</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Kategori -->
            <div class="bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] md:col-span-2 overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-[#EAE6D8] border-b border-[#D5D1C3]">
                        <tr class="font-retro text-xs text-gray-600 uppercase tracking-wide">
                            <th class="p-4 font-bold">ID</th>
                            <th class="p-4 font-bold">Category Name</th>
                            <th class="p-4 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8E4D9]">
                        @forelse($kategori as $k)
                        <tr class="hover:bg-cream transition-colors">
                            <td class="p-4 font-retro text-xs text-gray-500">CAT_{{ $k->id_kategori }}</td>
                            <td class="p-4 font-bold text-gray-800">{{ $k->nama_kategori }}</td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('kategori.edit', $k->id_kategori) }}" class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="p-8 text-center text-gray-400 font-retro text-sm">[ empty data ]</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>