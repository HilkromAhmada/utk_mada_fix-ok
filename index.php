<?php
include"lib/koneksi.php";
include 'modul/header.php';
include 'modul/navbar.php';
$page = $_GET['page'];
switch ($page) {
    case 'home':
        include"modul/default.php";
        break;
    case 'detail':
        include"modul/detail.php";
        break;
    default:
        include"modul/default.php";
        break;
}

include 'modul/footer.php';
?>

    