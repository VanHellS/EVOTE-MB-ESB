<?php
if(!isset($_SESSION['id_admin'])) { header('location: ./'); }

if(isset($_POST['simpan_config'])){
   $p = $_POST['periode'];
   $w = $_POST['waktu'];
   $con->query("UPDATE t_konfigurasi SET nilai_konfig = '$p' WHERE nama_konfig = 'periode_aktif'");
   $con->query("UPDATE t_konfigurasi SET nilai_konfig = '$w' WHERE nama_konfig = 'waktu_vote'");
   echo '<script>alert("Pengaturan Berhasil Disimpan!"); window.location.replace("?page=setting");</script>';
}
?>
<h3><i class="fa fa-gears"></i> Pengaturan Sistem</h3>
<hr style="border-color: rgba(255,255,255,0.2);" />

<div class="row">
    <div class="col-md-8">
        <form action="" method="post" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-4 control-label">Periode Aktif</label>
                <div class="col-md-8">
                    <input type="text" class="form-control" name="periode" value="<?php echo $PERIODE_AKTIF; ?>" required placeholder="Contoh: 2026/2027" />
                    <p class="help-block" style="color:#aaa; font-weight:300;">Format: TAHUN/TAHUN</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Durasi Vote (Detik)</label>
                <div class="col-md-8">
                    <input type="number" class="form-control" name="waktu" value="<?php echo $DURASI_VOTE; ?>" required />
                    <p class="help-block" style="color:#aaa; font-weight:300;">Waktu hitung mundur per pemilih.</p>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-8 col-md-offset-4">
                    <button type="submit" name="simpan_config" class="btn btn-primary">Simpan Pengaturan</button>
                </div>
            </div>
        </form>
    </div>
</div>