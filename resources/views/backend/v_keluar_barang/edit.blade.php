@extends('backend.v_layouts.app')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Keluar Barang</h4>
            </div>
            <form action="{{ route('keluar-barang.update', $keluar_barang->id) }}" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="card-body">

                    <div class="form-group">
                        <label for="produk_id">Produk</label>
                        <select name="produk_id" id="produk_id" class="form-control @error('product_id') is-invalid @enderror">
                            <option value="">Pilih Produk</option>
                            @foreach($produk as $product)
                                <option value="{{ $product->id }}" {{ $keluar_barang->produk_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                        @error('produk_id')
                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $keluar_barang->jumlah) }}" class="form-control @error('jumlah') is-invalid @enderror" placeholder="Masukkan Jumlah">
                        @error('jumlah')
                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Masukkan Keterangan">{{ old('keterangan', $keluar_barang->keterangan) }}</textarea>
                        @error('keterangan')
                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('keluar-barang.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
