<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard dengan grafik analitik.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Statistik Ringkas (Summary)
        $totalPendapatan = Transaksi::sum('total') ?? 0;
        $totalTransaksi = Transaksi::count();
        $totalProduk = Produk::count();

        // 2. Data Grafik Penjualan (7 Hari Terakhir)
        $grafikTanggal = [];
        $grafikPendapatan = [];

        for ($i = 6; $i >= 0; $i--) {
            // Ambil tanggal mundur dari hari ini (H-6 sampai H-0)
            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');
            
            // Hitung total pendapatan di tanggal tersebut
            $pendapatanHarian = Transaksi::whereDate('created_at', $tanggal)->sum('total');

            // Format tanggal jadi lebih singkat, misal: "11 Nov"
            $grafikTanggal[] = Carbon::parse($tanggal)->format('d M');
            $grafikPendapatan[] = $pendapatanHarian;
        }

        return view('dashboard.index', compact(
            'totalPendapatan', 'totalTransaksi', 'totalProduk',
            'grafikTanggal', 'grafikPendapatan'
        ));
    }
}   