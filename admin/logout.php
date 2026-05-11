<?php
// 1. Memulai atau memanggil sesi yang ada
session_start();

// 2. Menghapus semua variabel sesi
$_SESSION = array();


// 3. Menghancurkan (destroy) sesi sepenuhnya
session_destroy();

// 4. Mengarahkan pengguna kembali ke halaman login atau beranda
header("Location: login.php");
exit();
?>