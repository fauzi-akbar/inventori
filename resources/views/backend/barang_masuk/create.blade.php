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

                    {{-- Penginput --}}
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Nama Penginput</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->nama }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control" value="{{ Auth::user()->alamat }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" id="no_telp" class="form-control" value="{{ Auth::user()->hp }}" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Tabel Dinamis --}}
                    <table class="table table-bordered" id="produkTable">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga Satuan (Rp)</th>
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
                                            <option value="{{ $item->id }}" data-harga="{{ $item->harga }}">{{ $item->nama_produk }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="harga_satuan[]" class="form-control harga-satuan" required min="0"></td>
                                <td><input type="number" name="jumlah[]" class="form-control jumlah" min="1" oninput="hitungTotal(this)"></td>
                                <td><input type="number" name="total_harga[]" class="form-control total-harga" readonly></td>
                                <td><button type="button" class="btn btn-danger" onclick="hapusBaris(this)">Hapus</button></td>
                            </tr>
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-success mb-3" onclick="tambahBaris()">+ Tambah Produk</button>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
                    </div>

                    {{-- Info Pemasok --}}
                    @if(Auth::user()->role == 3)
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> Permintaan Anda akan ditinjau oleh Admin sebelum disetujui.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript --}}
<script>
function updateHarga(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const harga = selectedOption.getAttribute('data-harga') || 0;

    const row = selectElement.closest('tr');
    row.querySelector('.harga-satuan').value = harga;
    hitungTotal(row.querySelector('.jumlah'));
}

function hitungTotal(jumlahInput) {
    const row = jumlahInput.closest('tr');
    const harga = parseInt(row.querySelector('.harga-satuan').value) || 0;
    const jumlah = parseInt(jumlahInput.value) || 0;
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
