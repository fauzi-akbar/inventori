@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="text-center mb-0">Detail Transaksi Barang Masuk</h2>
            </div>
            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th style="width: 30%;">Nama</th>
                        <td>{{ $transaksi->user->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $transaksi->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $transaksi->no_telp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Produk</th>
                        <td>{{ $transaksi->produk->nama_produk }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ number_format($transaksi->jumlah) }}</td>
                    </tr>
                    <tr>
                        <th>Harga Satuan</th>
                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Harga</th>
                        <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $transaksi->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($transaksi->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($transaksi->status == 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $transaksi->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>

                <div class="mt-3">
                    <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
