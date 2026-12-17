
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemesanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #094e94;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #094e94;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #094e94;
        }
    </style>
</head>

<body>

    <h1>Laporan Pemesanan</h1>

    <p>Laporan transaksi pemesanan produk tahun 2026.</p>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Pesanan</th>
            <th>Tanggal Pesan</th>
            <th>Kode Produk</th>
            <th>Produk</th>
            <th>Satuan</th>
            <th>Jumlah</th>
        </tr>

        <tr>
            <td>1</td>
            <td>P001</td>
            <td>2026-01-15</td>
            <td>K001</td>
            <td>Produk 1</td>
            <td>Pcs</td>
            <td>10</td>
        </tr>

        <tr>
            <td>2</td>
            <td>P002</td>
            <td>2026-02-20</td>
            <td>K002</td>
            <td>Produk 2</td>
            <td>Karton</td>
            <td>5</td>
        </tr>

        <tr>
            <td>3</td>
            <td>P003</td>
            <td>2026-04-18</td>
            <td>K003</td>
            <td>Produk 3</td>
            <td>Box</td>
            <td>10</td>
        </tr>

    </table>

    <br>

    <a href="index.php">Kembali ke Dashboard</a>

</body>
</html>
