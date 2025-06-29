<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="WP2">
    <meta name="author" content="Lutfi Amarullah">
    <meta name="description" content="Project Inventory Stok Barang Mata Kuliah Web Programming UBSI">
    <meta name="robots" content="noindex,nofollow">
    <title>Dokumentasi - Inventory CV Global</title>
</head>
<style>
    /* Styling untuk tombol */
    .custom-button {
        display: block;
        margin: 10px 0;
        padding: 15px 20px;
        background: linear-gradient(90deg, #6a11cb, #2575fc); /* Gradasi warna */
        color: #fff;
        text-decoration: none;
        font-size: 18px;
        font-weight: bold;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        text-align: center;
    }

    .custom-button i {
        margin-right: 10px;
        font-size: 20px;
        vertical-align: middle;
    }

    .custom-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        background: linear-gradient(90deg, #2575fc, #6a11cb); /* Warna gradasi saat hover */
    }

    .custom-button:active {
        transform: translateY(0);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background: linear-gradient(90deg, #6a11cb, #2575fc); /* Warna kembali ke awal */
    }
</style>

<div class="container mt-4">
    <h2 class="text-center">Daftar Dokumentasi</h2>
    <div class="list-group">
        @foreach ($files as $file)
            <a href="{{ asset('storage/' . str_replace('documentation/', '', $file)) }}" 
               class="custom-button" 
               target="_blank">
                <i class="bi bi-file-earmark-text"></i> {{ basename($file) }}
            </a>
        @endforeach
    </div>
</div>