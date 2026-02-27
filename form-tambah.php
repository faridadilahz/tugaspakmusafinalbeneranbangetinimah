<?php
include 'database.php';

//Kalo tombol simpan diklik bakal ngepush data baru ke DB
if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    mysqli_query($db, "INSERT INTO barang (nama, jumlah, harga)
                       VALUES ('$nama', '$jumlah', '$harga')");

    header("Location: data-barang.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Tambah Barang</h3>
    <hr>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="data-barang.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
