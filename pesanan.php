
<!DOCTYPE html>
<html>
<head>
    <title>Form Pesanan Laundry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            margin: 20px;
        }

        h2 {
            color: #333;
            font-size: 28px;
        }

        p {
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        label {
            width: 135px;
            font-size: 15px;
        }

        input {
            width: 220px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }

        button {
            margin-left: 135px;
            padding: 8px 15px;
            background-color: #6c757d;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #555;
        }

        .kembali {
            display: block;
            margin-top: 20px;
            color: #333;
            text-decoration: none;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <h2>Form Pesanan Laundry</h2>

    <p>Input data pesanan pada form di bawah ini:</p>

    <form method="POST">

        <div class="form-group">
            <label>Kode Pesanan</label>
            <input type="text" name="kode_pesanan"
                   placeholder="Masukkan kode pesanan" required>
        </div>

        <div class="form-group">
            <label>Tanggal Pesanan</label>
            <input type="date" name="tanggal_pesanan" required>
        </div>

        <div class="form-group">
            <label>Kode Produk</label>
            <input type="text" name="kode_produk"
                   placeholder="Masukkan kode produk" required>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah"
                   placeholder="Masukkan jumlah" min="1" required>
        </div>

        <button type="submit" name="simpan">Simpan</button>

    </form>

    <a href="index.php" class="kembali">
        Kembali ke Dashboard
    </a>

    <?php
    if (isset($_POST['simpan'])) {
        echo "<script>
            alert('Data pesanan berhasil disimpan!');
        </script>";
    }
    ?>

</body>
</html>
