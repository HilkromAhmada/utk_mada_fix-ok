<?php
session_start();
require '../../lib/koneksi.php';
    
$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT * FROM tb_user WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: ../index.php");
    exit;
} else {
    echo "<script>alert('Username atau password salah!'); window.location='../login.php';</script>";
}   
?>