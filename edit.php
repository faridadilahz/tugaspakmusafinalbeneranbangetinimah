<?php
include 'database.php';

//Ambil ID dari DB
$id = $_GET['id'];

//Ambil data lama
$result = mysqli_query($db, "SELECT * FROM barang WHERE id_barang = $id");
$barang = mysqli_fetch_assoc($result);

//Kalo tombol simpan diklik
if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    mysqli_query($db, "UPDATE barang SET
        nama = '$nama',
        jumlah = '$jumlah',
        harga = '$harga'
        WHERE id_barang = $id
    "); //Ini buat memperbarui data lama ke yang baru

    header("Location: data-barang.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Barang</h3>
    <hr>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control"
                   value="<?= $barang['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control"
                   value="<?= $barang['jumlah']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control"
                   value="<?= $barang['harga']; ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="data-barang.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
