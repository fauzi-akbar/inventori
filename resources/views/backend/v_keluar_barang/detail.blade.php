@extends('backend.v_layouts.app')

@section('content')
<h2>{{ $judul }}</h2>

<div class="card shadow">
    <div class="card-body">
        {{-- Nomor Resi --}}
        <div class="mb-3">
            <label class="form-label">Nomor Resi</label>
            <input type="text" class="form-control" value="{{ $pesanan->nomor_resi ?? '-' }}" readonly>
        </div>
        {{-- Nama Pengaju --}}
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" value="{{ $pesanan->user->nama ?? 'Tidak diketahui' }}" readonly>
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" class="form-control" value="{{ $pesanan->alamat ?? '-' }}" readonly>
        </div>

        {{-- No. Telepon --}}
        <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" class="form-control" value="{{ $pesanan->no_telp ?? '-' }}" readonly>
        </div>

        {{-- Produk --}}
        <div class="mb-3">
            <label class="form-label">Produk</label>
            <input type="text" class="form-control" value="{{ $pesanan->produk->nama_produk }}" readonly>
        </div>

        {{-- Jumlah --}}
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="text" class="form-control" value="{{ $pesanan->jumlah }}" readonly>
        </div>

        {{-- Keterangan --}}
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" class="form-control" value="{{ $pesanan->keterangan ?? '-' }}" readonly>
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <input type="text" class="form-control" value="{{ ucfirst($pesanan->status) }}" readonly>
        </div>

        {{-- Tanggal Permohonan --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Permohonan</label>
            <input type="text" class="form-control" value="{{ $pesanan->created_at->format('d M Y H:i') }}" readonly>
        </div>

        <a href="{{ route('keluar-barang.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
