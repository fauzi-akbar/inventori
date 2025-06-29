<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Lutfi Amarullah">
    <meta name="description" content="Tutorial Penggunaan Sistem Inventory Barang">
    <title>Tutorial Inventory Barang - CV Global</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/logo GST52_page-0001.jpg') }}">
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        .menu-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgb(255, 255, 255); /* Warna latar belakang Putih */
            padding: 10px 20px; /* Menambahkan sedikit padding kiri-kanan */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Menambahkan bayangan untuk memberikan efek kedalaman */
            position: sticky; /* Agar tetap terlihat saat scroll */
            top: 0;
            z-index: 1000; /* Agar menu bar tetap di atas konten lainnya */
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
            color: #fff; /* Warna teks putih */
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px; /* Menambahkan padding agar terlihat lebih seperti kotak */
            background-color: rgb(99, 149, 237); /* Menambahkan latar belakang biru */
            border-radius: 5px; /* Membuat sudut melengkung */
            transition: all 0.3s ease; /* Transisi untuk efek hover */
        }

        .menu-bar ul li a:hover {
            color: #fff; /* Warna teks tetap putih */
            background-color:rgb(55, 0, 255); /* Warna latar belakang biru gelap pada hover */
        }
        section {
            padding: 20px;
            text-align: left;
        }

        footer {
            background-color: #2f3e46;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            font-size: 15px;
        }

        /* Posisi auth-links di sebelah kanan */
        .auth-links {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
        }

        .auth-links a {
            margin-left: 10px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        .auth-links a:hover {
            color: #0056b3;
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
            background-color: #007bff;
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
            background-color: #1abc9c;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        header {
            background: rgb(52, 111, 212);
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: left;
        }    


        .container h1 {
            text-align: center;
            color: rgb(52, 111, 212);
        }

        .tutorial-section {
            margin: 20px 0;
        }

        .tutorial-section h2 {
            margin-bottom: 10px;
            color: rgb(52, 111, 212);
        }

        iframe {
            display: block;
            margin: 0 auto;
            border-radius: 8px;
            border: none;
        }
        a {
            color: #1abc9c;
            text-decoration: none;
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
            <li><a href="{{ route('backend.HalamanTentang.index') }}">TENTANG GST52</a></li>
            <li><a href="{{ route('backend.HalamanLokasi.index') }}">LOKASI PERUSAHAAN</a></li>
            <li><a href="{{ route('backend.HalamanTutorial.index') }}">TUTORIAL PENGGUNAAN</a></li>
            <li><a href="{{ route('backend.DetailProduk.index') }}">DETAIL PRODUK</a></li>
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
        <a href="https://www.instagram.com/gst52_official/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://www.youtube.com/channel/UC5f8RVoGvqNCjGCIu1_WxAQ?view_as=subscriber" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="https://www.facebook.com/people/gst52_autocare/100064227334229/" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
    </div>

    <!-- Footer -->
    <footer>
        2024 © CV Global Star Teknindo Inventory, All Rights Reserved.
    </footer>
    <!-- Scripts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</body>

</html>
