<?php

include 'database.php';

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

$data_barang = select("SELECT * FROM barang");

?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>CRUD
        PHP MySQL Bootstrap</title>
</head>

<body>

    <div class="container mt-5">
    <h1>Data Barang</h1>
    <hr>
    <a href="form-tambah.php" class="btn btn-primary mb-1">Tambah</a>
    <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($data_barang as $barang) : ?>
            <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $barang['nama']; ?></td>
                  <td><?= $barang['jumlah']; ?></td>
                  <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                  <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
                  <td width="15%" class="text-center">
                    <!-- Tombol Edit Barang -->
                      <a href="edit.php?id=<?= $barang['id_barang']; ?>" 
                      class="btn btn-success">Edit</a>

                      <!-- Tombol Hapus Barang -->
                      <a href="hapus.php?id=<?= $barang['id_barang']; ?>"
                      class="btn btn-danger"
                      onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</body>

</html>