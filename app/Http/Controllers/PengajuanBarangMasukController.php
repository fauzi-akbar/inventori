<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBarangMasuk;
use App\Models\BarangMasuk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PengajuanBarangMasukController extends Controller
{
    // Tampilkan semua pengajuan (hanya admin)
    public function index()
    {
        $pengajuan = PengajuanBarangMasuk::with('produk', 'user')
            ->orderBy('created_at', 'desc')->get();

        return view('backend.pengajuan.index', [
            'judul' => 'Data Pengajuan Barang Masuk',
            'pengajuan' => $pengajuan
        ]);
    }

    // Simpan pengajuan dari form pemasok
    public function store(Request $request)
    {
        $request->validate([
            'produk_id.*'    => 'required|exists:produk,id',
            'jumlah.*'       => 'required|numeric|min:1',
            'harga_satuan.*' => 'required|numeric|min:0',
            'total_harga.*'  => 'required|numeric|min:0',
            'alamat'         => 'required|string|max:255',
            'no_telp'        => 'required|string|max:20',
            'tanggal_masuk'  => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        $kodeTransaksi = 'TXN-' . strtoupper(Str::random(8));

        for ($i = 0; $i < count($request->produk_id); $i++) {
            PengajuanBarangMasuk::create([
                'produk_id'     => $request->produk_id[$i],
                'user_id'       => Auth::id(),
                'jumlah'        => $request->jumlah[$i],
                'harga_satuan'  => $request->harga_satuan[$i],
                'total_harga'   => $request->total_harga[$i],
                'alamat'        => $request->alamat,
                'no_telp'       => $request->no_telp,
                'keterangan'    => $request->keterangan,
                'tanggal_masuk' => $request->tanggal_masuk,
                'status'        => 'pending',
                'kode_transaksi'=> $kodeTransaksi,
            ]);
        }

        return redirect()->route('barang-masuk.index')->with('success', 'Pengajuan berhasil dikirim dan menunggu konfirmasi admin.');
    }

    // Konfirmasi pengajuan (setujui / tolak)
    public function konfirmasi(Request $request, $id)
    {
        $pengajuan = PengajuanBarangMasuk::findOrFail($id);
        $produk = Produk::findOrFail($pengajuan->produk_id);

        if ($request->action === 'approve') {
            // Simpan ke barang_masuk
            BarangMasuk::create([
                'produk_id'     => $pengajuan->produk_id,
                'user_id'       => $pengajuan->user_id,
                'jumlah'        => $pengajuan->jumlah,
                'harga_satuan'  => $pengajuan->harga_satuan,
                'total_harga'   => $pengajuan->total_harga,
                'alamat'        => $pengajuan->alamat,
                'no_telp'       => $pengajuan->no_telp,
                'keterangan'    => $pengajuan->keterangan,
                'tanggal_masuk' => $pengajuan->tanggal_masuk,
                'status'        => 'approved',
                'kode_transaksi'=> $pengajuan->kode_transaksi,
            ]);

            // Tambah stok
            $produk->stok += $pengajuan->jumlah;
            $produk->save();

            // Ubah status pengajuan
            $pengajuan->status = 'approved';
            $pengajuan->save();
        }

        if ($request->action === 'reject') {
            $pengajuan->status = 'rejected';
            $pengajuan->save();
        }

        return back()->with('success', 'Pengajuan berhasil dikonfirmasi.');
    }

    // Hapus pengajuan (opsional)
    public function destroy($id)
    {
        $pengajuan = PengajuanBarangMasuk::findOrFail($id);
        $pengajuan->delete();

        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }
}
