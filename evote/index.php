<?php
define('BASEPATH', dirname(__FILE__));

if (session_status() === PHP_SESSION_NONE) {
   $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');

   session_set_cookie_params([
       'lifetime' => 0,
       'path'     => '/',
       'domain'   => '',
       'secure'   => $isHttps,
       'httponly' => true,
       'samesite' => 'Lax'
   ]);
   session_start();
}

require('include/connection.php');

// --- LOGIKA PEMROSESAN LOGIN ---
if (isset($_POST['submit'])) {

   $token   = trim(strip_tags((string) ($_POST['nis'] ?? $_POST['token'] ?? '')));
   $periode = trim((string) ($PERIODE_AKTIF ?? ''));

   if ($token === '') {
      $_SESSION['pesan_alert'] = [
          'type'  => 'warning',
          'title' => 'Token Kosong',
          'text'  => 'Silakan masukkan token pemilih terlebih dahulu.'
      ];
      header('Location: ./');
      exit;
   }

   // 1. Cek Apakah Sudah Memilih pada periode aktif (t_pemilih)
   $cek = $con->prepare("SELECT id FROM t_pemilih WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
   $cek->bind_param('ss', $token, $periode);
   $cek->execute();
   $cek->store_result();
   $sudah_pemilih = $cek->num_rows() > 0;
   $cek->close();

   // Cek juga di t_suara untuk memastikan suara belum tercatat pada periode aktif
   $cek_suara = $con->prepare("SELECT id_suara FROM t_suara WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
   $cek_suara->bind_param('ss', $token, $periode);
   $cek_suara->execute();
   $cek_suara->store_result();
   $sudah_suara = $cek_suara->num_rows() > 0;
   $cek_suara->close();

   if ($sudah_pemilih || $sudah_suara) {
      $_SESSION['pesan_alert'] = [
          'type'  => 'info',
          'title' => 'Sudah Memilih',
          'text'  => 'Anda sudah memberikan suara sebelumnya untuk periode ini.'
      ];
      header('Location: ./');
      exit;
   }

   // 2. Cek Apakah Golput pada periode aktif
   $gp = $con->prepare("SELECT id FROM t_golput WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
   $gp->bind_param('ss', $token, $periode);
   $gp->execute();
   $gp->store_result();
   $sudah_golput = $gp->num_rows() > 0;
   $gp->close();

   if ($sudah_golput) {
      $_SESSION['pesan_alert'] = [
          'type'  => 'warning',
          'title' => 'Status Golput',
          'text'  => 'Anda tercatat golput (waktu habis) dan tidak dapat memilih lagi.'
      ];
      header('Location: ./');
      exit;
   }

   // 3. Cek Validasi Token pada t_user sesuai periode aktif & hak pilih Y
   $sql = $con->prepare("SELECT id_user, fullname, id_kelas, jk, pemilih FROM t_user WHERE id_user = ? AND periode = ? AND pemilih = 'Y' LIMIT 1") or die($con->error);
   $sql->bind_param('ss', $token, $periode);
   $sql->execute();
   $sql->store_result();

   if ($sql->num_rows() > 0) {
      $sql->bind_result($id, $user, $kelas, $jk, $pemilih);
      $sql->fetch();
      $sql->close();

      session_regenerate_id(true);
      $_SESSION['siswa'] = $id;
      $_SESSION['token_pemilih'] = $id;
      $_SESSION['periode_voting'] = $periode;
      $_SESSION['izin_masuk_vote'] = true;
      header('location:./vote.php');
      exit;
   }
   $sql->close();

   $_SESSION['pesan_alert'] = [
       'type'  => 'error',
       'title' => 'Akses Ditolak',
       'text'  => 'Token tidak ditemukan pada periode aktif ini atau Anda tidak memiliki hak pilih.'
   ];
   header('Location: ./');
   exit;
}

// --- LOGIKA MENAMPILKAN PESAN (VIEW) ---
$alert_script = "";
if (isset($_SESSION['pesan_alert'])) {
    $type  = $_SESSION['pesan_alert']['type'];
    $title = $_SESSION['pesan_alert']['title'];
    $text  = $_SESSION['pesan_alert']['text'];

    $alert_script = "
    <script>
        Swal.fire({
            icon: '$type',
            title: '$title',
            text: '$text',
            background: 'rgba(255, 255, 255, 0.96)',
            backdrop: `rgba(255, 255, 255, 0.22)`,
            confirmButtonColor: '#022044',
            confirmButtonText: 'OK'
        });
    </script>";

    unset($_SESSION['pesan_alert']);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E - Voting | Marching Band ESB</title>
        <link rel="icon" type="image/png" href="/evote/assets/img/esb1.png">
        <link rel="shortcut icon" type="image/png" href="/evote/assets/img/esb1.png">
        <link rel="apple-touch-icon" href="/evote/assets/img/esb1.png">
        
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Poppins', sans-serif;
                background: radial-gradient(circle at top right, #05336b 0%, #011b3b 55%, #000d1f 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                overflow-x: hidden;
            }
            .main-container {
                width: 100%;
                max-width: 1000px;
                padding: 20px;
            }
        </style>
    </head>
    <body>
        
        <div class="main-container">
            <?php
            if (isset($_GET['page'])) {
                switch ($_GET['page']) {
                    case 'thanks': include('./thanks.php'); break;
                    case 'sorry': include('./sorry.php'); break;
                    default: include('./form.php'); break;
                }
            } else {
                include('./form.php');
            }
            ?>
        </div>

        <?php echo $alert_script; ?>

    </body>
</html>