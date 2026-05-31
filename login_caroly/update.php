<?php

include 'koneksi.php';

mysqli_query($koneksi,

"UPDATE barangs SET

kode_barang='$_POST[kode_barang]',
nama_barang='$_POST[nama_barang]',
stok='$_POST[stok]',
harga='$_POST[harga]',
kategori='$_POST[kategori]'

WHERE id='$_POST[id]'"

);

header("Location: dashboard.php");

?>