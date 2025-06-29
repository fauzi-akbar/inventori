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
    <title>Halaman Tentang GST52 - Inventory CV Global</title>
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
        }

        footer {
            background-color: #2f3e46;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            font-size: 15px;
        }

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

        .content-section {
            display: flex;
            align-items: center;
            gap: 20px; /* Jarak antara gambar dan teks */
            margin: 20px 0;
        }

        .content-section img {
            max-width: 40%; /* Ukuran maksimal gambar */
            height: auto;
            border-radius: 8px; /* Memberikan sudut melengkung */
            margin-left: 20px; /* Jarak dari kiri */
        }

        .content-section .text {
            flex: 1; /* Memastikan teks menempati sisa ruang */
            text-align: justify;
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
    </style>
</head>

<body>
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

    <!-- Content Section -->
    <section id="BERANDA">
        
        <div class="content-section">
            <img src="{{ asset('backend/image/inventory-background1.jpg') }}" alt="Background Image">
            <div class="text">
                <h2>Tentang Global Star Teknindo</h2>
                <hr>
                <p>
                    Global Star Teknindo adalah perusahaan pemegang lisensi brand "GST52" yang bergerak dalam pemasaran
                    produk chemical. Produk yang ditawarkan oleh GST52 meliputi pengharum ruangan, bahan-bahan kimia
                    pembersih otomotif dan industri, yang kini sudah menjadi kebutuhan masyarakat luas.
                </p>
                <p>
                    Pada tahun 2003, Global Star Teknindo mulai didirikan. Dengan perkembangan bisnis dan permintaan
                    yang terus meningkat, perusahaan berkembang menjadi PKP. Seiring dengan meningkatnya permintaan
                    aerosol, perusahaan terus melakukan inovasi untuk bersaing di pasar global.
                </p>
                <h3>Visi dan Misi GST52</h3>
                <p><strong>Visi:</strong> Menjadi perusahaan besar yang menjaga kepuasan pelanggan dengan produk lengkap dan
                berkualitas, pengiriman cepat, serta harga yang kompetitif.</p>
                <p><strong>Misi:</strong> Memastikan GST52 beroperasi sesuai standar operasional prosedur yang ditetapkan oleh
                pemerintah dan menjaga kualitas produk secara konsisten.</p>
                <p>
                Informasi terkait produk dan harga, silakan hubungi tim kami:
                <ul>
                    <li>0813-4561-3311</li>
                    <li>0896-9381-1564</li>
                    <li>0856-0949-4243</li>
                    <li>0896-1439-1630</li>
                </ul>
                </p>
            </div>
        </div>
    </section>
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
