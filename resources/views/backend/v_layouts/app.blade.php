<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="WP2"/>
    <meta name="author" content="Lutfi Amarullah"/>
    <meta name="description" content="Project Inventory Stok Barang Mata Kuliah Web Programming UBSI">
    <meta name="robots" content="noindex,nofollow" />
    <title>Inventory Telkomsat</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/telkomsatelitindonesia_logo.jpeg') }}" />
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('backend/matrix-admin/assets/extra-libs/multicheck/multicheck.css')}}">
    <link href="{{asset('backend/matrix-admin/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css')}}" rel="stylesheet">
    <link href="{{asset('backend/matrix-admin/dist/css/style.min.css')}}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.4.0/Chart.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Tambahkan ini sebelum tag </body> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
<style>
:root {
    --primary-color: #c62828;      /* Merah utama */
    --accent-color: #ff5252;       /* Merah muda / highlight */
    --neutral-bg: #f4f4f4;         /* Abu-abu sangat terang */
    --gray-dark: #767676;          /* Abu-abu gelap */
    --primary-white: #ffffff;
    --light-border: #e0e0e0;       /* Abu-abu border */
}

/* Header */
.topbar, .navbar-header, .navbar {
    background: linear-gradient(90deg, var(--primary-color), #9b1b1b);
    color: var(--primary-white) !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Sidebar */
.left-sidebar {
    background: var(--primary-color);
    color: var(--primary-white);
}

.sidebar-nav .sidebar-item a {
    color: var(--primary-white);
    border-radius: 6px;
    transition: background 0.2s;
}

.sidebar-nav .sidebar-item a.active,
.sidebar-nav .sidebar-item a:hover {
    background: var(--accent-color);
    color: var(--primary-white);
}

/* Background halaman */
.page-wrapper, .container-fluid {
    background: var(--neutral-bg);
    min-height: 100vh;
}

/* Card & Komponen */
.card, .panel, .box {
    background: var(--primary-white);
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    border: 1px solid var(--light-border);
}

/* Tombol utama */
.btn-primary, .waves-effect {
    background: linear-gradient(90deg, var(--primary-color), #e53935);
    border: none;
    color: var(--primary-white) !important;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    transition: background 0.2s;
}

.btn-primary:hover, .waves-effect:hover {
    background: var(--accent-color);
    color: #fff !important;
}

/* Breadcrumb, header tabel */
.breadcrumb, .table thead, .dropdown-menu {
    background: var(--primary-color);
    color: var(--primary-white);
}

/* Profil user */
.pro-pic img {
    border: 2px solid var(--accent-color);
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 8px;
}

/* Ikon Cart */
.cart-icon, .cart-box, .mdi-cart, .bi-cart, .fa-cart {
    color: var(--primary-color) !important;
    background: #fff;
    border-radius: 50%;
    padding: 8px 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    font-size: 1.5rem;
    border: 2px solid var(--primary-color);
    transition: background 0.2s, color 0.2s;
}

.cart-icon:hover, .cart-box:hover, .mdi-cart:hover, .bi-cart:hover, .fa-cart:hover {
    background: var(--accent-color);
    color: #fff !important;
    border-color: var(--accent-color);
}
</style>


</head>

    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="index.html">
                        <!-- Logo icon -->
                        <b class="logo-icon p-l-10">
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="{{ asset('backend/image/telkom1.jpg')}}" alt="homepage" class="light-logo" />
                           
                        </b>
                        <!--End Logo icon -->
                         <!-- Logo text -->
                        <span class="logo-text">
                             <!-- dark Logo text -->
                             <img src="{{ asset('backend/image/logo2 - copy.png')}}" alt="homepage" class="light-logo" />
                            
                        </span>
                        <!-- Logo icon -->
                        <!-- <b class="logo-icon"> -->
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <!-- <img src="assets/images/logo-text.png" alt="homepage" class="light-logo" /> -->
                            
                        <!-- </b> -->
                        <!--End Logo icon -->
                    </a>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Toggle which is visible on mobile only -->
                    <!-- ============================================================== -->
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-left">
                        <li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a></li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
   @php
    use App\Models\BarangMasuk;
    use App\Models\KeluarBarang;
    use App\Models\PurchaseOrder;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $notifBarangMasuk = collect();
    $notifBarangKeluar = collect();
    $notifPOBaru = collect();
    $totalNotif = 0;

    if ($user && $user->role == 0) {
        $notifBarangMasuk = BarangMasuk::with('produk')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $notifBarangKeluar = KeluarBarang::with('produk')
            ->where('status', 'diproses')
            ->latest()
            ->get();

        $totalNotif = $notifBarangMasuk->count() + $notifBarangKeluar->count();
    }
    if ($user && $user->role == 3) { // 3 = pemasok
    $notifPOBaru = PurchaseOrder::with('produk')
        ->where('status', 'menunggu')
        ->latest()
        ->get();
    $totalNotif += $notifPOBaru->count();
    }
@endphp

<ul class="navbar-nav mr-auto">
    @if(auth()->check() && in_array($user->role, [0, 3]))
        <li class="nav-item dropdown">
            <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#">
                <i class="fas fa-bell fa-lg text-white"></i>
                @if($totalNotif > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $totalNotif }}
                    </span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                {{-- Notifikasi Barang Masuk --}}
                @forelse ($notifBarangMasuk->take(10) as $notif)
                    <li>
                        <a class="dropdown-item small" href="{{ route('barang-masuk.index') }}">
                            <strong>Permintaan Masuk:</strong> {{ $notif->produk->nama_produk }}<br>
                            Jumlah: {{ $notif->jumlah }}<br>
                            <span class="text-muted">{{ $notif->created_at->format('d-m-Y H:i') }}</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @empty
                    <li><span class="dropdown-item small text-muted">Tidak ada permintaan masuk</span></li>
                @endforelse

                {{-- Notifikasi Barang Keluar --}}
                @forelse ($notifBarangKeluar->take(10) as $notif)
                    <li>
                        <a class="dropdown-item small" href="{{ route('keluar-barang.index') }}">
                            <strong>Permintaan Keluar:</strong> {{ $notif->produk->nama_produk }}<br>
                            Jumlah: {{ $notif->jumlah }}<br>
                            <span class="text-muted">{{ $notif->created_at->format('d-m-Y H:i') }}</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                @empty
                    <li><span class="dropdown-item small text-muted">Tidak ada permintaan keluar</span></li>
                @endforelse
                {{-- Notifikasi PO Baru --}}
                @forelse ($notifPOBaru->take(10)->groupBy('kode_po') as $kodePo => $poList)
                    <li>
                        <a class="dropdown-item small" href="{{ route('po.show', $kodePo) }}">
                            <strong>PO Baru:</strong> {{ $kodePo }}<br>
                            Tanggal: {{ $poList->first()->created_at->format('d-m-Y H:i') }}<br>
                            <span class="text-muted">Klik untuk detail</span>
                        </a>
                    </li>
                <li><hr class="dropdown-divider"></li>
                @empty
                    <li><span class="dropdown-item small text-muted">Tidak ada PO baru</span></li>
                @endforelse

                <li class="text-center">
                    <a class="dropdown-item small text-primary" href="{{ route('barang-masuk.index') }}">
                        Lihat Semua Permohonan Masuk
                    </a>
                    <a class="dropdown-item small text-primary" href="{{ route('keluar-barang.index') }}">
                        Lihat Semua Permohonan Keluar
                    </a>
                </li>
            </ul>
        </li>
    @endif
</ul>

<ul class="navbar-nav float-right ms-auto">
    {{-- Profile User --}}
       <ul class="navbar-nav float-left mr-auto"></ul>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            @if(Auth::check())
                            <img src="{{ asset('storage/img-user/' . (optional(Auth::user())->foto ?? 'img-default.jpg')) }}" alt="user" class="rounded-circle" width="31">
                            @else
                                <img src="{{ asset('storage/img-user/img-default.jpg')}}" alt="user" class="rounded-circle" width="31"></a>
                            @endif
                            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                                <a class="dropdown-item" href="{{ route('backend.user.edit', Auth::user()->id) }}"><i class="ti-user m-r-5 m-l-5"></i>Profil Saya</a>
                                <a class="dropdown-item" href=""onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off m-r-5 m-l-5"></i>Keluar</a>
                                <div class="dropdown-divider">

                            </div>
                        </li>

                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="p-t-30">
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('backend.beranda') }}" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Beranda</span></a></li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('backend.dashboard.index') }}" aria-expanded="false"><i class="mdi mdi-chart-bar"></i><span class="hide-menu">Statistik Stok</span></a></li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('backend.user.index')}}" aria-expanded="false"><i class="mdi mdi-account"></i><span class="hide-menu">Pengguna</span></a></li>
                        <!--li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"href="{{ route('backend.customer.index') }}" aria-expanded="false"><i class="mdi mdi-account-multiple"></i><span class="hide-menu">Customer</span></a></li-->
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('backend.kategori.index') }}" aria-expanded="false"><i class="mdi mdi-apps"></i><span class="hide-menu">Data Kategori </span></a>
                        <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-swap-horizontal"></i><span class="hide-menu">Transaksi Barang</span></a> 
                            <ul aria-expanded="false" class="collapse  first-level"> 
                                <li class="sidebar-item"><a href="{{ route('backend.produk.index') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Manajemen Stok Barang  </span></a>
                                </li>
                                <li class="sidebar-item"><a href="{{ route('barang-masuk.index') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu">  Barang Masuk </span></a>
                                <li class="sidebar-item"><a href="{{ route('keluar-barang.index') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu">  Barang Keluar </span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('po.index') }}" aria-expanded="false"><i class="mdi mdi-apps"></i><span class="hide-menu">Purchase Order </span></a>
                        </li>
                        @if(Auth::user()->role == 0 || Auth::user()->role == 1) <!-- Hanya Admin dan Super Admin yang dapat melihat menu ini -->
                        <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-receipt"></i><span class="hide-menu">Laporan </span></a> 
                            <ul aria-expanded="false" class="collapse  first-level"> 
                                <li class="sidebar-item"><a href="{{ route('backend.laporan.formuser') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Pengguna </span></a></li> 
                                <li class="sidebar-item"><a href="{{ route('backend.laporan.formproduk') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Update Barang </span></a></li> 
                                <li class="sidebar-item"><a href="{{ route('barang-masuk.form') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Barang Masuk </span></a></li> 
                                <li class="sidebar-item"><a href="{{ route('backend.laporan.formkeluar') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Barang Keluar </span></a></li>  
                            </ul>
                        @endif       
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('backend.login')}}" aria-expanded="false"><i class="mdi mdi-logout"></i><span class="hide-menu">Keluar</span></a>    
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <h4 class="page-title">Tables</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Library</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                @yield('content')
                <!-- @yieldakhir -->

                
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center py-3 mt-auto">
            2025 © PT Telkom Satelit Indonesia Inventory, All Rights Reserved. <a href="https://www.instagram.com/telkomsat?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">Telkomsat</a>.
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('backend/matrix-admin/assets/libs/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('backend/matrix-admin/assets/libs/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/libs/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('backend/matrix-admin/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')}}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('backend/matrix-admin/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('backend/matrix-admin/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('backend/matrix-admin/dist/js/custom.min.js')}}"></script>
    <!-- this page js -->
    <script src="{{ asset('backend/matrix-admin/assets/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/sweetalert/sweetalert2.all.min.js') }}"></script> 
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#zero_config').DataTable();
    </script>

    
    <form id="keluar-app" action="{{ route('backend.logout')}}" method="POST" class="d-none">
        @csrf
    </form>

    @if (session('success'))
        <script>
            swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: " {{ session('success') }}"
            })
        </script>
    @endif

    <script type="text/javascript">
        //Konfirmasi delete
        $('.show_confirm').click(function (event) {
            var form = $(this).closest("form");
            var konfdelete = $(this).data("konf-delete");
            event.preventDefault();
            swal.fire({
                title: 'KONFIRMASI HAPUS DATA?',
                html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confimButtonText: 'Ya, dihapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    swal.fire('Terhapus!', 'Data Berhasil dihapus.', 'success')
                        .then(() => {
                            form.submit();
                        });
                }
            });
        });
    </script>
    <script>
        function previewfoto() {
            const foto = document.querySelector('input[name="foto"]');
            const fotoPreview = document.querySelector('.foto-preview');
            fotoPreview.style.display = 'block';
            const fotoReader = new FileReader();
            fotoReader.readAsDataURL(foto.file[0]);
            fotoReader.onload = function(fotoEvent) {
                fotoPreview.src = fotoEvent.target.result;
                fotoPreview.style.width = '100%' ;
            }
        }
    </script>
    
    <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script> 
    <script> 
        ClassicEditor 
            .create(document.querySelector('#ckeditor')) 
            .catch(error => { 
                console.error(error); 
            }); 
    </script>
    @stack('scripts')
</body>

</html>