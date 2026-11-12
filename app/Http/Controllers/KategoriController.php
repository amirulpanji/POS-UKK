<?php
namespace App\Http\Controllers;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index() {
        $kategori = Kategori::orderBy('id_kategori', 'desc')->get();
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request) {
        $request->validate(['nama_kategori' => 'required']);
        Kategori::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function edit($id) {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id) {
        $request->validate(['nama_kategori' => 'required']);
        Kategori::findOrFail($id)->update(['nama_kategori' => $request->nama_kategori]);
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id) {
        Kategori::findOrFail($id)->delete();
        return back()->with('success', 'Kategori dihapus!');
    }
}