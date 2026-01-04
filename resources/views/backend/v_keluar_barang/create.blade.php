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

                    {{-- User Info --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Pengaju</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->nama ?? '' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ Auth::user()->alamat ?? '' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" value="{{ Auth::user()->hp ?? '' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Tabel Produk Dinamis --}}
                    <table class="table table-bordered" id="produkTable">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga (Rp)</th>
                                <th>Jumlah</th>
                                <th>Total Harga (Rp)</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produkBody">
                            <tr>
                                <td>
                                    <select name="produk_id[]" class="form-control produk-select" onchange="updateHarga(this)">
                                        <option value="" disabled selected>-- Pilih Produk --</option>
                                        @foreach ($produk as $item)
                                            <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}">
                                                {{ $item->nama_produk }} (Stok: {{ $item->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="harga_satuan[]" class="form-control harga-satuan" readonly></td>
                                <td><input type="number" name="jumlah[]" class="form-control jumlah" min="1" oninput="hitungTotal(this)"></td>
                                <td><input type="number" name="total_harga[]" class="form-control total-harga" readonly></td>
                                <td><button type="button" class="btn btn-danger" onclick="hapusBaris(this)">Hapus</button></td>
                            </tr>
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-success mb-3" onclick="tambahBaris()">+ Tambah Produk</button>

                    {{-- Keterangan --}}
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan (opsional)"></textarea>
                    </div>

                    @if(Auth::check() && Auth::user()->role == 2)
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Permintaan Anda akan ditinjau oleh Admin sebelum dikonfirmasi.
                        </div>
                    @endif

                    {{-- Aksi --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('keluar-barang.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-arrow-circle-up"></i> Ajukan Permintaan
                        </button>
                    </div>

                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript --}}
<script>
function updateHarga(selectElement) {
    const selected = selectElement.options[selectElement.selectedIndex];
    const harga = selected.getAttribute('data-harga') || 0;
    const row = selectElement.closest('tr');
    row.querySelector('.harga-satuan').value = harga;
    hitungTotal(row.querySelector('.jumlah'));
}

function hitungTotal(jumlahInput) {
    const row = jumlahInput.closest('tr');
    const harga = parseInt(row.querySelector('.harga-satuan').value || 0);
    const jumlah = parseInt(jumlahInput.value || 0);
    row.querySelector('.total-harga').value = harga * jumlah;
}

function tambahBaris() {
    const tableBody = document.getElementById('produkBody');
    const newRow = tableBody.rows[0].cloneNode(true);
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('select').selectedIndex = 0;
    tableBody.appendChild(newRow);
}

function hapusBaris(button) {
    const tableBody = document.getElementById('produkBody');
    if (tableBody.rows.length > 1) {
        button.closest('tr').remove();
    } else {
        alert('Minimal satu produk harus diisi.');
    }
}
</script>
@endsection
