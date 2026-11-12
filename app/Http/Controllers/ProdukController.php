<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{

    /**
    * Metode untuk menampilkan daftar produk.
    *
    * @return \Illuminate\View\View
    */
    public function index()
    {
        $produk = Produk::all();
        $kategori = \App\Models\Kategori::all();
        return view('produk.index', compact('produk', 'kategori'));
    }


    /**
    * Metode untuk menyimpan data produk baru ke database.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\RedirectResponse
    */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk_images', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'PRODUK_SAVED_TO_DB');
    }

    /**
    * Metode untuk menampilkan form edit produk.
    *
    * @param int $id
    * @return \Illuminate\View\View
    */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = \App\Models\Kategori::all();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    /**
    * Metode untuk memperbarui data produk.
    *
    * @param \Illuminate\Http\Request $request
    * @param int $id
    * @return \Illuminate\Http\RedirectResponse
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $produk = Produk::findOrFail($id);

        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('produk_images', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Data produk berhasil diupdate!');
    }

    /**
    * Metode untuk menghapus data produk.
    *
    * @param int $id
    * @return \Illuminate\Http\RedirectResponse
    */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

       $produk->delete();
       return redirect()->route('produk.index')->with('success', 'PRODUK_DELETED');
    }

}
