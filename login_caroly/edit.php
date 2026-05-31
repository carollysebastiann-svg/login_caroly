<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
    "SELECT * FROM barangs WHERE id='$id'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Edit Barang</h2>

<form action="update.php" method="POST">

    <input type="hidden"
           name="id"
           value="<?= $d['id'] ?>">

    <input type="text"
           name="kode_barang"
           value="<?= $d['kode_barang'] ?>">

    <input type="text"
           name="nama_barang"
           value="<?= $d['nama_barang'] ?>">

    <input type="number"
           name="stok"
           value="<?= $d['stok'] ?>">

    <input type="number"
           name="harga"
           value="<?= $d['harga'] ?>">

    <input type="text"
           name="kategori"
           value="<?= $d['kategori'] ?>">

    <button type="submit">
        Update
    </button>

</form>

</div>

</body>
</html>