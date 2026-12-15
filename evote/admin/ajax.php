<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if (!isset($_SESSION['id_admin'])) {
    header('location:./');
    exit;
}
include('../include/connection.php');

if (isset($_POST['periode']) && trim($_POST['periode']) !== '') {
    $periode = trim($_POST['periode']);
} else {
    $periode = $PERIODE_AKTIF;
}

$get = $con->prepare("SELECT id_kandidat, no_urut, nama_calon, foto, visi, misi, periode FROM t_kandidat WHERE periode = ? ORDER BY no_urut ASC, id_kandidat ASC");
$get->bind_param('s', $periode);
$get->execute();
$get->store_result();
$htg = $get->num_rows();

if ($htg > 0) {
    echo '<div class="row">';
    for ($i = 0; $i < $htg; $i++) {
        $get->bind_result($id, $no_urut, $nama, $foto, $visi, $misi, $per);
        $get->fetch();
        ?>
        <div class="col-md-3">
            <div class="thumbnail" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.22); border-radius: 15px; padding: 15px; position: relative;">
                <span class="badge" style="position: absolute; top: 22px; left: 22px; background: rgba(255,255,255,0.22); border: 1px solid rgba(255,255,255,0.45); color: #fff; font-size: 13px; padding: 6px 10px; border-radius: 20px; z-index: 2;">
                    No. <?php echo (int) $no_urut; ?>
                </span>
                <img class="kandidat" src="../assets/img/kandidat/<?php echo htmlspecialchars($foto, ENT_QUOTES); ?>" style="width:100%; height:200px; object-fit:cover; border-radius: 10px; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.16);">
                
                <div class="caption" style="text-align:center; color: #fff;">
                    <h4 style="font-weight: 700; margin-bottom: 15px; color:#ffffff;"><?php echo htmlspecialchars($nama, ENT_QUOTES); ?></h4>
                    <div class="btn-group-vertical" style="width:100%">
                        <a href="?page=kandidat&action=edit&id=<?php echo (int) $id; ?>" class="btn btn-warning btn-sm" style="margin-bottom:5px;">Edit</a>
                        <a href="?page=kandidat&action=view&id=<?php echo (int) $id; ?>" class="btn btn-primary btn-sm" style="margin-bottom:5px;">Detail</a>
                        <a href="?page=kandidat&action=hapus&id=<?php echo (int) $id; ?>&periode=<?php echo urlencode($periode); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kandidat ini ?')">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    echo '</div>';
} else {
    echo '<div class="col-md-8 col-md-offset-2" style="padding-top:60px;">
             <div class="callout" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.22); text-align: center; border-radius: 12px;">
                <h4 style="color:#ffffff;">Tidak ada kandidat pada periode ' . htmlspecialchars($periode, ENT_QUOTES) . '</h4>
             </div>
          </div>';
}
?>