<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="WP2">
    <meta name="author" content="Lutfi Amarullah">
    <meta name="description" content="Project Inventory Stok Barang Mata Kuliah Web Programming UBSI">
    <meta name="robots" content="noindex,nofollow">
    <title>Halaman Utama - Inventory Telkomsat</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/telkomsatelitindonesia_logo.jpeg') }}">
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">

    <style>
        /* ================================
           MENU BAR – WARNA TELKOMSAT
        ================================= */
        .menu-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #FFFFFF; /* Putih */
            padding: 12px 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .menu-bar ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .menu-bar ul li {
            margin: 0 3px;
        }

        .menu-bar ul li a {
            text-decoration: none;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: bold;
            padding: 10px 18px;
            background-color: #E60000; /* Merah Telkomsat */
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .menu-bar ul li a:hover {
            background-color: #B00000; /* Merah gelap */
            color: #FFF;
        }

        /* ================================
           AUTH LINKS (LOGIN / REGISTER)
        ================================= */
        .auth-links {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
        }

        .auth-links a {
            margin-left: 12px;
            text-decoration: none;
            color: #E60000; /* Merah */
            font-weight: bold;
        }

        .auth-links a:hover {
            color: #B00000;
        }

        /* ================================
           SECTION
        ================================= */
        section {
            padding: 25px;
            text-align: center;
        }

        /* ================================
           FLOATING ICONS - MERAH
        ================================= */
        .floating-icons {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .floating-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 50px;
            height: 50px;
            background-color: #E60000; /* Merah */
            color: #FFFFFF;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0,0,0,0.4);
            background-color: #B00000;
        }

        /* ================================
           FOOTER – ABU GELAP
        ================================= */
        footer {
            background-color: #2E2E2E; /* Abu gelap */
            color: #FFFFFF;
            padding: 12px 0;
            text-align: center;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="auth-links">
        <a href="{{ route('backend.register') }}" class="btn btn-link">Registrasi</a>
        <a href="{{ route('backend.login') }}" class="btn btn-link">Sudah Memiliki Akun? Masuk</a>
    </div>

    <!-- MENU BAR -->
    <div class="menu-bar">
        <ul>
            <li><a href="{{ route('backend.HalamanDepan.index') }}">BERANDA</a></li>
            <li><a href="{{ route('backend.HalamanTentang.index') }}">TENTANG TELKOMSAT</a></li>
            <li><a href="{{ route('backend.HalamanLokasi.index') }}">LOKASI PERUSAHAAN</a></li>
            <li><a href="{{ route('backend.HalamanTutorial.index') }}">TUTORIAL PENGGUNAAN</a></li>
            <li><a href="{{ route('help.index') }}">BANTUAN</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <section id="BERANDA">
        <h1>Selamat Datang di Sistem Inventory</h1>
        <h2>PT. Telkom Satelit Indonesia</h2>
        <br>
        <p>Kelola stok barang Anda dengan mudah dan efisien.</p>
    </section>

    <div align="center">
        <img src="{{ asset('backend/image/beranda3.jpg') }}" width="100%">
    </div>

    <!-- Floating Icons -->
    <div class="floating-icons">
        <a href="https://www.instagram.com/telkomsat?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com/@officialtelkomsat?si=mfFNPCtzBf3Y6r9g" target="_blank"><i class="fab fa-youtube"></i></a>
        <a href="https://web.facebook.com/pttelkomsatelitindonesia/?locale=id_ID&_rdc=1&_rdr#" target="_blank"><i class="fab fa-facebook"></i></a>
    </div>

    <!-- FOOTER -->
    <footer>
        2025 © PT Telkom Satelit Indonesia, All Rights Reserved.
    </footer>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</body>

</html>
