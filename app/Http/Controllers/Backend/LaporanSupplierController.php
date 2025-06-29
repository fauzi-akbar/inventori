<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LaporanSupplier;
use Illuminate\Http\Request;

class LaporanSupplierController extends Controller
{
    // Menampilkan daftar laporan supplier
    public function index()
    {
        // Mengambil semua data laporan supplier
        $laporanSuppliers = LaporanSupplier::all();

        // Mengirim data ke view
        return view('backend.v_laporansupplier.index', compact('laporanSuppliers'));
    }

    // Menampilkan form untuk menambah laporan supplier
    public function create()
    {
        return view('backend.v_laporansupplier.create');
    }

    // Menyimpan laporan supplier yang baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'barang' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
            'tanggal_pembelian' => 'required|date',
        ]);

        // Membuat laporan supplier baru
        LaporanSupplier::create([
            'nama_supplier' => $request->nama_supplier,
            'barang' => $request->barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'tanggal_pembelian' => $request->tanggal_pembelian,
        ]);

        // Mengarahkan kembali ke halaman laporan supplier dengan pesan sukses
        return redirect()->route('backend.laporan_supplier.index')->with('success', 'Laporan Supplier berhasil ditambahkan.');
    }

    // Menampilkan form untuk mengedit laporan supplier
    public function edit($id)
    {
        // Menemukan laporan supplier berdasarkan ID
        $laporanSupplier = LaporanSupplier::findOrFail($id);

        // Mengirim data ke view untuk pengeditan
        return view('backend.v_laporansupplier.edit', compact('laporanSupplier'));
    }

    // Mengupdate laporan supplier
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'barang' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
            'tanggal_pembelian' => 'required|date',
        ]);

        // Menemukan laporan supplier berdasarkan ID
        $laporanSupplier = LaporanSupplier::findOrFail($id);

        // Update laporan supplier
        $laporanSupplier->update([
            'nama_supplier' => $request->nama_supplier,
            'barang' => $request->barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'tanggal_pembelian' => $request->tanggal_pembelian,
        ]);

        // Mengarahkan kembali ke halaman laporan supplier dengan pesan sukses
        return redirect()->route('backend.laporan_supplier.index')->with('success', 'Laporan Supplier berhasil diupdate.');
    }

    // Menghapus laporan supplier
    public function destroy($id)
    {
        // Menemukan laporan supplier berdasarkan ID
        $laporanSupplier = LaporanSupplier::findOrFail($id);

        // Menghapus laporan supplier
        $laporanSupplier->delete();

        // Mengarahkan kembali ke halaman laporan supplier dengan pesan sukses
        return redirect()->route('backend.laporan_supplier.index')->with('success', 'Laporan Supplier berhasil dihapus.');
    }
}
