<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Tambah Barang</h2>

<form action="simpan.php" method="POST">

    <input type="text"
           name="kode_barang"
           placeholder="Kode Barang"
           required>

    <input type="text"
           name="nama_barang"
           placeholder="Nama Barang"
           required>

    <input type="number"
           name="stok"
           placeholder="Stok"
           required>

    <input type="number"
           name="harga"
           placeholder="Harga"
           required>

    <input type="text"
           name="kategori"
           placeholder="Kategori"
           required>

    <button type="submit">
        Simpan
    </button>

</form>

</div>

</body>
</html>