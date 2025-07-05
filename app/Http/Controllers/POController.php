<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder; // ✅ ini yang penting
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class POController extends Controller
{
    public function index()
{
    $poList = PurchaseOrder::with(['produk', 'user'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('kode_po');

    $produkList = \App\Models\Produk::all(); // Tambahkan ini jika dibutuhkan

    return view('backend.po.index', [
        'judul' => 'Daftar Purchase Order',
        'poList' => $poList,
        'produkList' => $produkList, // Kirim ke view
    ]);
    }
    public function create()
    {
    $produkList = Produk::all();
    return view('backend.po.create', [
        'produkList' => $produkList,
        'judul' => 'Form Tambah PO'
    ]);
    }

    public function store(Request $request)
    {
    // Validasi
    $request->validate([
        'produk_id' => 'required|array',
        'jumlah' => 'required|array',
        'tanggal_kebutuhan' => 'required|date',
    ]);

    foreach ($request->produk_id as $index => $produkId) {
        PurchaseOrder::create([
            'produk_id' => $produkId,
            'jumlah' => $request->jumlah[$index],
            'user_id' => auth()->id(),
            'tanggal_kebutuhan' => $request->tanggal_kebutuhan,
            'catatan' => $request->catatan,
            'status' => 'menunggu',
            'kode_po' => 'PO-' . strtoupper(Str::random(6)),
            'harga_satuan' => 0, // Jika belum ditentukan
            'total_harga' => 0,
        ]);
    }

    return redirect()->route('po.index')->with('success', 'PO berhasil disimpan.');
    }
    public function show($kode)
    {
    $poItems = PurchaseOrder::with(['produk', 'user'])
        ->where('kode_po', $kode)
        ->get();

    if ($poItems->isEmpty()) {
        return redirect()->route('po.index')->with('error', 'PO tidak ditemukan.');
    }

    return view('backend.po.show', [
        'judul' => 'Detail Purchase Order',
        'poItems' => $poItems,
        'kode_po' => $kode,
    ]);
    
    }
}
