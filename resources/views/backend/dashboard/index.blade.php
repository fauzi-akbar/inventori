@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h2 class="card-title text-center mb-0">Statistik Stok Barang</h2>
            </div>

            <!-- FILTER BULAN & TAHUN -->
            <form method="GET" class="my-3 d-flex flex-wrap gap-2 justify-content-center">
                <select name="bulan" class="form-select w-auto">
                    @foreach(range(1, 12) as $b)
                        <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>

                <select name="tahun" class="form-select w-auto">
                    @for($y = now()->year; $y >= 2022; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill"></i> Tampilkan
                </button>
               
            </form>

            <div class="text-center mb-3">
                <h6>Menampilkan data untuk bulan <strong>{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}</strong> tahun <strong>{{ $tahun }}</strong></h6>
            </div>

            <div class="card-body">
                <!-- Statistik -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="alert alert-info">
                            <h4>Total Barang Masuk</h4>
                            <p>{{ $totalBarangMasuk }} item</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-warning">
                            <h4>Total Barang Keluar</h4>
                            <p>{{ $totalBarangKeluar }} item</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-success">
                            <h4>Stok Tersedia</h4>
                            <p>{{ $stokTersedia }} item</p>
                        </div>
                    </div>
                    <!--div class="col-md-3">
                        <div class="alert alert-danger">
                            <h4>Stok Rendah</h4>
                            @if(isset($stokData['values'][3]) && $stokData['values'][3] > 0)
                                <ul class="mb-0">
                                    @foreach ($stokData['lowStockDetails'] ?? [] as $produk)
                                        <li>{{ $produk->nama_produk }} - Stok: {{ $produk->stok }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mb-0">Semua stok mencukupi</p>
                            @endif
                        </div>
                    </div-->
                </div>

                <hr>

                <!-- Grafik -->
                <div class="text-center mb-4">
                    <canvas id="stokChart" width="400" height="200"></canvas>
                </div>

                <!-- Admin hanya: Tombol kelola -->
                @if(Auth::user()->role == 0)
                    <div class="text-center">
                        <a href="{{ route('backend.produk.index') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-box"></i> Kelola Produk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- CHART.JS SCRIPT -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labels = @json($stokData['labels'] ?? []);
        const values = @json($stokData['values'] ?? []);

        const ctx = document.getElementById('stokChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Statistik Stok',
                    data: values,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(255, 99, 132, 0.6)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.dataset.label + ': ' + context.parsed.y + ' item';
                            }
                        }
                    },
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
