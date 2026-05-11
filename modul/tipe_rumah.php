<section id="tipe-rumah" class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">Tipe Rumah</h2>
            <div class="row g-4">
                <?php
                $sqlmenu = $conn->query("SELECT * FROM tb_unit order by id_unit DESC");
                while($datamenu = $sqlmenu->fetch_assoc()){
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover h-100">
                        <img src="upload/<?=$datamenu['foto']?>" class="w-100" alt="unit">
                        <div class="card-body d-flex flex-column">
                            <span class="price-badge mb-3"><?=$datamenu['nama_unit']?></span>
                            <h5 class="card-title"><?=$datamenu['tipe_unit']?></h5>
                            <ul class="list-unstyled mb-3">
                                <li><i class="fas fa-check text-success me-2"></i><?=$datamenu['luas']?></li>
                                <li><i class="fas fa-check text-success me-2"></i><?=$datamenu['harga']?></li>
                                <li><i class="fas fa-check text-success me-2"></i><?=$datamenu['status']?></li>
                            </ul>
                             <a href="modul/detail.php?id=<?=$datamenu['id_unit']?>" class="btn btn-primary w-100">pesan sekarang</a>
                        </div>
                    </div>
                    </div>
                    <?php
        } 
        ?>
                </div>
                    </div>
                
                
    </section>
