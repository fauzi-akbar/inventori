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
    <title>Inventory CV Global</title>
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
                <!-- Login Form -->
                <div id="loginform">
                    <div class="text-center mb-4">
                        <img src="{{ asset('backend/image/logo upi hitam-01.png') }}" alt="logo" width="200px" class="mb-3"/>
                        <h3 class="text-primary">Selamat Datang Kembali</h3>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>{{ session('error') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form class="form-horizontal mt-4" id="loginform" action="{{ route('backend.login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="ti-user"></i></span>
                                <input type="text" name="email" class="form-control" placeholder="Email" />
                            </div>
                            @error('email')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-warning text-white"><i class="ti-pencil"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" />
                            </div>
                            @error('password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-primary" id="to-recover" type="button">Lupa Password?</button>
                            <button class="btn btn-success" type="submit">Masuk</button>
                        </div>
                    </form>
                </div>
                <div class="text-center my-3">
                    <a href="{{ route('login.google') }}" class="btn btn-danger w-100">
                        <i class="fab fa-google me-2"></i> Masuk dengan Google
                    </a>
                </div>

                <!-- Recover Form -->
                <div id="recoverform" style="display: none;">
                    <div class="text-center mb-3">
                        <h4 class="text-secondary">Pulihkan Kata Sandi</h4>
                        <p class="text-muted">Masukkan email Anda di bawah ini untuk mengatur ulang kata sandi Anda.</p>
                    </div>
                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white"><i class="ti-email"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required />
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a class="btn btn-secondary" href="#" id="to-login">Kembali ke Login</a>
                            <button class="btn btn-primary" type="submit">Pulihkan</button>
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

            $('#to-recover').on("click", function() {
                $("#loginform").slideUp();
                $("#recoverform").fadeIn();
            });

            $('#to-login').on("click", function() {
                $("#recoverform").slideUp();
                $("#loginform").fadeIn();
            });
        });
    </script>
</body>

</html>
