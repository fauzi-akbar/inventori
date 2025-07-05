@extends('backend.v_layouts.app')
@section('content')

<div class="card">
    <div class="card-body">
        <form action="{{ route('backend.user.update', $edit->id)}}" method="post" enctype="multipart/form-data">
            @method('put')
            @csrf

            <div class="row">
                <!-- Kolom Foto -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Foto</label>
                        @if($edit->foto)
                            <img src="{{ asset('storage/img-user/' . $edit->foto) }}" class="foto-preview mb-3" width="100%">
                        @else
                            <img src="{{ asset('storage/img-user/img-default.jpg') }}" class="foto-preview mb-3" width="100%">
                        @endif

                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()">
                        @error('foto')
                            <div class="invalid-feedback alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Kolom Informasi -->
                <div class="col-md-8">
                    <!-- Hak Akses -->
                    <div class="form-group">
                        <label>Hak Akses</label>
                        @if(Auth::user()->role == 0)
                            <select name="role" class="form-control @error('role') is-invalid @enderror">
                                <option value="" {{ old('role', $edit->role) == '' ? 'selected' : '' }}>-Pilih Hak Akses-</option>
                                <option value="1" {{ old('role', $edit->role) == '1' ? 'selected' : '' }}>Super Admin</option>
                                <option value="0" {{ old('role', $edit->role) == '0' ? 'selected' : '' }}>Admin</option>
                                <option value="2" {{ old('role', $edit->role) == '2' ? 'selected' : '' }}>Customer</option>
                                <option value="3" {{ old('role', $edit->role) == '3' ? 'selected' : '' }}>Pemasok</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback alert-danger">{{ $message }}</div>
                            @enderror
                        @else
                            <input type="text" class="form-control" 
                                   value="{{ ['Admin','Super Admin','Customer','Pemasok'][$edit->role] ?? 'Tidak Dikenal' }}" readonly>
                            <input type="hidden" name="role" value="{{ $edit->role }}">
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label>Status</label>
                        @if(Auth::user()->role == 0)
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback alert-danger">{{ $message }}</div>
                            @enderror
                        @else
                            <input type="text" class="form-control" value="{{ $edit->status == 1 ? 'Aktif' : 'Tidak Aktif' }}" readonly>
                            <input type="hidden" name="status" value="{{ $edit->status }}">
                        @endif
                    </div>

                    <!-- Nama -->
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $edit->nama) }}" 
                               class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan Nama">
                        @error('nama')
                            <div class="invalid-feedback alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $edit->email) }}" 
                               class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                        @error('email')
                            <div class="invalid-feedback alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- HP -->
                    <div class="form-group">
                        <label>HP</label>
                        <input type="text" name="hp" value="{{ old('hp', $edit->hp) }}" 
                               class="form-control @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP" 
                               onkeypress="return hanyaAngka(event)">
                        @error('hp')
                            <div class="invalid-feedback alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Alamat -->
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $edit->alamat) }}" 
                               class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan Alamat">
                        @error('alamat')
                            <div class="invalid-feedback alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="row mt-3">
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('backend.user.index') }}">
                        <button type="button" class="btn btn-secondary">Kembali</button>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
