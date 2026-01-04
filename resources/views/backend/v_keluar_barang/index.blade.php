@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">

        {{-- Tombol Tambah Barang Keluar (Admin dan Customer) --}}
        @if(Auth::user()->role == 2 || Auth::user()->role == 0)
            <a href="{{ route('keluar-barang.create') }}" class="btn btn-success shadow-sm mb-3">
                <i class="fas fa-plus"></i> Buat Permohonan Barang Keluar
            </a>
        @endif

        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <h2 class="text-center text-success">{{ $judul }}</h2>

                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                                <th>Detail Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($keluarBarang as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->produk->nama_produk ?? '-' }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                    <td>{{ $row->keterangan }}</td>
                                    <td>{{ $row->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        @if($row->status == 'diproses')
                                            <span class="badge bg-warning text-dark">Pesanan diproses</span>
                                        @elseif($row->status == 'selesai')
                                            <span class="badge bg-success">Transaksi selesai</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">

                                        {{-- Admin bisa konfirmasi --}}
                                        @if(Auth::user()->role == 0 && $row->status == 'diproses')
                                            {{-- SETUJUI --}}
                                            <form action="{{ route('keluar-barang.konfirmasi', $row->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                            </form>

                                            {{-- TOLAK --}}
                                            <form action="{{ route('keluar-barang.konfirmasi', $row->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                            </form>
                                        @endif

                                        {{-- Edit & Hapus hanya untuk Admin --}}
                                        @if(Auth::user()->role == 0)
                                            <a href="{{ route('keluar-barang.edit', $row->id) }}" title="Ubah" class="btn btn-info btn-sm mr-1">
                                                <i class="far fa-edit"></i> Ubah
                                            </a>
                                            <form action="{{ route('keluar-barang.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->produk->nama_produk }}" title="Hapus">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @elseif(Auth::user()->role == 2)
                                            <span class="text-muted">Hanya Admin</span>
                                        @endif
                                        <td>
                                            @if(Auth::user()->role == 0 || Auth::user()->role == 2 )
                                            <a href="{{ route('backend.v_keluar_barang.show', $row->id) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Lihat Detail
                                            </a>
                                            @endif
                                        </td>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
