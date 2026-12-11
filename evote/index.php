<?php
define('BASEPATH', dirname(__FILE__));
session_start();

// Jika sudah login, langsung ke halaman vote
if (isset($_SESSION['siswa'])) {
   header('location:./vote.php');
   exit;
}

require('include/connection.php');

// --- LOGIKA PEMROSESAN LOGIN ---
if (isset($_POST['submit'])) {

   $nis     = strip_tags($_POST['nis']);
   $periode = $PERIODE_AKTIF; 

   // 1. Cek Apakah Sudah Memilih
   $cek = $con->prepare("SELECT * FROM t_pemilih WHERE nis = ? && periode = ?") or die($con->error);
   $cek->bind_param('ss', $nis, $periode);
   $cek->execute();
   $cek->store_result();

   if ($cek->num_rows() > 0) {
      // Simpan Error ke Session lalu Refresh Halaman
      $_SESSION['pesan_alert'] = [
          'type' => 'info',
          'title' => 'Sudah Memilih',
          'text' => 'Anda sudah memberikan suara sebelumnya untuk periode ini.'
      ];
      header('Location: ./'); // Redirect untuk membuang data POST
      exit;

   } else {
      // 2. Cek Apakah Golput
      $gp = $con->prepare("SELECT * FROM t_golput WHERE nis = ? && periode = ?") or die($con->error);
      $gp->bind_param('ss', $nis, $periode);
      $gp->execute();
      $gp->store_result();

      if ($gp->num_rows() > 0) {
            
            $_SESSION['pesan_alert'] = [
                'type' => 'warning',
                'title' => 'Status Golput',
                'text' => 'Anda tercatat golput (waktu habis) dan tidak dapat memilih lagi.'
            ];
            header('Location: ./');
            exit;

      } else {
            // 3. Cek Validasi User (NIS Ada & Hak Pilih Y)
            $sql = $con->prepare("SELECT * FROM t_user WHERE id_user = ? && pemilih = 'Y'") or die($con->error);
            $sql->bind_param('s', $nis);
            $sql->execute();
            $sql->store_result();

            if ($sql->num_rows() > 0 ) {
               $sql->bind_result($id, $user, $kelas, $jk, $pemilih);
               $sql->fetch();

               $_SESSION['siswa'] = $id;
               header('location:./vote.php');
               exit;

            } else {

               $_SESSION['pesan_alert'] = [
                   'type' => 'error',
                   'title' => 'Akses Ditolak',
                   'text' => 'NIS tidak ditemukan atau Anda tidak memiliki hak pilih.'
               ];
               header('Location: ./');
               exit;

            }
      }
   }
}

// --- LOGIKA MENAMPILKAN PESAN (VIEW) ---
// Bagian ini dijalankan SETELAH redirect, sehingga aman dari refresh.
$alert_script = "";
if (isset($_SESSION['pesan_alert'])) {
    $type = $_SESSION['pesan_alert']['type'];
    $title = $_SESSION['pesan_alert']['title'];
    $text = $_SESSION['pesan_alert']['text'];
    
    // Siapkan Script SweetAlert
    $alert_script = "
    <script>
        Swal.fire({
            icon: '$type',
            title: '$title',
            text: '$text',
            background: 'rgba(255, 255, 255, 0.9)',
            backdrop: `rgba(0,0,123,0.4)`,
            confirmButtonColor: '#022044',
            confirmButtonText: 'OK'
        });
    </script>";

    // Hapus pesan dari session agar tidak muncul terus
    unset($_SESSION['pesan_alert']);
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E - Voting | Marching Band ESB</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #022044 0%, #000c1a 100%);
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