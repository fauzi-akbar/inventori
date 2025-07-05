@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <h2 class="text-center text-primary">{{ $judul }}</h2>
                @if(auth()->user()->role == 0)
                <a href="{{ route('po.create') }}" class="btn btn-primary shadow-sm mb-3">
                    <i class="fas fa-plus"></i> Tambah Purchase Order
                </a>
                @endif
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal Kirim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($poList as $kode => $list)
                                <tr class="table-secondary">
                                    <td colspan="7">
                                        <strong>Kode PO:</strong> {{ $kode }} |
                                        <strong>Admin:</strong> {{ $list->first()->user->nama ?? '-' }} |
                                        <strong>Tanggal PO:</strong> {{ $list->first()->created_at->format('d-m-Y') }}
                                    </td>
                                </tr>

                                @foreach ($list as $index => $item)
                                    <tr>
                                        <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                        <td>{{ $item->produk->nama_produk }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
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
                                <tr class="table-secondary">
                            <td colspan="7">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                        <strong>Kode PO:</strong> {{ $kode }} |
                                        <strong>Admin:</strong> {{ $list->first()->user->nama ?? '-' }} |
                                        <strong>Tanggal PO:</strong> {{ $list->first()->created_at->format('d-m-Y') }}
                                    </div>
                                <div>
                                    <a href="{{ route('po.show', $kode) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data PO.</td>
                                </tr>
                            @endforelse
                            @if(auth()->user()->role == 3)
                                <!-- hanya bisa lihat -->
                            @else
                            <!-- admin bisa tambah/edit -->
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection