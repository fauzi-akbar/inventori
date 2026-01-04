@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">

        @if(auth()->user()->role == 3 || auth()->user()->role == 0)
        <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary shadow-sm mb-3">
            <i class="fas fa-plus"></i> Tambah Barang Masuk
        </a>
        @endif

        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <h2 class="text-center text-primary">{{ $judul }}</h2>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangMasuk as $kode => $transaksi)
                                <tr class="table-secondary">
                                    <td colspan="7">
                                        <strong>Kode Transaksi:</strong> {{ $kode }} |
                                        <strong>Penginput:</strong> {{ $transaksi->first()->user->nama ?? '-' }} |
                                        <strong>Tanggal:</strong> {{ $transaksi->first()->created_at->format('d-m-Y') }}
                                    </td>
                                </tr>

                                @foreach ($transaksi as $index => $item)
                                    <tr>
                                        <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                        <td>{{ $item->produk->nama_produk }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($item->status == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($item->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td style="white-space: nowrap;">
                                            @if(auth()->user()->role == 0 && $item->status == 'pending')
                                                <form action="{{ route('barang-masuk.konfirmasi', $item->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    <button class="btn btn-success btn-sm" name="action" value="approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" name="action" value="reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if(auth()->user()->role == 0)
                                                <a href="{{ route('barang-masuk.edit', $item->id) }}" class="btn btn-info btn-sm">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <form method="POST" action="{{ route('barang-masuk.destroy', $item->id) }}" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm show_confirm">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if(auth()->user()->role == 0 || auth()->user()->role == 3)
                                            <a href="{{ route('barang-masuk.detail', $item->id) }}" class="btn btn-secondary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data barang masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
