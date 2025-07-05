@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <h3 class="text-primary mb-3">Detail PO: {{ $kode_po }}</h3>

                <p><strong>Admin:</strong> {{ $poItems->first()->user->nama ?? '-' }}</p>
                <p><strong>Tanggal Dibuat:</strong> {{ $poItems->first()->created_at->format('d-m-Y') }}</p>
                <p><strong>Catatan:</strong> {{ $poItems->first()->catatan ?? '-' }}</p>

                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal Kirim</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($poItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->produk->nama_produk }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>
                                    @if($item->status == 'dikirim')
                                        <span class="badge bg-success">Dikirim</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_kirim ? \Carbon\Carbon::parse($item->tanggal_kirim)->format('d-m-Y') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <a href="{{ route('po.index') }}" class="btn btn-secondary mt-3">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
