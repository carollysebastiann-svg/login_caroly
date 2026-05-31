<?php

session_start();

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,
    "SELECT * FROM users
     WHERE email='$email'
     AND password='$password'"
);

$data = mysqli_num_rows($query);

if($data > 0){

    $_SESSION['login'] = true;

    header("Location: dashboard.php");

}else{

    echo "Login gagal";

}

?>