<?php 
include "../lib/koneksi.php"; 

// Mengambil ID dari URL
$id = $_GET['id'];
$query = $conn->query("SELECT * FROM tb_unit WHERE id_unit = '$id'");
$data = $query->fetch_assoc();

// Proteksi jika data tidak ada
if (!$data) { echo "Produk tidak ditemukan"; exit; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail <?php echo $data['nama_unit']; ?></title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light"> <!-- Background abu terang standar -->

<div class="container py-5">
    <!-- Tombol Kembali -->
    <div class="mb-4">
        <a href="../index.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Katalog</a>
    </div>

    <div class="row g-5">
        <!-- Kolom Gambar -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <img src="../upload/<?php echo $data['foto']; ?>" class="img-fluid rounded" alt="<?php echo $data['nama_unit']; ?>">
            </div>
        </div>

        <!-- Kolom Informasi -->
        <div class="col-md-6">
            <div class="p-2">
                <h6 class="text-danger fw-bold text-uppercase">RumahImpian</h6>
                <h1 class="display-5 fw-bold text-dark"><?php echo $data['nama_unit']; ?></h1>
                
                <div class="my-4">
                    <h3 class="text-primary fw-bold">
                        Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
                    </h3>
                </div>

                <hr class="my-4">

              
                </p>

                <div class="row mt-4">
                    <div class="col-6">
                        <div class="p-3 border rounded bg-white shadow-sm">
                            <small class="text-muted d-block">Kategori</small>
                            <span class="fw-bold">Rumah Mewah</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded bg-white shadow-sm">
                            <small class="text-muted d-block">Stok</small>
                            <span class="fw-bold text-success">Tersedia</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 d-grid">
                    <button class="btn btn-danger btn-lg py-3 fw-bold">BELI SEKARANG</button>
                    <button class="btn btn-link text-decoration-none text-dark mt-2">
                
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>