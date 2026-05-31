<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

include 'koneksi.php';

$data = mysqli_query($koneksi,
    "SELECT * FROM barangs");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Data Inventaris Barang</h2>

    <a href="tambah.php" class="btn">
        Tambah Barang
    </a>

    <a href="logout.php" class="btn logout">
        Logout
    </a>

    <table>

        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>

            <td><?= $no++ ?></td>
            <td><?= $d['kode_barang'] ?></td>
            <td><?= $d['nama_barang'] ?></td>
            <td><?= $d['stok'] ?></td>
            <td><?= $d['harga'] ?></td>
            <td><?= $d['kategori'] ?></td>

            <td>

                <a href="edit.php?id=<?= $d['id'] ?>">
                    Edit
                </a>

                <a href="hapus.php?id=<?= $d['id'] ?>">
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>