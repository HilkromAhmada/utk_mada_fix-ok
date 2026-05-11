<?php
// Pastikan koneksi database Anda sudah di-include di sini, contoh:
// include 'koneksi.php';
// 1. Ambil ID dari URL
if (isset($_GET['id_unit'])) {
    $id = $_GET['id_unit'];

    // Ambil data dari database (Gunakan Prepared Statement yang benar)
    // Gunakan tanda tanya (?) sebagai placeholder
    $stmt = $conn->prepare("SELECT * FROM tb_unit WHERE id_unit ='$id'");
    
    // Gunakan tipe data "s" (jika id berupa string) atau "i" (jika id berupa angka/integer)
    $stmt->bind_param("s", $id);
    
    $stmt->execute();
    $hasil = $stmt->get_result();
    $data = $hasil->fetch_assoc();

    // Cek apakah data ditemukan
    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}

// 2. Logika Update Data saat tombol 'ubah' ditekan
if (isset($_POST['ubah'])) {
    $id = $_POST['id_unit'];
    $nama_unit = $_POST['nama_unit'];
    $tipe = $_POST['tipe'];
    $luas = $_POST['luas'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $foto = $_FILES['foto']['name'];
    $path = '../upload/';
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($_FILES['foto']['tmp_name'],$path.$foto);
    $keterangan = $_POST['keterangan'];
    
    $info = $conn->query("UPDATE tb_unit SET nama_unit='$nama_unit', tipe_unit='$tipe', luas='$luas', harga='$harga', status='$status', foto='$foto', keterangan='$keterangan' where id_unit='$id'");
    if($info == true){
        header('location:?page=unit');
    }else{
        $message = " ❌ Unit rumah Gagal".$conn->error;
    }
    
}
?>

<div class="container">
    <div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
        <h4>Ubah Unit Rumah</h4>
        <form method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id_unit" value="<?= $data['id_unit']; ?>">

            <label>Nama Unit</label><br>
            <input type="text" name="nama_unit" value="<?= $data['nama_unit']; ?>" placeholder="Nama Unit (ex: A-101)" required 
                   style="width: 150px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br>

            <label>Tipe</label><br>
            <input type="text" name="tipe" value="<?= $data['tipe_unit']; ?>" placeholder="Tipe (ex: 36/72)" required 
                   style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br>

            <label>Luas (m²)</label><br>
            <input type="number" name="luas" value="<?= $data['luas']; ?>" placeholder="Luas (m²)" required 
                   style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br>

            <label>Harga (Rp)</label><br>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" placeholder="Harga (Rp)" step="0.01" required 
                   style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br>

            <label>Status</label><br>
            <select name="status" required style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px; border-radius: 5px;">
                <option value="">Pilih Status</option>
                <option value="Tersedia" <?= ($data['status'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                <option value="Ditempati" <?= ($data['status'] == 'Ditempati') ? 'selected' : ''; ?>>Ditempati</option>
                <option value="Dijual" <?= ($data['status'] == 'Dijual') ? 'selected' : ''; ?>>Dijual</option>
            </select>
            <br>

            <label>Keterangan</label><br>
            <input type="text" name="keterangan" value="<?= $data['keterangan']; ?>" placeholder="keterangan" required 
                   style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br><br>

            <label>Foto Saat Ini:</label> <span><img src="../upload/<?= $data['foto']; ?>"></span><br>
            <input type="file" name="foto" style="width: 250px; padding: 8px; margin-right: 10px; margin-bottom: 10px;">
            <br>
            <small class="form-text text-muted" style="color: gray;">Biarkan kosong jika tidak ingin mengubah foto.</small>
            <br><br>
                   
            <button type="submit" name="ubah" style="padding: 8px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>