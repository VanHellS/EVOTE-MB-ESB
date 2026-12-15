<?php
if (!isset($_SESSION['id_admin'])) { header('location:./'); }

if (isset($_POST['update_pass'])) {
    $lama = $_POST['lama'];
    $baru = password_hash($_POST['baru'], PASSWORD_BCRYPT);
    
    $sql = $con->query("SELECT * FROM t_admin WHERE id_admin = '".$_SESSION['id_admin']."'")->fetch_assoc();
    
    if(password_verify($lama, $sql['password'])){
        $con->query("UPDATE t_admin SET password='$baru' WHERE id_admin='".$_SESSION['id_admin']."'");
        echo "<script>alert('Password Berhasil Diganti! Silakan Login Ulang.'); window.location.href='?page=logout';</script>";
    } else {
        echo "<script>alert('Password Lama Salah!'); window.history.back();</script>";
    }
}
?>

<style>
    .pass-glass-panel {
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

<div class="pass-glass-panel">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-lock" style="color: #ffffff;"></i> Ganti Password</h3>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <div class="row">
        <div class="col-md-8">
            <form action="" method="post" class="form-horizontal">
                <div class="form-group">
                    <label class="col-sm-3 control-label">Password Lama</label>
                    <div class="col-md-6">
                        <input type="password" class="form-control" name="lama" required placeholder="******" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Password Baru</label>
                    <div class="col-md-6">
                        <input type="password" class="form-control" name="baru" required placeholder="******" />
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <div class="col-md-8 col-md-offset-3">
                        <button type="submit" name="update_pass" class="btn btn-primary"><i class="fa fa-save"></i> Ganti Password</button>
                        <button type="button" onclick="window.history.go(-1)" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Kembali</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>