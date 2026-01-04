<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KeluarBarang;
use App\Models\Produk;
use Illuminate\Support\Str; // Tambahkan ini

class KeluarBarangController extends Controller
{
    public function index()
    {
        $keluarBarang = KeluarBarang::with('produk')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.v_keluar_barang.index', [
            'judul' => 'Data Barang Keluar',
            'keluarBarang' => $keluarBarang,
        ]);
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk', 'asc')->get();
        return view('backend.v_keluar_barang.create', [
            'judul' => 'Form Pemesanan',
            'produk' => $produk,
        ]);
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'produk_id'     => 'required|array',
        'produk_id.*'   => 'exists:produk,id',
        'jumlah'        => 'required|array',
        'jumlah.*'      => 'integer|min:1',
        'harga_satuan' => 'required|array',
        'harga_satuan.*' => 'numeric|min:0',
        'total_harga'   => 'required|array',
        'total_harga.*' => 'numeric|min:0',
        'keterangan'    => 'nullable|string|max:255',
        'alamat'        => 'required|string|max:255',
        'no_telp'       => 'required|string|max:20',
        'tanggal_keluar'=> 'required|date',
    ]);

    $isAdmin = auth()->user()->role == 0;
    $user_id = auth()->id();

    foreach ($validated['produk_id'] as $index => $produk_id) {
        $produk = Produk::findOrFail($produk_id);
        $jumlah = $validated['jumlah'][$index];

        if ($produk->stok < $jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi untuk produk: ' . $produk->nama_produk])->withInput();
        }

        $status = $isAdmin ? 'selesai' : 'diproses';

        if ($isAdmin) {
            $produk->stok -= $jumlah;
            $produk->save();
        }

        $keluar = KeluarBarang::create([
            'produk_id'     => $produk_id,
            'jumlah'        => $jumlah,
            'harga_satuan'  => $validated['harga_satuan'][$index],
            'total_harga'   => $validated['total_harga'][$index],
            'keterangan'    => $validated['keterangan'],
            'alamat'        => $validated['alamat'],
            'no_telp'       => $validated['no_telp'],
            'user_id'       => $user_id,
            'status'        => $status,
            'tanggal_keluar'=> $validated['tanggal_keluar'],
        ]);

        $keluar->nomor_resi = 'RESI-' . strtoupper(Str::random(6)) . '-' . str_pad($keluar->id, 4, '0', STR_PAD_LEFT);
        $keluar->save();
    }

    return redirect()->route('keluar-barang.index')->with('success', 'Permintaan barang keluar berhasil diajukan.');
    }


    public function edit($id)
    {
        $keluar_barang = KeluarBarang::findOrFail($id);
        $produk = Produk::orderBy('nama_produk')->get();

        return view('backend.v_keluar_barang.edit', [
            'judul' => 'Edit Data Barang Keluar',
            'keluar_barang' => $keluar_barang,
            'produk' => $produk,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $keluarBarang = KeluarBarang::findOrFail($id);
        $produk = Produk::findOrFail($validated['produk_id']);

        if ($keluarBarang->status == 'selesai') {
            $selisih = $validated['jumlah'] - $keluarBarang->jumlah;

            if ($selisih > 0 && $produk->stok < $selisih) {
                return back()->withErrors(['jumlah' => 'Stok tidak cukup untuk perubahan jumlah'])->withInput();
            }

            $produk->stok -= $selisih;
            $produk->save();
        }

        $keluarBarang->update([
            'produk_id' => $validated['produk_id'],
            'jumlah' => $validated['jumlah'],
            'keterangan' => $validated['keterangan'],
        ]);

        return redirect()->route('keluar-barang.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keluarBarang = KeluarBarang::findOrFail($id);
        $produk = Produk::findOrFail($keluarBarang->produk_id);

        if ($keluarBarang->status == 'selesai') {
            $produk->stok += $keluarBarang->jumlah;
            $produk->save();
        }

        $keluarBarang->delete();

        return redirect()->route('keluar-barang.index')->with('success', 'Data berhasil dihapus.');
    }

    public function formKeluar()
    {
        return view('backend.v_keluar_barang.form', [
            'judul' => 'Laporan Barang Keluar',
        ]);
    }

    public function cetakKeluar(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $cetak = KeluarBarang::with('produk')
            ->where('status', 'selesai')
            ->whereBetween('created_at', [$request->tanggal_awal, $request->tanggal_akhir])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.v_keluar_barang.cetak', [
            'judul' => 'Laporan Barang Keluar',
            'cetak' => $cetak,
        ]);
    }

    public function konfirmasi(Request $request, $id)
    {
        $keluar = KeluarBarang::findOrFail($id);

        if ($request->action === 'approve') {
            $produk = $keluar->produk;

            if ($produk->stok >= $keluar->jumlah) {
                $produk->stok -= $keluar->jumlah;
                $produk->save();

                $keluar->status = 'selesai';
                $keluar->save();

                return back()->with('success', 'Permohonan disetujui dan stok dikurangi.');
            } else {
                return back()->with('error', 'Stok tidak mencukupi untuk menyelesaikan permohonan.');
            }

        } elseif ($request->action === 'reject') {
            $keluar->status = 'ditolak';
            $keluar->save();

            return back()->with('info', 'Permohonan ditolak.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    public function show($id)
    {
        $pesanan = KeluarBarang::with(['user', 'produk'])->findOrFail($id);
        return view('backend.v_keluar_barang.detail', [
            'judul' => 'Detail Pesanan Keluar',
            'pesanan' => $pesanan
        ]);
    }
}
