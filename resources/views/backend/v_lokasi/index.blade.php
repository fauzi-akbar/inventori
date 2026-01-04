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
    <title>Halaman Lokasi Telkomsat</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/image/telkomsatelitindonesia_logo.jpeg') }}">
    <link href="{{ asset('backend/matrix-admin/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        /* ---------------- MENU BAR ---------------- */
        .menu-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #FFFFFF;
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
            color: #FFFFFF;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px;
            background-color: #D50000; /* Merah Telkomsat */
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .menu-bar ul li a:hover {
            color: #FFFFFF;
            background-color: #9A0000; /* Merah gelap */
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

        /* ---------------- CONTENT SECTION ---------------- */
        section {
            padding: 20px;
        }

        .content-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 20px 0;
        }

        .content-section img,
        iframe {
            max-width: 45%;
            border-radius: 8px;
        }

        .content-section .text {
            flex: 1;
            text-align: justify;
        }

        /* ---------------- FLOATING ICONS ---------------- */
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
            background-color: #D50000;
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
            background-color: #9A0000;
        }

        /* ---------------- FOOTER ---------------- */
        footer {
            background-color: #2F2F2F;
            color: #FFFFFF;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="auth-links">
        <a href="{{ route('backend.register') }}">Registrasi</a>
        <a href="{{ route('backend.login') }}">Sudah Memiliki Akun? Masuk</a>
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
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.5778876268805!2d106.93398687499234!3d-6.448202793543175!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6995681a2df8a1%3A0x451bb154dde536fb!2sSatellite%20Master%20Control%20Station%20Telkom%20Indonesia!5e0!3m2!1sen!2sid!4v1765169886121!5m2!1sen!2sid"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

            <div class="text">
                <h2>Lokasi PT Telkom Satelit Indonesia</h2>
                <hr>

                <p>
                    Jl. Raya Narogong No.KM 26, RW.5, Kembang Kuning, Kec. Klapanunggal, Kabupaten Bogor, Jawa Barat 16710
                </p>

                <ul>
                    <strong>Email</strong>
                    <li><strong>Informasi Produk:</strong> sales@telkomsat.co.id</li><br>
                    <li><strong>Layanan Pelanggan:</strong> carecenter@telkomsat.co.id</li><br>
                    <li><strong>Informasi Umum:</strong> general@telkomsat.co.id</li><br>
                </ul>

                <ul>
                    <strong>Hubungi Kami:</strong>
                    <li>+62 811-1500-829 (SSCC) Whatsapp</li>
                    <li>+62 811-1500-830 (TCC) Whatsapp</li>
                    <li>+62 811-1500-831 (CS 1) Call Only</li>
                    <li>+62 811-1500-832 (CS 2) Call Only</li>
                </ul>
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

</body>

</html>
