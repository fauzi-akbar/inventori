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
    <title>Halaman Tentang Telkomsat</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/telkomsatelitindonesia_logo.jpeg') }}">
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        .menu-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #FFFFFF; /* Putih */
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
            color: #FFFFFF; /* Teks putih */
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px;
            background-color: #D50000; /* Merah Telkomsat */
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .menu-bar ul li a:hover {
            color: #FFFFFF;
            background-color: #9A0000; /* Merah gelap Telkomsat */
        }

        section {
            padding: 20px;
        }

        footer {
            background-color: #2F2F2F; /* Abu-abu gelap */
            color: #FFFFFF;
            padding: 10px 0;
            text-align: center;
            font-size: 15px;
        }

        .auth-links {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
            background-color: #EEEEEE; /* Abu-abu terang */
        }

        .auth-links a {
            margin-left: 10px;
            text-decoration: none;
            color: #D50000; /* Merah Telkomsat */
            font-weight: bold;
        }

        .auth-links a:hover {
            color: #9A0000; /* Merah gelap Telkomsat */
        }

        .content-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 20px 0;
        }

        .content-section img {
            max-width: 40%;
            height: auto;
            border-radius: 8px;
            margin-left: 20px;
        }

        .content-section .text {
            flex: 1;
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

    <!-- Content Section -->
    <section id="BERANDA">
        
        <div class="content-section">
            <img src="{{ asset('backend/image/beranda2.jpg') }}" alt="Background Image">
            <div class="text">
                <h2>Tentang PT Telkom Satelit Indonesia</h2>
                <hr>
                <p>
                PT Telkom Satelit Indonesia (Telkomsat) adalah perusahaan penyedia layanan satelit yang berstandar internasional
                dengan lingkup portofolio bisnis yang komprehensif dan inovatif dari hulu hingga ke hilir.
                Sebagai entitas anak perusahaan dari PT Telkom Indonesia, Telkomsat telah memiliki reputasi yang baik sebagai perusahaan telekomunikasi satelit
                yang senantiasa mengedepankan manajemen perusahaan yang profesional serta independen agar mampu memberikan pelayanan terbaik bagi pelanggan, 
                mitra kerja serta stakeholder lainnya.
                </p>
                <p>
                Hingga kini, Telkomsat telah memiliki berbagai solusi untuk penyediaan kebutuhan telekomunikasi bagi masyarakat dan perusahaan 
                di wilayah Indonesia dengan jangkauan satelit yang luas yang mampu menjangkau wilayah Indonesia hingga Asia.
                Telkomsat telah memiliki anak perusahaan yang bernama TS Global Network Sdn Bhd (TSGN), perusahaan telekomunikasi berbasis satelit yang berlokasi di Selangor, Malaysia. Kepemilikan atas TSGN, merupakan langkah Telkomsat untuk menjadi pemain utama dalam bisnis satelit di Asia.
                </p>
                <h3>Tujuan</h3>
                <p>Menciptakan dunia yang lebih terhubung, terinformasi, dan tangguh dengan menyediakan layanan komunikasi handal dan inovatif yang memberdayakan individu dan organisasi untuk mencapai tujuan mereka.</p>
                <h3>Visi dan Misi Telkomsat</h3>
                <p><strong>Visi: </strong>Menjadi Penyedia Layanan Satelit Terkemuka di Kawasan Asia Pasifik.</p>
                <p><strong>Misi: </strong>Meningkatkan kapasitas infrastruktur menggunakan solusi yang tepat biaya dan berbasis digital untuk meningkatkan nilai pelanggan yang didorong oleh keahlian sistem satelit berbakat terbaik menuju organisasi yang unggul.</p>
                <p>
                </p>
            </div>
        </div>
    </section>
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
