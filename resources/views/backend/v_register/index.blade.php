<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="WP2"/>
    <meta name="author" content="Lutfi Amarullah"/>
    <meta name="description" content="Project Inventory Stok Barang Mata Kuliah Web Programming UBSI">
    <meta name="robots" content="noindex,nofollow" />
    <title>Inventory CV Global - Registrasi</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/logo GST52_page-0001.jpg') }}" />
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">
</head>

<body>
    <style>
        .auth-wrapper {
            background-image: url('{{ asset('backend/image/inventory-background.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        .auth-box {
            backdrop-filter: blur(20px);
            background-color: rgba(255, 255, 255, 0.8);
        }
    </style>
    <div class="main-wrapper">
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>
        <div class="auth-wrapper d-flex justify-content-center align-items-center bg-gradient-primary" style="min-height: 100vh;">
            <div class="auth-box bg-white rounded shadow-lg p-4">
                <!-- Registration Form -->
                <div id="registerform">
                    <div class="text-center mb-4">
                        <img src="{{ asset('backend/image/logo upi hitam-01.png') }}" alt="logo" width="200px" class="mb-3"/>
                        <h3 class="text-primary">Buat Akun Baru</h3>
                    </div>

                    @if(session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="form-horizontal mt-4" id="registerform" action="{{ route('backend.register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white"><i class="ti-user"></i></span>
                                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required />
                            </div>
                            @error('nama')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="ti-email"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Email" required />
                            </div>
                            @error('email')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-warning text-white"><i class="ti-pencil"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" required />
                            </div>
                            @error('password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-info text-white"><i class="ti-lock"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required />
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a class="btn btn-secondary" href="{{ route('backend.login') }}">Sudah Punya Akun?</a>
                            <button class="btn btn-primary" type="submit">Daftar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('backend/matrix-admin/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/matrix-admin/assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(".preloader").fadeOut();
        });
    </script>
</body>

</html>
