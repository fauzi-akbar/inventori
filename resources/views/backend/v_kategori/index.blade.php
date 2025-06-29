@extends('backend.v_layouts.app') 
@section('content')

<div class="row">
    <div class="col-12">
        <!-- Tombol Tambah Kategori -->
        @if(Auth::user()->role == 0) <!-- Hanya Admin yang bisa melihat tombol -->
        <a href="{{ route('backend.kategori.create') }}">
            <button type="button" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </a>
        @endif

        <!-- Card untuk Tabel Kategori -->
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <!-- Judul Halaman -->
                <h2 class="text-center text-primary">{{$judul}}</h2>

                <!-- Tabel Data Kategori -->
                <div class="table-responsive">
                    <table id="zero_config" class="table table-hover table-striped table-bordered align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                                <tr>
                                    <!-- Nomor Urut -->
                                    <td>{{ $loop->iteration }}</td>

                                    <!-- Nama Kategori -->
                                    <td>{{ $row->nama_kategori }}</td>

                                    <!-- Aksi Pengguna -->
                                    <td class="d-flex">
                                        @if(Auth::user()->role == 0) <!-- Hanya non-Super Admin -->
                                        <!-- Tombol Ubah Data -->
                                        <a href="{{ route('backend.kategori.edit', $row->id) }}" class='mr-1'>
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="far fa-edit"></i> Ubah
                                            </button>
                                        </a>

                                        <!-- Tombol Hapus Data -->
                                        <form action="{{ route('backend.kategori.destroy', $row->id) }}" method="POST" style="display: inline-block">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}">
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
                <!-- End Tabel Data Kategori -->
            </div>
        </div>
        <!-- End Card -->
    </div>
</div>

@endsection
