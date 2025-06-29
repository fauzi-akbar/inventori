@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="text-center mb-0">{{ $judul }}</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('barang-masuk.store') }}" method="POST">
                    @csrf
                    {{-- Nama Penginput --}}
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Nama Penginput</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->nama }}" readonly>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Masukkan alamat penginput" required>
                    </div>

                    {{-- No. Telepon --}}
                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" id="no_telp" class="form-control" placeholder="Masukkan nomor telepon penginput" required>
                    </div>

                    {{-- Pilih Produk --}}
                    <div class="mb-3">
                        <label for="produk_id" class="form-label">Pilih Produk</label>
                        <select name="produk_id" id="produk_id" class="form-control" required onchange="updateHarga()">
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach ($produk as $item)
                                <option value="{{ $item->id }}" data-harga="{{ $item->harga }}">{{ $item->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Harga Satuan --}}
                    <div class="mb-3">
                        <label for="harga_satuan" class="form-label">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" readonly>
                    </div>

                    {{-- Jumlah --}}
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" placeholder="Masukkan jumlah barang masuk" required min="1" oninput="hitungTotal()">
                    </div>

                    {{-- Total Harga --}}
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                        <input type="number" name="total_harga" id="total_harga" class="form-control" readonly>
                    </div>

                    {{-- Tanggal Masuk --}}
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Keterangan --}}
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan tambahan (opsional)"></textarea>
                    </div>

                    {{-- Info untuk Pemasok --}}
                    @if(Auth::user()->role == 3)
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Permintaan Anda akan ditinjau terlebih dahulu oleh Admin sebelum disetujui.
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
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
        document.getElementById('harga_satuan').value = harga;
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
