<style>
    /* --- GLASS PANEL STYLE --- */
    .glass-panel {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        color: #fff;
        margin-bottom: 30px;
        margin-top: 20px;
    }

    /* --- TOMBOL GRADASI --- */
    .btn-gradient-green {
        background: linear-gradient(90deg, #11998e, #38ef7d);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        box-shadow: 0 5px 15px rgba(56, 239, 125, 0.3);
        transition: 0.3s;
    }
    .btn-gradient-green:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(56, 239, 125, 0.5);
        color: #fff;
    }

    .btn-gradient-red {
        background: linear-gradient(90deg, #d31027, #ea384d);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        box-shadow: 0 5px 15px rgba(211, 16, 39, 0.3);
        transition: 0.3s;
    }
    .btn-gradient-red:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(211, 16, 39, 0.5);
        color: #fff;
    }

    /* --- TEKS --- */
    .info-golput {
        font-size: 20px;
        font-weight: 700;
        color: #ffd700; /* Emas */
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .chart-container {
        background: rgba(255, 255, 255, 0.95); /* Putih agar grafik terbaca */
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>

<div class="glass-panel">
    
    <div class="row">
        <div class="col-md-6">
            <h3 style="margin-top:0; font-weight:700;">HASIL PEROLEHAN SUARA</h3>
            <p style="color:#b0c4de;">Periode Aktif: <b><?php echo $PERIODE_AKTIF; ?></b></p>
        </div>
        
        <div class="col-md-6 text-right">
            <button id="save-img" class="btn btn-gradient-green">
                <i class="fa fa-download"></i> Simpan Grafik
            </button>
            <a class="btn btn-gradient-red" href="?page=hapus" onclick="return confirm('PERINGATAN! \n\nAnda yakin ingin MENGHAPUS SEMUA DATA SUARA & PEMILIH untuk periode ini?\nData yang dihapus tidak dapat dikembalikan!');">
                <i class="fa fa-trash"></i> Reset Suara
            </a>
        </div>
    </div>

    <hr style="border-color: rgba(255,255,255,0.1);">

    <?php 
    // LOGIKA BARU: Menggunakan Variabel Global dari database (connection.php)
    // Tidak lagi menghitung manual date('Y')+1
    $periode = $PERIODE_AKTIF; 
    
    $gp = $con->prepare("SELECT * FROM t_golput WHERE periode = ?") or die($con->error);
    $gp->bind_param('s', $periode);
    $gp->execute();
    $gp->store_result();
    $jml_golput = $gp->num_rows();
    ?>

    <div class="row">
        <div class="col-md-12 text-center">
            <div class="info-golput">
                <i class="fa fa-ban"></i> Total Golput : <?php echo $jml_golput; ?> Suara
            </div>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="canvas" style="width: 100%; height: 450px;"></canvas>
    </div>

</div>