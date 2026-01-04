@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="card-title text-center mb-0">{{ $judul }}</h2>
            </div>
            <div class="card-body">
                @php
                    $role = Auth::user()->role;
                    $roleName = $role == 1 ? 'Super Admin' : ($role == 0 ? 'Admin' : ($role == 3 ? 'Pemasok' : 'Unit Peminta'));
                    $roleColor = $role == 1 ? '#28a745' : ($role == 0 ? '#007bff' : ($role == 3 ? '#001f3f' : '#dc3545'));
                @endphp

                <div class="alert alert-success shadow-sm" role="alert">
                    <h4 class="alert-heading">Selamat Datang, <b>{{ Auth::user()->nama }}</b>!</h4>
                    <p>
                        Anda memiliki hak akses sebagai 
                        <span class="badge text-white" style="background-color: {{ $roleColor }}">
                            {{ $roleName }}
                        </span>.
                    </p>
                    <p>Aplikasi ini dirancang untuk mempermudah pengelolaan stok barang di gudang Anda.</p>
                    <hr>

                    <h5>Dengan aplikasi ini, Anda dapat:</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-arrow-right-circle-fill text-primary"></i> Melacak barang masuk dan keluar dengan cepat.</li>
                        <li><i class="bi bi-arrow-right-circle-fill text-primary"></i> Mengontrol stok barang untuk mencegah kekurangan stok.</li>
                        <li><i class="bi bi-arrow-right-circle-fill text-primary"></i> Menganalisis data stok melalui laporan yang akurat dan real-time.</li>
                    </ul>
                    <hr>

                    <h5>Fitur Utama:</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="bi bi-box-seam-fill text-warning"></i> Pencatatan barang masuk dan keluar.</li>
                                <li><i class="bi bi-tags-fill text-warning"></i> Manajemen kategori barang.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="bi bi-bell-fill text-danger"></i> Peringatan stok minimum.</li>
                                <li><i class="bi bi-bar-chart-line-fill text-success"></i> Dashboard statistik stok barang.</li>
                            </ul>
                        </div>
                    </div>

                    @if(Auth::user()->role == 0)
                    <div class="text-center mt-4">
                        <a href="{{ route('backend.produk.index') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-rocket-fill"></i> Mulai Sekarang!
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
