<?php
include "layout/header.php";
include "database.php";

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

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid mt-4">

      <h1>Data Barang</h1>
      <a href="form-tambah.php" class="btn btn-primary mb-2">Tambah</a>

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
            <td>Rp <?= number_format($barang['harga'],0,',','.'); ?></td>
            <td><?= date("d/m/Y H:i:s", strtotime($barang['tanggal'])); ?></td>
            <td>
              <a href="edit.php?id=<?= $barang['id_barang']; ?>" class="btn btn-success btn-sm">Edit</a>
              <a href="hapus.php?id=<?= $barang['id_barang']; ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  </section>
</div>

<?php include "layout/footer.php"; ?>