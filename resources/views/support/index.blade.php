<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="WP2">
    <meta name="author" content="Lutfi Amarullah">
    <meta name="description" content="Project Inventory Stok Barang Mata Kuliah Web Programming UBSI">
    <meta name="robots" content="noindex,nofollow">
    <title>Bantuan - Inventory CV Global</title>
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
            text-align: center;
        }

        footer {
            background-color:rgb(255, 255, 255);
            color: #fff;
            padding: 10px 0;
            text-align: center;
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
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 30px;
            max-width: 800px;
        }

        h1 {
            font-weight: bold;
            color:rgb(74, 69, 138);
        }

        .card {
            border: none;
            border-radius: 8px;
        }

        .card-title {
            color: #1abc9c;
            font-weight: bold;
        }

        .accordion-button {
            background-color: #1abc9c;
            color: #fff;
        }

        .accordion-button:not(.collapsed) {
            color: #fff;
            background-color: #16a085;
        }

        .btn-primary {
            background-color: #1abc9c;
            border-color: #16a085;
        }

        .btn-primary:hover {
            background-color: #16a085;
            border-color: #1abc9c;
        }

        footer {
            margin-top: 20px;
            padding: 10px 0;
            background-color:rgb(255, 255, 255);
            color: #000;
            text-align: center;
            border-radius: 8px;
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
    <div class="container">
        <h1 class="text-center mb-4">Bantuan</h1>

        <!-- Panduan Umum -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Panduan Umum</h5>
                <p class="card-text">Berikut adalah langkah-langkah umum untuk menggunakan sistem:</p>
                <ol>
                    <li><strong>Registrasi:</strong> Daftar dan buat akun Anda.</li>
                    <li><strong>Login:</strong> Masuk ke sistem menggunakan akun Anda.</li>
                    <li><strong>Kelola Barang:</strong> Pada menu Manajemen Stok Barang Anda bisa menambahkan, mengubah, atau menghapus data barang.</li>
                    <li><strong>Transaksi:</strong> Pada menu Barang Keluar Anda bisa input barang yang keluar.</li>
                    <li><strong>Stok Barang:</strong> Periksa stok barang terkini di menu manajemen stok.</li>
                    <li><strong>Rekapitulasi:</strong> Lihat laporan untuk memantau aktivitas stok barang.</li>
                </ol>
            </div>
        </div>

        <!-- Hubungi Dukungan -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Hubungi Dukungan</h5>
                <p class="card-text">Jika Anda mengalami kendala atau membutuhkan bantuan lebih lanjut, silakan hubungi kami:</p>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:lutfiamarullah24@gmail.com">lutfiamarullah24@gmail.com</a></li>
                    <li><strong>Telepon:</strong> +62 838 9858 6229</li>
                    <li><strong>Live Chat:</strong> Tersedia Senin-Jumat, pukul 09:00-17:00 WIB.</li>
                </ul>
            </div>
        </div>

        <!-- FAQ -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">FAQ (Frequently Asked Questions)</h5>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                Bagaimana cara menambahkan barang baru?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat menambahkan barang baru melalui menu <strong>Transaksi Barang -> Barang Masuk</strong> dan mengklik tombol "Tambah".
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                Bagaimana cara melihat laporan stok?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat melihat laporan stok melalui menu <strong>Laporan -> Update Barang</strong>, yang menampilkan data barang masuk dan sisa stok.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dokumentasi -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Dokumentasi Lengkap</h5>
                <p class="card-text">Anda dapat membaca dokumentasi lengkap sistem ini untuk memahami semua fitur dan cara penggunaannya:</p>
                <a href="{{ route('documentation.index') }}" class="btn btn-primary">Baca Dokumentasi</a>
            </div>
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
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
