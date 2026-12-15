<div class="text-right"><button id="save-img" class="btn btn-success">Simpan Grafik</button></div>
<div class="text-right" style="padding-top:10px;">
   <a class="btn btn-danger" href="?page=hapus" onclick="return confirm('Yakin ingin menghapus semua Suara dan Pemilih ?');">
      Hapus Suara
   </a>
</div>
<div style="font-size:18px;">
   <?php 
   $thn     = date('Y');
   $dpn     = date('Y') + 1;
   $periode = $thn.'/'.$dpn;
   
   $gp = $con->prepare("SELECT * FROM t_golput WHERE periode = ?") or die($con->error);
   $gp->bind_param('s', $periode);
   $gp->execute();
   $gp->store_result();
   
   if ($gp->num_rows() > 0) {}

   
   ?>

   <div class="text-right">
      <h3 style="color:#666666;"><b>Suara Golput : <?php echo $gp->num_rows(); ?></b></h3>
   </div>

   <canvas id="canvas"></canvas>
</div>


