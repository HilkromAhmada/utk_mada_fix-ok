<?php
// 1. Cek apakah ada ID yang dikirimkan lewat URL
if (isset($_GET['id_unit'])) {
    $id = $_GET['id_unit'];
    $del = "DELETE FROM tb_unit WHERE id_unit = '$id'";
    $hasil= mysqli_query($conn, $del);

    if ($hasil) {
        echo "<script>
       window.Location.href='index.php?page=delunit';
        </script>";
    }
    else {
        # code...
    }
}
?>