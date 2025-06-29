@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Card Form -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit Barang Masuk</h4>
            </div>
            <div class="card-body">
                <!-- Form untuk edit data -->
                <form action="{{ route('barang-masuk.update', $barangMasuk->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Pilih Produk -->
                    <div class="form-group mb-3">
                        <label for="produk_id" class="form-label">Produk</label>
                        <select name="produk_id" id="produk_id" class="form-control @error('produk_id') is-invalid @enderror">
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach ($produk as $item)
                                <option value="{{ $item->id }}" {{ $barangMasuk->produk_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                        @error('produk_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Input Jumlah -->
                    <div class="form-group mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" 
                               value="{{ old('jumlah', $barangMasuk->jumlah) }}" min="1">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Input Keterangan -->
                    <div class="form-group mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $barangMasuk->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol Submit dan Kembali -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
                <!-- End Form -->
            </div>
        </div>
        <!-- End Card -->
    </div>
</div>
@endsection
