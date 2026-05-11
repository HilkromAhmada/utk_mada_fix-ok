<?php
// TAMPILKAN PESAN
$message = '';

// TAMBAH UNIT RUMAH
if (isset($_POST['tambah'])) {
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
    
    $info = $conn->query("INSERT INTO tb_unit (nama_unit, tipe_unit, luas, harga, status, foto, keterangan) 
                           VALUES ('$nama_unit', '$tipe', '$luas', '$harga', '$status','$foto','$keterangan')");
    if($info == true){
        $message = "✅ Unit rumah ditambahkan!";
    }else{
        $message = " ❌ Unit rumah Gagal".$conn->error;
    }
    
}

// HAPUS UNIT RUMAH
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_unit WHERE id='$id'");
    $message = "🗑️ Unit rumah dihapus!";
}

// AMBIL DATA
$unit_rumah = mysqli_query($conn, "SELECT * FROM tb_unit ORDER BY id DESC");
?>

<div style="padding: 20px;">
    <h2> Data Unit Rumah</h2>
    
    <?php if($message): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 5px;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH SIMPEL -->
    <div style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 10px;">
        <h4>+ Tambah Unit Rumah</h4>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_unit" placeholder="Nama Unit (ex: A-101)" required 
                   style="width: 150px; padding: 8px; margin-right: 10px;">

            <input type="text" name="tipe" placeholder="Tipe (ex: 36/72)" required 
                   style="width: 120px; padding: 8px; margin-right: 10px;">

            <input type="number" name="luas" placeholder="Luas (m²)" required 
                   style="width: 100px; padding: 8px; margin-right: 10px;">

            <input type="number" name="harga" placeholder="Harga (Rp)" step="0.01" required 
                   style="width: 140px; padding: 8px; margin-right: 10px;">

            <select name="status" required 
                    style="width: 120px; padding: 8px; margin-right: 10px; border-radius: 5px;">
                <option value="">Pilih Status</option>
                <option value="Tersedia"> Tersedia</option>
                <option value="Ditempati"> Ditempati</option>
                <option value="Dijual"> Dijual</option>
            </select>

             <input type="text" name="keterangan" placeholder="keterangan" required 
                   style="width: 120px; padding: 8px; margin-right: 10px;">

            <input type="file" name="foto" placeholder="Tipe (ex: 36/72)" required 
                   style="width: 120px; padding: 8px; margin-right: 10px;">
                  
            <button type="submit" name="tambah" style="padding: 8px 20px; background: #28a745; 
                                                        color: white; border: none; border-radius: 5px; 
                                                        cursor: pointer; font-weight: bold;">
                Tambah Unit
            </button>
        </form>
    </div>

    <!-- TABEL UNIT RUMAH -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white; 
                      border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                    <th style="padding: 15px; text-align: left;">No</th>
                    <th style="padding: 15px; text-align: left;">Unit</th>
                    <th style="padding: 15px; text-align: left;">Tipe</th>
                    <th style="padding: 15px; text-align: center;">Luas</th>
                    <th style="padding: 15px; text-align: right;">Harga</th>
                    <th style="padding: 15px; text-align: center;">Status</th>
                    <th style="padding: 15px; text-align: center;">Keterangan</th>
                    <th style="padding: 15px; text-align: center;">Foto</th>
                    <th style="padding: 15px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $sql = $conn->query("SELECT * FROM tb_unit order by id_unit DESC");
                foreach ($sql as $data) {
                ?>
                <tr style="border-bottom: 1px solid #eee; transition: background 0.3s;">
                    <td style="padding: 15px; font-weight: 500;"><?=$no++?></td>
                    <td style="padding: 15px; font-weight: 600; color: #007bff;">
                        <?=$data['nama_unit']?>
                    </td>
                    <td style="padding: 15px; background: #e7f3ff; font-weight: 500;">
                        <?=$data['tipe_unit']; ?>
                    </td>
                    <td style="padding: 15px; text-align: center; font-weight: bold; color: #28a745;">
                        <?= number_format($data['luas'], 0, ',', '.'); ?> m²
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: #dc3545;">
                        Rp <?= number_format($data['harga'], 0, ',', '.'); ?>
                    </td>
                    <td style="padding: 15px; text-align: center; font-weight: bold;">
                        <?php 
                        $status = $data['status'];
                        if($status == 'Tersedia') {
                            echo '<span style="color: #28a745; background: #d4edda; padding: 5px 12px; border-radius: 20px;">✅ Tersedia</span>';
                        } elseif($status == 'Dipesan') {
                            echo '<span style="color: #ffc107; background: #fff3cd; padding: 5px 12px; border-radius: 20px;">⏳ Dipesan</span>';
                        } else {
                            echo '<span style="color: #dc3545; background: #f8d7da; padding: 5px 12px; border-radius: 20px;">❌ Terjual</span>';
                        }
                        ?>
                    </td>
                    <td style="padding: 15px; background: #e7f3ff; font-weight: 500;">
                        <?=$data['keterangan']; ?>
                    </td>
                    <td style="padding: 15px; background: #e7f3ff; font-weight: 500;">
                        <img src="../upload/<?=$data['foto']; ?>" width="100">
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="?page=delunit&id_unit=<?= $data['id_unit']; ?>" 
                           onclick="return confirm('Hapus unit <?= $data['nama_unit']; ?>?')"
                           style="color: #dc3545; text-decoration: none; font-weight: bold; 
                                  padding: 8px 15px; border: 1px solid #dc3545; border-radius: 20px; 
                                  display: inline-block; transition: all 0.3s;"
                           onmouseover="this.style.background='#dc3545'; this.style.color='white';"
                           onmouseout="this.style.background='transparent'; this.style.color='#dc3545';">
                            🗑️ Hapus
                        </a>
                        
                         <a href="?page=editunit&id_unit=<?= $data['id_unit']; ?>" 
                           style="color: #dc3545; text-decoration: none; font-weight: bold; 
                                  padding: 8px 15px; border: 1px solid #dc3545; border-radius: 20px; 
                                  display: inline-block; transition: all 0.3s;"
                           onmouseover="this.style.background='#dc3545'; this.style.color='white';"
                           onmouseout="this.style.background='transparent'; this.style.color='#dc3545';">
                            🗑️ edit
                        </a>
                    </td>
                </tr>
                <?php 
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php 
    $total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_unit"));
    $tersedia = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_unit WHERE status='Tersedia'"));
    $dipesan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_unit WHERE status='Ditempati'"));
    $terjual = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_unit WHERE status='Dijual'"));
    ?>
    
    
        </div>
    </div>
</div>