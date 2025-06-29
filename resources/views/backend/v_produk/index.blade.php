@extends('backend.v_layouts.app') 
@section('content')

@if(Auth::user()->role == 0) <!-- Hanya Admin yang bisa melihat tombol -->
<div class="row">
    <div class="col-12">
        <!-- Tombol Tambah Produk -->
        <a href="{{ route('backend.produk.create') }}">
            <button type="button" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </a>
@endif        

        <!-- Card untuk Tabel Produk -->
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <!-- Judul Halaman -->
                <h2 class="text-center text-primary">{{ $judul }}</h2>

                <!-- Tabel Data Produk -->
                <div class="table-responsive">
                    <table id="zero_config" class="table table-hover table-striped table-bordered align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                                <tr>
                                    <!-- Nomor Urut -->
                                    <td>{{ $loop->iteration }}</td>

                                    <!-- Kategori Produk -->
                                    <td>{{ $row->kategori->nama_kategori }}</td>

                                    <!-- Status Produk -->
                                    <td>
                                        @if ($row->status == 1)
                                            <span class="badge bg-success">Publis</span>
                                        @elseif($row->status == 0)
                                            <span class="badge bg-secondary">Blok</span>
                                        @endif
                                    </td>

                                    <!-- Nama Produk -->
                                    <td>{{ $row->nama_produk }}</td>

                                    <!-- Harga Produk -->
                                    <td>Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>

                                    <!-- Stok Produk -->
                                    <td>{{ $row->stok }}</td>

                                    <!-- Aksi -->
                                    <td class="d-flex">
                                        @if(Auth::user()->role == 0) <!-- Hanya Admin yang bisa Ubah -->
                                        <!-- Tombol Ubah -->
                                        <a href="{{ route('backend.produk.edit', $row->id) }}" class="me-2" title="Ubah Data">
                                            <button type="button" class="btn btn-cyan btn-sm">
                                                <i class="far fa-edit"></i> Ubah
                                            </button>
                                        </a>

                                        <!-- Tombol Gambar -->
                                        <a href="{{ route('backend.produk.show', $row->id) }}" class="me-2" title="Tambah Gambar">
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="fas fa-plus"></i> Gambar
                                            </button>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form method="POST" action="{{ route('backend.produk.destroy', $row->id) }}" style="display: inline-block;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama_produk }}" title="Hapus Data">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                        @else
                                        <!-- Jika Super Admin -->
                                        <span class="text-muted">Hanya melihat</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- End Tabel Data Produk -->
            </div>
        </div>
        <!-- End Card -->
    </div>
</div>

@endsection
