@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ $judul }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('po.store') }}" method="POST" id="formPO">
                    @csrf

                    <div id="produk-wrapper">
                        {{-- Baris Produk Pertama --}}
                        <div class="row mb-3 produk-group">
                            <div class="col-md-6">
                                <label class="form-label">Produk</label>
                                <select name="produk_id[]" class="form-select" required>
                                    <option value="">-- Pilih Produk --</option>
                                    @forelse ($produkList as $produk)
                                        <option value="{{ $produk->id }}">{{ $produk->nama_produk }} (Stok: {{ $produk->stok }})</option>
                                    @empty
                                        <option value="">Tidak ada produk tersedia</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control" required min="1" placeholder="Jumlah">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger remove-row">Hapus</button>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Tambah Produk --}}
                    @if (!$produkList->isEmpty())
                        <button type="button" class="btn btn-sm btn-secondary mb-3" id="addRow">+ Tambah Produk</button>
                    @endif

                    {{-- Tanggal Kebutuhan --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kebutuhan</label>
                        <input type="date" name="tanggal_kebutuhan" class="form-control" value="{{ \Carbon\Carbon::now()->addDays(3)->format('Y-m-d') }}">
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Harap diproses cepat atau packing khusus."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitBtn" {{ $produkList->isEmpty() ? 'disabled' : '' }}>
                        Simpan Purchase Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Script Dinamis --}}
@push('scripts')
<script>
    document.getElementById('addRow')?.addEventListener('click', function () {
        const wrapper = document.getElementById('produk-wrapper');
        const newRow = wrapper.querySelector('.produk-group').cloneNode(true);

        // Reset input/select
        newRow.querySelectorAll('select, input').forEach(function(el) {
            el.value = '';
        });

        wrapper.appendChild(newRow);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            const rows = document.querySelectorAll('.produk-group');
            if (rows.length > 1) {
                e.target.closest('.produk-group').remove();
            }
        }
    });

    document.getElementById('formPO').addEventListener('submit', function () {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Menyimpan...';
    });
</script>
@endpush
