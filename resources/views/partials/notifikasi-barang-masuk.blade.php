@php
    use App\Models\BarangMasuk;
    $user = auth()->user();
    $notifBarangMasuk = collect();

    // ADMIN
    if ($user->role == 0) {
        $notifBarangMasuk = BarangMasuk::with('produk')
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    // PEMASOK
    if ($user->role == 3) {
        $notifBarangMasuk = BarangMasuk::with('produk')
            ->where('status', 'disetujui')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }
@endphp

@if(auth()->check() && in_array(auth()->user()->role, [0, 3]))
<li class="nav-item dropdown">
    <a class="nav-link position-relative" data-bs-toggle="dropdown" role="button" href="#">
        <i class="fas fa-bell fa-lg"></i>
        @if($notifBarangMasuk->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $notifBarangMasuk->count() }}
                <span class="visually-hidden">notifikasi baru</span>
            </span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        @forelse ($notifBarangMasuk->take(5) as $notif)
            <li>
                <a class="dropdown-item small" href="{{ route('barang-masuk.index') }}">
                    @if($user->role == 0)
                        <strong>Permohonan Masuk:</strong> {{ $notif->produk->nama_produk }}
                    @elseif($user->role == 3)
                        <strong>Disetujui:</strong> {{ $notif->produk->nama_produk }}
                    @endif
                    <br>Jumlah: {{ $notif->jumlah }}
                    <br><span class="text-muted">{{ $notif->updated_at->format('d-m-Y H:i') }}</span>
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
        @empty
            <li><span class="dropdown-item text-muted">Tidak ada notifikasi</span></li>
        @endforelse
        <li>
            <a class="dropdown-item text-center text-primary" href="{{ route('barang-masuk.index') }}">
                Lihat semua
            </a>
        </li>
    </ul>
</li>
@endif
