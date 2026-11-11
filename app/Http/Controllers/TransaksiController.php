<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Metode untuk menyimpan data transaksi kasir ke dalam database.
     * Menggunakan Database Transaction untuk memastikan integritas data.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Karena data dari Alpine.js (keranjang) bentuknya string JSON, kita perlu mengubahnya jadi array PHP
        $keranjang = json_decode($request->keranjang, true);

        if (empty($keranjang)) {
            return redirect()->back()->with('error', 'SYSTEM_ERR: KERANJANG KOSONG');
        }

        // Memulai transaksi database agar jika error, data tidak tersimpan setengah-setengah
        DB::beginTransaction();

        try {
            // 1. Simpan data ke tabel transaksi (Tabel Induk)
            $transaksi = Transaksi::create([
                'total' => $request->total,
                'diskon' => $request->diskon,
                'pajak' => $request->pajak,
                // Pastikan kolom ini ada di database lu. Kalau namanya 'grand_total', sesuaikan.
                'grand_total' => ($request->total - $request->diskon) + $request->pajak, 
            ]);

            // 2. Loop isi keranjang untuk disimpan ke detail_transaksi (Tabel Anak)
            foreach ($keranjang as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item['id_produk'],
                    'jumlah' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                ]);

                // 3. Kurangi stok produk yang dibeli
                $produk = Produk::findOrFail($item['id_produk']);
                $produk->update([
                    'stok' => $produk->stok - $item['qty']
                ]);
            }

            // Jika semua langkah di atas aman, commit (permanenkan) data ke database
            DB::commit();

            return redirect()->back()->with('success', 'PAYMENT_EXECUTED: TRANSAKSI BERHASIL');

        } catch (\Exception $e) {
            // Jika ada error di tengah jalan, batalkan semua proses simpan
            DB::rollBack();
            return redirect()->back()->with('error', 'SYSTEM_ERR: ' . $e->getMessage());
        }
    }

    /**
     * Metode untuk menampilkan riwayat seluruh transaksi beserta detail barangnya.
     * Menggunakan eager loading untuk menghindari N+1 Query Problem.
     *
     * @return \Illuminate\View\View
     */
    public function histori()
    {
        // Mengambil data transaksi diurutkan dari yang terbaru (latest)
        $transaksi = Transaksi::with(['detail_transaksi.produk'])->latest()->get();
        
        return view('transaksi.histori', compact('transaksi'));
    }
}