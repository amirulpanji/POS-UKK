<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{

    /**
    * Menampilkan halaman kasir dengan daftar produk yang tersedia.
    *
    * @return \Illuminate\View\View
    */
    public function index()
    {
        // Hanya tampilkan produk yang stoknya ada
        $produk = Produk::where('stok', '>', 0)->get(); 
        return view('kasir.index', compact('produk'));
    }

    /**
    * Menyimpan transaksi baru.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\RedirectResponse
    */
    public function store(Request $request)
    {
        // Data dari Alpine.js dikirim berupa String JSON, kita ubah jadi Array
        $keranjang = json_decode($request->keranjang, true);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang kosong!');
        }

        // Gunakan DB Transaction agar aman. Jika gagal di tengah jalan, data di-rollback.
        DB::transaction(function () use ($request, $keranjang) {
            
            // 1. Simpan tabel transaksi utama
            $transaksi = Transaksi::create([
                'tanggal' => now(),
                'total' => $request->total,
                'diskon' => $request->diskon,
                'pajak' => $request->pajak,
            ]);

            // 2. Looping isi keranjang belanja
            foreach ($keranjang as $item) {
                // Simpan ke detail transaksi
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item['id_produk'],
                    'jumlah_beli' => $item['qty'],
                    'subtotal' => $item['subtotal']
                ]);

                // 3. Kurangi stok produk secara otomatis
                $produk = Produk::find($item['id_produk']);
                $produk->stok -= $item['qty'];
                $produk->save();
            }
        });

        return back()->with('success', 'Transaksi berhasil disimpan!');
    }
}