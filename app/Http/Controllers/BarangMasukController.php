<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;


class BarangMasukController extends Controller
{
    // Tampilkan data barang masuk
    public function index()
    {
        $barangMasuk = BarangMasuk::with('produk')->orderBy('created_at', 'desc')->get();
        return view('backend.barang_masuk.index', [
            'judul' => 'Data Barang Masuk',
            'barangMasuk' => $barangMasuk,
        ]);
    }

    // Tampilkan form tambah barang masuk
    public function create()
    {
        $produk = Produk::orderBy('nama_produk', 'asc')->get();
        return view('backend.barang_masuk.create', [
            'judul' => 'Tambah Barang Masuk',
            'produk' => $produk,
        ]);
    }

    // Simpan data barang masuk
    public function store(Request $request)
    {
    $request->validate([
        'produk_id' => 'required|exists:produk,id',
        'jumlah' => 'required|numeric|min:1',
        'keterangan' => 'nullable|string',
        'alamat' => 'required|string|max:255',
        'no_telp' => 'required|string|max:20',
    ]);

    $produk = Produk::findOrFail($request->produk_id);
    $hargaSatuan = $produk->harga;
    $totalHarga = $hargaSatuan * $request->jumlah;

    // Jika admin, langsung approve
    $status = Auth::user()->role == 0 ? 'approved' : 'pending';

    // Simpan 1x saja, lengkap
    BarangMasuk::create([
        'produk_id'    => $request->produk_id,
        'alamat'       => $request['alamat'],
        'no_telp'      => $request['no_telp'],
        'jumlah'       => $request->jumlah,
        'harga_satuan' => $hargaSatuan,
        'total_harga'  => $totalHarga,
        'keterangan'   => $request->keterangan,
        'status'       => $status,
        'user_id'      => Auth::id(),
    ]);

    // Jika status langsung disetujui, update stok produk
    if ($status === 'approved') {
        $produk->stok += $request->jumlah;
        $produk->save();
    }

    return redirect()->route('barang-masuk.index')->with('success', $status === 'approved'
        ? 'Barang masuk berhasil ditambahkan.'
        : 'Data berhasil ditambahkan dan menunggu konfirmasi admin.');
    }


    // Tampilkan form edit barang masuk
    public function edit($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $produk = Produk::orderBy('nama_produk', 'asc')->get();
        return view('backend.barang_masuk.edit', compact('barangMasuk', 'produk'));
    }

    // Update data barang masuk
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);
        $produk = Produk::findOrFail($validatedData['produk_id']);

        // Hitung selisih stok
        $selisihJumlah = $validatedData['jumlah'] - $barangMasuk->jumlah;

        // Update stok
        $produk->update(['stok' => $produk->stok + $selisihJumlah]);

        // Update data barang masuk
        $barangMasuk->update($validatedData);

        return redirect()->route('barang-masuk.index')->with('success', 'Barang masuk berhasil diperbarui.');
    }

    // Hapus data barang masuk
    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $produk = Produk::findOrFail($barangMasuk->produk_id);

        // Kembalikan stok
        $produk->update(['stok' => $produk->stok - $barangMasuk->jumlah]);

        // Hapus data barang masuk
        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')->with('success', 'Data barang masuk berhasil dihapus.');
    }

    // Form laporan barang masuk
    public function formMasuk()
    {
        return view('backend.barang_masuk.form', [
            'judul' => 'Laporan Barang Masuk',
        ]);
    }

    // Cetak laporan barang masuk
    public function cetakMasuk(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $barangMasuk = BarangMasuk::with('produk')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.barang_masuk.cetak', [
            'judul' => 'Laporan Barang Masuk',
            'barangMasuk' => $barangMasuk, // Pastikan ini yang dikirimkan
        ]);
    }
    public function konfirmasi(Request $request, $id)
    {
    $barangMasuk = BarangMasuk::findOrFail($id);

    if ($request->action == 'approve') {
        $barangMasuk->status = 'approved';

        // Tambah stok produk
        $produk = $barangMasuk->produk;
        $produk->stok += $barangMasuk->jumlah;

        // Tambah total_barang_masuk satu kali saat disetujui
        $produk->total_barang_masuk += $barangMasuk->jumlah;

        $produk->save();
    } elseif ($request->action == 'reject') {
        $barangMasuk->status = 'rejected';
        // Tidak melakukan apa-apa pada stok dan total_barang_masuk
    }

    $barangMasuk->save();

    return redirect()->back()->with('success', 'Barang berhasil dikonfirmasi.');
    }

    public function show($id)
    {
    $transaksi = BarangMasuk::with(['user', 'produk'])->findOrFail($id);
    return view('backend.barang_masuk.detail', compact('transaksi'));
    }
}
