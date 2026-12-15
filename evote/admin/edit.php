<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ./');
   exit;
}

$id_admin = (int) $_SESSION['id_admin'];

$stmt = $con->prepare("SELECT username, password FROM t_admin WHERE id_admin = ? LIMIT 1") or die($con->error);
$stmt->bind_param('i', $id_admin);
$stmt->execute();
$stmt->bind_result($username_db, $password_db);
$stmt->fetch();
$stmt->close();

$username_tampil = !empty($username_db) ? $username_db : ($_SESSION['user'] ?? 'admin');

if (isset($_POST['simpan_profil'])) {
   $username_baru = trim($_POST['username'] ?? '');
   $pass_konfirm  = $_POST['password_konfirmasi'] ?? '';

   if ($username_baru === '') {
      echo '<script>alert("Username tidak boleh kosong!"); window.history.back();</script>';
      exit;
   }

   if ($pass_konfirm === '' || !password_verify($pass_konfirm, (string) $password_db)) {
      echo '<script>alert("Konfirmasi password saat ini salah!"); window.history.back();</script>';
      exit;
   }

   $cek = $con->prepare("SELECT id_admin FROM t_admin WHERE username = ? AND id_admin <> ? LIMIT 1");
   $cek->bind_param('si', $username_baru, $id_admin);
   $cek->execute();
   $cek->store_result();
   if ($cek->num_rows > 0) {
      $cek->close();
      echo '<script>alert("Username sudah digunakan!"); window.history.back();</script>';
      exit;
   }
   $cek->close();

   $upd = $con->prepare("UPDATE t_admin SET username = ? WHERE id_admin = ?") or die($con->error);
   $upd->bind_param('si', $username_baru, $id_admin);
   if ($upd->execute()) {
      $_SESSION['user'] = $username_baru;
      $upd->close();
      echo '<script>alert("Profil berhasil diperbarui!"); window.location.replace("?page=edit_profil");</script>';
      exit;
   }
   $upd->close();
   echo '<script>alert("Gagal memperbarui profil!"); window.history.back();</script>';
   exit;
}
?>

<style>
   .profil-glass-panel {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 25px;
      padding: 28px 30px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
      color: #ffffff;
      margin-top: 10px;
   }
</style>

<div class="profil-glass-panel">
   <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-user" style="color: #ffffff;"></i> Edit Profil</h3>
   <hr style="border-color: rgba(255, 255, 255, 0.14);" />

   <div class="row">
      <div class="col-md-8">
         <form action="" method="post" class="form-horizontal">
            <div class="form-group">
               <label class="col-sm-4 control-label">Username</label>
               <div class="col-md-8">
                  <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username_tampil, ENT_QUOTES); ?>" required autocomplete="off" />
               </div>
            </div>

            <div class="form-group">
               <label class="col-sm-4 control-label">Konfirmasi Password</label>
               <div class="col-md-8">
                  <input type="password" name="password_konfirmasi" class="form-control" placeholder="Masukkan password saat ini" required />
               </div>
            </div>

            <div class="form-group" style="padding-top: 10px; margin-bottom: 0;">
               <div class="col-md-8 col-md-offset-4">
                  <button type="submit" name="simpan_profil" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                  <a href="./" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Kembali</a>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>