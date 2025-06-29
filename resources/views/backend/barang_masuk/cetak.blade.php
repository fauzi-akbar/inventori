<style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-family: Arial, sans-serif;
        }
        .table th, .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-top: 20px;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            font-size: 10px;
        }
</style>
<table width="100%" style="text-align: center;">
    <tr>
        <td>
            <img src="{{ asset('backend/image/logo upi hitam-01.png') }}" alt="Logo" width="50%">
        </td>
    </tr>
    <tr>
        <td>
            <h2 style="margin: 0;">{{ $judul }}</h2>
            <p style="margin: 0;">Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
        </td>
    </tr>
</table>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangMasuk as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->produk->nama_produk ?? '-' }}</td>
                <td>{{ $row->jumlah ?? 0 }}</td>
                <td>{{ $row->keterangan ?? '-' }}</td>
                <td>{{ $row->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh Sistem Manajemen Gudang</p>
    </div>
</body>
</html>
<script>
    window.onload = function () {
        printStruk();
    };

    function printStruk() {
        window.print();
    }
</script>