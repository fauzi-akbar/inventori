@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <h2 class="text-center mb-0">{{ $judul }}</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('keluar-barang.store') }}" method="POST">
                    @csrf

                    {{-- Nama Pengaju --}}
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Nama</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->nama }}" readonly>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" required>
                    </div>

                    {{-- Produk --}}
                    <div class="mb-3">
                        <label for="produk_id" class="form-label">Pilih Produk</label>
                        <select name="produk_id" id="produk_id" class="form-control" required onchange="updateHarga()">
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach ($produk as $item)
                                <option value="{{ $item->id }}" data-harga="{{ $item->harga_jual }}" data-stok="{{ $item->stok }}">
                                    {{ $item->nama_produk }} (Stok: {{ $item->stok }}) - Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Harga Jual --}}
                    <div class="mb-3">
                        <label for="harga_satuan" class="form-label">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" id="harga_satuan" class="form-control" readonly>
                    </div>

                    {{-- Jumlah --}}
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Keluar</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" placeholder="Masukkan jumlah barang keluar" required oninput="hitungTotal()">
                        <small id="stok-info" class="text-muted"></small>
                    </div>

                    {{-- Total Harga --}}
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                        <input type="number" name="total_harga" id="total_harga" class="form-control" readonly>
                    </div>

                    {{-- Tanggal Keluar --}}
                    <div class="mb-3">
                        <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Keterangan --}}
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan tambahan (opsional)"></textarea>
                    </div>

                    {{-- Info untuk Customer --}}
                    @if(Auth::user()->role == 2)
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Permintaan Anda akan ditinjau terlebih dahulu oleh Admin sebelum dikonfirmasi.
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('keluar-barang.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-arrow-circle-up"></i> Ajukan Permintaan
                        </button>
                    </div>

                    {{-- Hidden User ID --}}
                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script Perhitungan --}}
<script>
    function updateHarga() {
        const select = document.getElementById('produk_id');
        const selected = select.options[select.selectedIndex];
        const harga = selected.getAttribute('data-harga');
        const stok = selected.getAttribute('data-stok');

        document.getElementById('harga_satuan').value = harga;
        document.getElementById('stok-info').textContent = "Stok tersedia: " + stok + " unit";
        hitungTotal();
    }

    function hitungTotal() {
        const harga = parseInt(document.getElementById('harga_satuan').value || 0);
        const jumlah = parseInt(document.getElementById('jumlah').value || 0);
        const total = harga * jumlah;
        document.getElementById('total_harga').value = total;
    }
</script>
@endsection
