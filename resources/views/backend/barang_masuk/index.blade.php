@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- Tombol Tambah Barang Masuk hanya untuk Admin & Pemasok --}}
        @if(auth()->user()->role == 3)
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
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangMasuk as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->produk->nama_produk }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                    <td>{{ $row->keterangan }}</td>
                                    <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        @if($row->status == 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($row->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">
                                        {{-- Admin dapat menyetujui atau menolak --}}
                                        @if(auth()->user()->role == 0 && $row->status == 'pending')
                                            <form action="{{ route('barang-masuk.konfirmasi', $row->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <button class="btn btn-success btn-sm" name="action" value="approve">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                                <button class="btn btn-danger btn-sm" name="action" value="reject">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Admin bisa ubah dan hapus --}}
                                        @if(auth()->user()->role == 0)
                                            <a href="{{ route('barang-masuk.edit', $row->id) }}" class="btn btn-info btn-sm mr-1">
                                                <i class="far fa-edit"></i> Ubah
                                            </a>
                                            <form method="POST" action="{{ route('barang-masuk.destroy', $row->id) }}" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->produk->nama_produk }}">
                                                    <i class="fas fa-trash-alt"></i> Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">Hanya melihat</span>
                                        @endif
                                        @if(auth()->user()->role == 0 || auth()->user()->role == 3)
                                        <a href="{{ route('barang-masuk.detail', $row->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        @endif
                                    </td>
                                </tr>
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
