<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if(!isset($_SESSION['id_admin'])) { header('location:./'); }
include('../include/connection.php');

if (isset($_POST['periode']) && !empty($_POST['periode'])) {
   $periode = $_POST['periode'];
} else {
   $periode = $PERIODE_AKTIF;
}

$get = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?");
$get->bind_param('s', $periode);
$get->execute();
$get->store_result();
$htg = $get->num_rows();

if($htg > 0) {
   echo '<div class="row">';
   for ($i = 0; $i < $htg; $i++) {
      $get->bind_result($id, $nama, $foto, $visi, $misi, $per);
      $get->fetch();
      ?>
      <div class="col-md-3">
         <div class="thumbnail" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 15px; padding: 15px;">
               <img class="kandidat" src="../assets/img/kandidat/<?php echo $foto; ?>" style="width:100%; height:200px; object-fit:cover; border-radius: 10px; margin-bottom: 15px;">
               
               <div class="caption" style="text-align:center; color: #fff;">
                     <h4 style="font-weight: 700; margin-bottom: 15px; color:#ffd700;"><?php echo $nama; ?></h4>
                     <div class="btn-group-vertical" style="width:100%">
                        <a href="?page=kandidat&action=edit&id=<?php echo $id; ?>" class="btn btn-warning btn-sm" style="margin-bottom:5px;">Edit</a>
                        <a href="?page=kandidat&action=view&id=<?php echo $id; ?>" class="btn btn-primary btn-sm" style="margin-bottom:5px;">Detail</a>
                        <a href="?page=kandidat&action=hapus&id=<?php echo $id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kandidat ini ?')">Hapus</a>
                     </div>
               </div>
         </div>
      </div>
      <?php
   }
   echo '</div>';
} else {
   echo '<div class="col-md-8 col-md-offset-2" style="padding-top:60px;">
            <div class="callout" style="background: rgba(220, 53, 69, 0.2); border: 1px solid rgba(220, 53, 69, 0.5); text-align: center; border-radius: 10px;">
               <h4 style="color:#ff6b6b;">Tidak ada kandidat pada periode '.$periode.'</h4>
            </div>
         </div>';
}
?>