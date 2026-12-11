<?php
if(!isset($_SESSION['id_admin'])) {
   header('location: ../');
}

// Jika ada action (tambah/edit/view), alihkan ke file yang sesuai
if (isset($_GET['action'])) {
   switch ($_GET['action']) {
      case 'tambah':
         include('./kandidat/add.php');
         break;
      case 'edit':
         include('./kandidat/edit.php');
         break;
      case 'view':
         include('./kandidat/view.php');
         break;
      case 'hapus':
         if (isset($_GET['id'])) {
            $id   = strip_tags(mysqli_real_escape_string($con, $_GET['id']));
            // Ambil nama foto dulu untuk dihapus dari folder
            $sql_img = $con->prepare("SELECT foto FROM t_kandidat WHERE id_kandidat = ?");
            $sql_img->bind_param('i', $id);
            $sql_img->execute();
            $sql_img->store_result();
            $sql_img->bind_result($foto_name);
            $sql_img->fetch();
            
            if($foto_name != ''){
                $path = '../assets/img/kandidat/'.$foto_name;
                if(file_exists($path)){
                    unlink($path); // Hapus gambar
                }
            }
            
            // Hapus data dari DB
            $sql   = $con->prepare("DELETE FROM t_kandidat WHERE id_kandidat = ?");
            $sql->bind_param('s', $id);
            $sql->execute();
            echo '<script>window.location.replace("?page=kandidat");</script>';
         }
         break;
   }
} else {
// JIKA TIDAK ADA ACTION, TAMPILKAN LIST KANDIDAT & DROPDOWN
?>
<div class="row">
   <div class="col-md-6">
      <h3>Daftar Kandidat</h3>
   </div>
   <div class="col-md-6 text-right" style="padding-top:10px;">
      <a class="btn btn-primary" href="?page=kandidat&action=tambah">Tambah Kandidat</a>
   </div>
</div>
<hr />

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Pilih Periode:</label>
            <select id="periode" class="form-control">
                <option value="">-- Periode Aktif (<?php echo $PERIODE_AKTIF; ?>) --</option>
                <?php
                // Ambil semua tahun unik dari tabel kandidat
                $q_tahun = $con->query("SELECT DISTINCT periode FROM t_kandidat ORDER BY periode DESC");
                
                // Siapkan array tahun
                $tahun_list = array();
                
                // Masukkan Periode Aktif dari Config agar selalu muncul (walaupun belum ada kandidat)
                if(!empty($PERIODE_AKTIF)){
                    $tahun_list[] = $PERIODE_AKTIF;
                }
                
                // Masukkan tahun-tahun dari database
                while($row = $q_tahun->fetch_assoc()){
                    $tahun_list[] = $row['periode'];
                }
                
                // Hapus duplikat dan urutkan
                $tahun_list = array_unique($tahun_list);
                rsort($tahun_list); // Urutkan terbaru ke terlama

                // Tampilkan dalam Option
                foreach($tahun_list as $thn) {
                    // Tandai jika sama dengan periode aktif
                    $selected = ($thn == $PERIODE_AKTIF) ? 'selected' : '';
                    echo '<option value="'.$thn.'" '.$selected.'>'.$thn.'</option>';
                }
                ?>
            </select>
        </div>
    </div>
</div>

<div id="data"></div>

<?php } // Penutup else ?>