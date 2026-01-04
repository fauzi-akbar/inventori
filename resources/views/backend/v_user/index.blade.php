@extends('backend.v_layouts.app')
@section('content')

<div class="row">
    <div class="col-12">
        <!-- Tombol Tambah Data -->
        @if(Auth::user()->role == 0) <!-- Hanya Admin -->
        <a href="{{ route('backend.user.create') }}">
            <button type="button" class="btn btn-primary shadow-sm">+ Tambah</button>
        </a>
        @endif

        <!-- Card untuk tabel data -->
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <!-- Judul Halaman -->
                <h2 class="text-center text-primary">{{ $judul }}</h2>

                <!-- Tabel Data Pengguna -->
                <div class="table-responsive">
                    <table id="zero_config" class="table table-hover table-striped table-bordered align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                                <tr>
                                    <!-- Nomor Urut -->
                                    <td>{{ $loop->iteration }}</td>
                                    
                                    <!-- Nama Pengguna -->
                                    <td>{{ $row->nama }}</td>

                                    <!-- Email Pengguna -->
                                    <td>{{ $row->email }}</td>

                                    <!-- Role Pengguna -->
                                    <td>
                                        @if($row->role == 1)
                                            <span class="badge bg-primary text-white">Super Admin</span>
                                        @elseif($row->role == 0)
                                            <span class="badge bg-cyan text-white">Admin</span>
                                        @elseif($row->role == 2)
                                            <span class="badge bg-danger text-white">Unit Peminta</span>    
                                        @else($row->role == 3)
                                            <span class="badge bg-info text-white">Pemasok</span>    
                                        @endif
                                    </td>

                                    <!-- Status Pengguna -->
                                    <td>
                                        @if($row->status == 1)
                                            <span class="badge bg-success text-white">Aktif</span>
                                        @elseif($row->status == 0)
                                            <span class="badge bg-danger text-white">Tidak Aktif</span>
                                        @endif
                                    </td>

                                    <!-- Aksi Pengguna -->
                                    <td class="d-flex">
                                        @if(Auth::user()->role == 0) <!-- Hanya Admin -->
                                            <!-- Tombol Ubah Data -->
                                            <a href="{{ route('backend.user.edit', $row->id) }}" class="me-2">
                                                <button type="button" class="btn btn-warning btn-sm">
                                                    <i class="far fa-edit"></i> Ubah
                                                </button>
                                            </a>

                                            <!-- Tombol Hapus Data -->
                                            <form action="{{ route('backend.user.destroy', $row->id) }}" method="POST" style="display: inline-block">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @elseif(Auth::user()->role == 1 || Auth::user()->role == 2 || Auth::user()->role == 3)  <!-- Super Admin dan Unit Peminta -->
                                            <!-- Hanya bisa melihat -->
                                            <span class="text-muted">Hanya melihat</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- End Tabel Data Pengguna -->
            </div>
        </div>
        <!-- End Card -->
    </div>
</div>

@endsection
