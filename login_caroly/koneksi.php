<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "login_caroly"
);

if(!$koneksi){
    die("Koneksi gagal : " . mysqli_connect_error());
}

?>