<?php
if (!isset($_SESSION['id_admin'])) { header('location:./'); }

if (isset($_POST['update_profil'])) {
   $nama = $_POST['username'];
   $fullname = $_POST['fullname'];
   $pass = $_POST['pass'];
   
   $sql = $con->query("SELECT * FROM t_admin WHERE id_admin = '".$_SESSION['id_admin']."'")->fetch_assoc();
   
   if(password_verify($pass, $sql['password'])){
       $con->query("UPDATE t_admin SET username='$nama', fullname='$fullname' WHERE id_admin='".$_SESSION['id_admin']."'");
       $_SESSION['user'] = $fullname;
       echo "<script>alert('Profil Berhasil Diupdate!'); window.location.href='./';</script>";
   } else {
       echo "<script>alert('Password Salah!'); window.history.back();</script>";
   }
}

$sql = $con->query("SELECT * FROM t_admin WHERE id_admin = '".$_SESSION['id_admin']."'")->fetch_assoc();
?>
<h3><i class="fa fa-user"></i> Edit Profil</h3>
<hr style="border-color: rgba(255,255,255,0.2);" />

<div class="row">
   <div class="col-md-8">
        <form action="" method="post" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-3 control-label">Username</label>
                <div class="col-md-6">
                    <input type="text" name="username" value="<?php echo $sql['username']; ?>" required class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Nama Lengkap</label>
                <div class="col-md-6">
                  <input type="text" name="fullname" value="<?php echo $sql['fullname']; ?>" required class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Konfirmasi Password</label>
                <div class="col-md-6">
                  <input type="password" class="form-control" name="pass" required placeholder="Masukkan password saat ini">
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-8 col-md-offset-3">
                    <button type="submit" name="update_profil" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" onclick="window.history.go(-1)" class="btn btn-danger">Kembali</button>
                </div>
            </div>
         </form>
   </div>
</div>