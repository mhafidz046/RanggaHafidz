
<!DOCTYPE html>
<html>
<head>
    <title>Form Data Produk</title>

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
            width: 115px;
            font-size: 15px;
        }

        input, select {
            width: 170px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        button {
            margin-left: 115px;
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
            font-size: 14px;
        }

        .kembali:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <h2>Form Data Produk</h2>

    <p>Input data produk pada form di bawah ini:</p>

    <form method="POST">

        <div class="form-group">
            <label>Kode Produk</label>
            <input type="text" name="kode_produk" required>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option value="Kg">Kg</option>
                <option value="Pcs">Pcs</option>
                <option value="Liter">Liter</option>
                <option value="Botol">Botol</option>
            </select>
        </div>

        <button type="submit" name="simpan">Simpan</button>

    </form>

    <a href="index.php" class="kembali">
        Kembali ke Dashboard
    </a>

    <?php
    if (isset($_POST['simpan'])) {
        echo "<script>
            alert('Data produk berhasil disimpan!');
        </script>";
    }
    ?>

</body>
</html>
