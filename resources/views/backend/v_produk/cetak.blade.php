<style>
    table {
        border-collapse: collapse;
        width: 100%;
        border: 1px solid #fff;
        font-family: Arial, sans-serif;
    }

    table tr td, table tr th {
        padding: 6px;
        font-weight: normal;
        border: 1px solid #000;
        text-align: left;
    }

    table th {
        background-color: #f2f2f2;
    }

    img {
        display: block;
        margin: 0 auto;
        border: none; /* Menghilangkan border pada logo */
    }

    .footer {
        margin-top: 50px;
        text-align: right;
        font-size: 10px;
    }
</style>
    <!-- Header -->
    <img src="{{ asset('backend/image/logo upi hitam-01.png') }}" alt="Logo" width="50%">
    <br>
    <table width="100%" style="text-align: center;">    
        <tr>
            <td>
                Perihal : {{ $judul }} <br> 
                Tanggal Awal : {{ $tanggalAwal }} s/d Tanggal Akhir: {{ $tanggalAkhir }}  
            </td>
        </tr>
    </table>


    <!-- Spacing -->
    <p></p>

    <!-- Table Data -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Total Barang Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cetak as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->kategori->nama_kategori ?? 'Tidak Ada Kategori' }}</td>
                <td>{{ $row->nama_produk ?? '-' }}</td>
                <td>Rp. {{ number_format($row->harga ?? 0, 0, ',', '.') }}</td>
                <td>{{ $row->stok ?? 0 }}</td>
                <td>{{ $row->total_barang_masuk ?? 0 }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" align="center">Data tidak tersedia</td>
            </tr>
            @endforelse   
        </tbody>
    </table>
        <div class="footer">
            <p>Dicetak oleh Sistem Manajemen Gudang</p>
        </div>
<!-- Script for Printing -->
<script>
    window.onload = function () {
        printStruk();
    };

    function printStruk() {
        window.print();
    }
</script>
