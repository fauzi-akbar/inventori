<?php

namespace App\Http\Controllers;


use App\Models\Produk;
use App\Models\KeluarBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil bulan & tahun dari request, default bulan & tahun sekarang
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        // Periode awal dan akhir bulan
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        // Barang masuk per bulan (dari field total_barang_masuk di tabel produk tidak logis karena tidak time-based)
        // Jadi, asumsikan kamu punya model MasukBarang (kalau belum, silakan infokan)
        $totalBarangMasuk = Produk::whereBetween('created_at', [$startDate, $endDate])->sum('total_barang_masuk');

        // Barang keluar per bulan
        $totalBarangKeluar = KeluarBarang::where('status', 'selesai')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('jumlah');

        // Stok tersedia saat ini
        $stokTersedia = Produk::sum('stok');

        // Barang dengan stok rendah
        // $lowStock = Produk::where('stok', '<', 10)->get();

        // Data untuk Chart.js
        $stokData = [
            'labels' => ['Total Masuk', 'Total Keluar', 'Stok Tersedia'], //'Low Stock'//
            'values' => [
                $totalBarangMasuk,
                $totalBarangKeluar,
                $stokTersedia,
                //$lowStock->count()
            ],
            //'lowStockDetails' => $lowStock
        ];

        return view('backend.dashboard.index', compact(
            'totalBarangMasuk',
            'totalBarangKeluar',
            'stokTersedia',
            //'lowStock',
            'stokData',
            'bulan',
            'tahun'
        ));
    }
}
