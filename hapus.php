<?php
include 'database.php';

$id = $_GET['id'];
mysqli_query($db, "DELETE FROM barang WHERE id_barang = $id"); //Ini perintah buat hapusnya

header("Location: data-barang.php");
exit;
