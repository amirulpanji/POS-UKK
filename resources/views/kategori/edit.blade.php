<x-app-layout>
    <div class="max-w-lg mx-auto bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] p-6 md:p-8">
        <h2 class="text-xl font-retro font-bold text-gray-800 tracking-tight mb-6 border-b border-dashed border-[#D5D1C3] pb-4">Edit Kategori</h2>
        <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1 font-retro">Category Name</label>
                <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required class="w-full border border-[#D5D1C3] bg-cream rounded-sm p-2 text-sm focus:ring-gray-800 focus:border-gray-800">
            </div>
            <div class="flex gap-4 pt-4 border-t border-dashed border-[#D5D1C3]">
                <button type="submit" class="flex-1 bg-gray-800 hover:bg-black text-white font-retro font-bold py-3 rounded-sm shadow-[2px_2px_0px_rgba(0,0,0,0.15)] active:shadow-none active:translate-y-[2px] transition-all text-sm">UPDATE</button>
                <a href="{{ route('kategori.index') }}" class="flex-1 flex justify-center items-center bg-[#EAE6D8] hover:bg-[#DCD8C8] text-gray-800 font-retro font-bold py-3 rounded-sm border border-[#D5D1C3] transition-all text-sm">CANCEL</a>
            </div>
        </form>
    </div>
</x-app-layout>