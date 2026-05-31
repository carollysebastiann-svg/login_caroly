<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
    "DELETE FROM barangs
     WHERE id='$id'");

header("Location: dashboard.php");

?>