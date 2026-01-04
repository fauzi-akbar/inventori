<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Lutfi Amarullah">
    <meta name="description" content="Tutorial Penggunaan Sistem Inventory Barang">
    <title>Tutorial Inventory Barang - Telkomsat</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/telkomsatelitindonesia_logo.jpeg') }}">
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        /* ===================== */
        /*     TELKOMSAT THEME   */
        /* ===================== */

        .menu-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ffffff; /* Putih */
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            color: #ffffff; /* Teks putih */
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px;
            background-color: #e60000; /* Merah Telkomsat */
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .menu-bar ul li a:hover {
            background-color: #b30000; /* Merah lebih gelap */
        }

        /* Header */
        header {
            background: #e60000; /* Merah Telkomsat */
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }
        /* ---------------- HEADER AUTH LINK ---------------- */
        .auth-links {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
            background-color: #EEEEEE;
        }

        .auth-links a {
            margin-left: 10px;
            text-decoration: none;
            color: #D50000;
            font-weight: bold;
        }

        .auth-links a:hover {
            color: #9A0000;
        }
        iframe {
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        /* Container */
        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        .container h1,
        .tutorial-section h2 {
            text-align: center;
            color: #e60000; /* Merah Telkomsat */
        }

        /* Body */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0; /* Abu sangat terang */
        }

        /* Links */
        a {
            color: #e60000; /* Merah */
            text-decoration: none;
        }

        a:hover {
            color: #b30000; /* Merah lebih gelap */
}

        /* Auth Links */
        .auth-links a {
            color: #e60000; 
            font-weight: bold;
        }

        .auth-links a:hover {
            color: #b30000;
        }

        /* Floating Icons */
        .floating-icons a {
            width: 50px;
            height: 50px;
            background-color: #e60000; /* Merah */
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            background-color: #b30000; /* Merah gelap */
        }

        /* Footer */
        footer {
            background-color: #333333; /* Abu gelap */
            color: #ffffff;
            padding: 10px 0;
            text-align: center;
            font-size: 15px;
            }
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
            background-color: #D50000; /* Merah */
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
            background-color: #9A0000; /* Merah gelap */
        }    

    </style>
</head>
<body>
    <!-- Header -->
    <!-- Header -->
    <div class="auth-links">
        <a href="{{ route('backend.register') }}" class="btn btn-link">Registrasi</a>
        <a href="{{ route('backend.login') }}" class="btn btn-link">Sudah Memiliki Akun? Masuk</a>
    </div>

    <!-- Menu Bar -->
    <div class="menu-bar">
        <ul>
            <li><a href="{{ route('backend.HalamanDepan.index') }}">BERANDA</a></li>
            <li><a href="{{ route('backend.HalamanTentang.index') }}">TENTANG TELKOMSAT</a></li>
            <li><a href="{{ route('backend.HalamanLokasi.index') }}">LOKASI PERUSAHAAN</a></li>
            <li><a href="{{ route('backend.HalamanTutorial.index') }}">TUTORIAL PENGGUNAAN</a></li>
            <li><a href="{{ route('help.index') }}">BANTUAN</a></li>
        </ul>
    </div>
     <!-- Header -->
     <header>
        <h1>Tutorial Sistem Inventory Barang</h1>
    </header>

    <!-- Content Section -->
    <div class="container">
        <section class="tutorial-section">
            <h2>Pengenalan Sistem Inventory</h2>
            <p>
                Sistem inventory barang ini dirancang untuk membantu perusahaan mengelola stok barang masuk dan keluar
                dengan lebih efektif. Dalam tutorial ini, Anda akan mempelajari cara menggunakan fitur-fitur utama seperti:
            </p>
            <ul>
                <li>Menambahkan data barang baru</li>
                <li>Melakukan pencatatan barang masuk</li>
                <li>Melakukan pencatatan barang keluar</li>
                <li>Mengelola laporan stok</li>
            </ul>
        </section>

        <section class="tutorial-section">
            <h2>Video Tutorial</h2>
            <p>
                Berikut adalah video panduan yang menjelaskan cara menggunakan sistem inventory barang:
            </p>
            <iframe width="560" height="315" src="https://www.youtube.com/embed/26WLzjrfoqc?si=cyie0wc_2U6k1uCS" 
            title="Tutorial Sistem Inventory Barang" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
            </iframe>
        </section>
        <br>
        <section class="tutorial-section">
            <h2>Tahapan Penggunaan</h2>
            <p>Berikut adalah langkah-langkah penggunaan sistem:</p>
            <ol>
                <li>Login ke sistem menggunakan akun Anda.</li>
                <li>Pilih menu <strong>Manajemen Stok Barang</strong> untuk menambah atau mengelola data barang.</li>
                <li>Pilih menu <strong>Transaksi Barang</strong> untuk mencatat barang masuk atau keluar.</li>
                <li>Pilih menu <strong>Laporan</strong> untuk melihat rekap data stok barang.</li>
            </ol>
            <p>
                Untuk panduan lebih lanjut, silakan kunjungi halaman bantuan kami di <a href="{{ route('help.index')}}">Bantuan</a>.
            </p>
        </section>
    </div>

    <!-- Floating Icons -->
    <div class="floating-icons">
        <a href="https://www.instagram.com/telkomsat?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com/@officialtelkomsat?si=mfFNPCtzBf3Y6r9g" target="_blank"><i class="fab fa-youtube"></i></a>
        <a href="https://web.facebook.com/pttelkomsatelitindonesia/?locale=id_ID&_rdc=1&_rdr#" target="_blank"><i class="fab fa-facebook"></i></a>
    </div>

    <!-- Footer -->
    <footer>
        2025 © PT Telkom Satelit Indonesia, All Rights Reserved.
    </footer>
    <!-- Scripts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</body>

</html>
