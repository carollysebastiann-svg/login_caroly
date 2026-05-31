<?php

include 'koneksi.php';

mysqli_query($koneksi,

"INSERT INTO barangs
VALUES(

NULL,

'$_POST[kode_barang]',
'$_POST[nama_barang]',
'$_POST[stok]',
'$_POST[harga]',
'$_POST[kategori]',

NOW(),
NOW()

)"

);

header("Location: dashboard.php");

?>