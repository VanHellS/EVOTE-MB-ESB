<?php
define("BASEPATH", dirname(__FILE__));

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

$izin_masuk_vote = !empty($_SESSION['izin_masuk_vote']);
unset($_SESSION['izin_masuk_vote']);

if (!$izin_masuk_vote || !isset($_SESSION['siswa']) || trim((string) $_SESSION['siswa']) === '') {
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./index.php');
   exit;
}

require('./include/connection.php');

if (!function_exists('vote_slug_periode')) {
   function vote_slug_periode(string $periode): string
   {
      $clean = trim($periode);
      if ($clean === '') {
         return 'umum';
      }
      $clean = str_replace(['/', '\\', ' '], '-', $clean);
      $clean = preg_replace('/[^A-Za-z0-9._-]/', '', $clean);
      $clean = trim((string) $clean, '.-');
      return $clean !== '' ? $clean : 'umum';
   }
}

if (!function_exists('vote_resolve_foto')) {
   function vote_resolve_foto(string $foto_db, string $periode, string $base_dir, string $base_url): string
   {
      $foto_clean = ltrim(str_replace('\\', '/', trim($foto_db)), '/');
      $folder_p   = vote_slug_periode($periode);
      $kandidat   = [];

      if ($foto_clean !== '') {
         if (strpos($foto_clean, '/') !== false) {
            $kandidat[] = $foto_clean;
         } else {
            $kandidat[] = $folder_p . '/' . basename($foto_clean);
            $kandidat[] = basename($foto_clean);
         }
      }

      foreach ($kandidat as $rel) {
         $full = rtrim($base_dir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
         if (is_file($full)) {
            $parts = array_map('rawurlencode', explode('/', $rel));
            return rtrim($base_url, '/') . '/' . implode('/', $parts);
         }
      }

      return rtrim($base_url, '/') . '/default.png';
   }
}

$token_aktif = trim((string) ($_SESSION['token_pemilih'] ?? $_SESSION['siswa'] ?? ''));
$periode     = trim((string) ($_SESSION['periode_voting'] ?? ($PERIODE_AKTIF ?? '')));

if ($token_aktif === '' || $periode === '') {
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./index.php');
   exit;
}

// Validasi ulang token di t_pemilih, t_suara, dan t_golput sebelum menampilkan bilik suara
$cek_p = $con->prepare("SELECT id FROM t_pemilih WHERE token = ? AND periode = ? LIMIT 1");
$cek_p->bind_param('ss', $token_aktif, $periode);
$cek_p->execute();
$cek_p->store_result();
$sudah_p = $cek_p->num_rows() > 0;
$cek_p->close();

$cek_s = $con->prepare("SELECT id_suara FROM t_suara WHERE token = ? AND periode = ? LIMIT 1");
$cek_s->bind_param('ss', $token_aktif, $periode);
$cek_s->execute();
$cek_s->store_result();
$sudah_s = $cek_s->num_rows() > 0;
$cek_s->close();

$cek_g = $con->prepare("SELECT id FROM t_golput WHERE token = ? AND periode = ? LIMIT 1");
$cek_g->bind_param('ss', $token_aktif, $periode);
$cek_g->execute();
$cek_g->store_result();
$sudah_g = $cek_g->num_rows() > 0;
$cek_g->close();

if ($sudah_p || $sudah_s || $sudah_g) {
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./index.php');
   exit;
}
?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <title>E - Voting | Pilih Kandidat</title>
      <link rel="icon" type="image/png" href="/evote/assets/img/esb1.png">
      <link rel="shortcut icon" type="image/png" href="/evote/assets/img/esb1.png">
      <link rel="apple-touch-icon" href="/evote/assets/img/esb1.png">
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
      
      <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
      <link rel="stylesheet" href="./assets/css/animate.css"/>
      <link rel="stylesheet" href="./assets/font-awesome/css/font-awesome.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

      <style media="screen">
         body {
            font-family: 'Poppins', sans-serif;
            background: #011b3b !important;
            background: radial-gradient(circle at top right, #05336b 0%, #011b3b 55%, #000d1f 100%) !important;
            min-height: 100vh;
            color: #fff;
            padding-bottom: 50px;
            overflow-x: hidden;
         }

         .page-title {
             margin-top: 50px; 
             margin-bottom: 40px;
             text-align: center;
             border-bottom: 1px solid rgba(255,255,255,0.14);
             padding-bottom: 30px;
             animation: fadeInDown 1s ease;
         }

         .judul-kandidat {
             font-size: 28px;
             font-weight: 700;
             margin-bottom: 5px;
             color: #ffffff;
             text-transform: capitalize;
             text-shadow: 0 4px 10px rgba(0,0,0,0.5);
         }

         .subjudul-kandidat {
             font-size: 18px;
             font-weight: 300;
             color: #e2e8f0;
             margin-top: 0;
             margin-bottom: 20px;
         }
         
         .periode-text {
             font-size: 24px;
             font-weight: 700;
             color: #ffffff;
             letter-spacing: 2px;
             margin-bottom: 15px;
             text-transform: uppercase;
             text-shadow: 0 2px 10px rgba(255,255,255,0.2);
         }

         .timer-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.36);
            color: #ffffff;
            padding: 8px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.12);
            animation: pulse 2s infinite;
         }
         @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
         }

         .kandidat-grid {
            display: flex;
            flex-wrap: wrap;
         }
         .kandidat-grid::before,
         .kandidat-grid::after {
            display: none;
         }
         .kandidat-col {
            display: flex;
            margin-bottom: 30px;
         }
         .kandidat-col > section {
            display: flex;
            width: 100%;
         }

         .card-glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            padding: 20px;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
         }
         .card-glass:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.38);
         }
         .img-container {
            width: 100%; height: 300px; border-radius: 15px; overflow: hidden; margin-bottom: 15px; position: relative; flex-shrink: 0; border: 1px solid rgba(255, 255, 255, 0.16);
         }
         .img-kandidat { width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: transform 0.5s ease; }
         .card-glass:hover .img-kandidat { transform: scale(1.1); }
         .nama-kandidat { font-size: 20px; font-weight: 700; margin: 10px 0 16px; color: #fff; text-transform: uppercase; letter-spacing: 0.8px; line-height: 1.35; overflow-wrap: anywhere; }
         .nomor-urut {
             position: absolute; top: 10px; left: 10px; background: rgba(255, 255, 255, 0.22); border: 1px solid rgba(255, 255, 255, 0.5); color: #fff;
             width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
             font-weight: bold; font-size: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); z-index: 2;
         }
         
         .btn-vote { width: 100%; padding: 12px; border-radius: 50px; font-weight: 600; text-transform: uppercase; margin-top: auto; transition: 0.3s; border: none; }
         .btn-pilih { background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.42); color: #fff; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25); }
         .btn-pilih:hover { transform: translateY(-2px); background: rgba(255, 255, 255, 0.26); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35); color: #fff; }

         .modal-content { background: rgba(11, 34, 64, 0.96); backdrop-filter: blur(10px); color: #fff; border: 1px solid rgba(255,255,255,0.22); border-radius: 20px; }
         .modal-header { border-bottom: 1px solid rgba(255,255,255,0.14); }
         .modal-footer { border-top: 1px solid rgba(255,255,255,0.14); }
         .close { color: #fff; opacity: 0.85; text-shadow: none; }
         .table-detail td { border: none !important; padding: 8px 0; vertical-align: top; color: #f1f5f9; }
         .label-detail { color: #ffffff; font-weight: 600; width: 80px; }

         @media (max-width: 991px) {
            .kandidat-grid {
               display: block;
            }
            .kandidat-col {
               display: block;
            }
            .kandidat-col > section,
            .card-glass {
               height: auto;
            }
         }
      </style>
   </head>
   <body>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
      <script>
         var url = "./golput.php"; 
         var count = <?php echo (isset($DURASI_VOTE) && $DURASI_VOTE > 0) ? (int) $DURASI_VOTE : 45; ?>;
         function countDown() {
            if (count > 0) {
               count--;
               var waktu = count + 1;
               $('#timer-text').html(waktu + ' Detik');
               setTimeout("countDown()", 1000);
            } else {
               window.location.href = url;
            }
         }
         countDown();
      </script>

      <div class="container">
         <?php
         $sql = $con->prepare("SELECT id_kandidat, no_urut, nama_calon, foto, visi, misi, periode FROM t_kandidat WHERE periode = ? ORDER BY no_urut ASC, id_kandidat ASC") or die($con->error);
         $sql->bind_param('s', $periode);
         $sql->execute();
         $sql->store_result();
         
         if ($sql->num_rows() > 0) {
            $numb = $sql->num_rows();
         ?>
            <div class="text-center page-title wow fadeInDown" data-wow-delay="0.2s">
               <div class="judul-kandidat">Daftar Kandidat Ketua Umum</div>
               <div class="subjudul-kandidat">Marching Band Ekalavya Suara Brawijaya</div>
               <div class="periode-text">PERIODE <?php echo htmlspecialchars($periode, ENT_QUOTES); ?></div>
               <div class="timer-badge">
                   <i class="fa fa-clock-o" style="color:#ffffff;"></i> Sisa Waktu: <span id="timer-text">...</span>
               </div>
            </div>

            <div class="row">
               <div class="col-md-10 col-md-offset-1 kandidat-grid">
               <?php
                  $sql->bind_result($id, $no_urut, $nama, $foto, $visi, $misi, $kandidat_periode);
                  for ($i = 1; $i <= $numb; $i++) {
                     $sql->fetch();
                     $url_foto = vote_resolve_foto((string) $foto, (string) $kandidat_periode, __DIR__ . '/assets/img/kandidat', './assets/img/kandidat');
               ?>       
                  <div class="col-md-4 text-center kandidat-col">
                    <section class="wow zoomIn" data-wow-delay="<?php echo $i * 0.2; ?>s">
                      <div class="card-glass">
                        <div class="nomor-urut"><?php echo (int) $no_urut; ?></div>
                        <div class="img-container">
                           <img src="<?php echo htmlspecialchars($url_foto, ENT_QUOTES); ?>" class="img-kandidat" alt="<?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?>">
                        </div>
                        <h3 class="nama-kandidat"><?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?></h3>
                        <a data-toggle="modal" href="#Modal<?php echo (int) $id; ?>" class="btn btn-vote btn-pilih">
                           <i class="fa fa-check-circle" style="color:#ffffff;"></i> Lihat & Pilih
                        </a>
                      </div>
                    </section>
                  </div>

                  <div class="modal fade" id="Modal<?php echo (int) $id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                     <div class="modal-dialog">
                        <div class="modal-content">
                           <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title text-center" style="font-weight:700; color:#ffffff;">PROFIL KANDIDAT KETUA UMUM</h4>
                           </div>
                           <div class="modal-body">
                              <div class="row">
                                 <div class="col-md-5">
                                    <img src="<?php echo htmlspecialchars($url_foto, ENT_QUOTES); ?>" class="img-responsive" style="border-radius:10px; margin-bottom:10px; border:1px solid rgba(255,255,255,0.22);" alt="<?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?>">
                                 </div>
                                 <div class="col-md-7 text-left">
                                    <h3 style="margin-top:0; font-weight:700; color:#ffffff; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);"><?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?></h3>
                                    <hr style="border-color:rgba(255,255,255,0.18);">
                                    <table class="table-detail" width="100%">
                                       <tr><td class="label-detail">Visi</td><td>: <?php echo nl2br(htmlspecialchars((string) $visi, ENT_QUOTES)); ?></td></tr>
                                       <tr><td class="label-detail">Misi</td><td>: <?php echo nl2br(htmlspecialchars((string) $misi, ENT_QUOTES)); ?></td></tr>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="modal-footer">
                              <a href="./submit.php?id=<?php echo (int) $id; ?>" class="btn btn-lg btn-block" style="border-radius:50px; font-weight:bold; background: rgba(255, 255, 255, 0.2); border:1px solid rgba(255, 255, 255, 0.45); color:#ffffff;">
                                 BERI SUARA
                              </a>
                              <button type="button" class="btn btn-default btn-block" data-dismiss="modal" style="border-radius:50px; background:transparent; color:#e2e8f0; border:1px solid rgba(255,255,255,0.28);">Kembali</button>
                           </div>
                        </div>
                     </div>
                  </div>                  
               <?php } ?>
               </div>
            </div>

         <?php
         } else {
            echo '<div class="col-md-6 col-md-offset-3" style="padding-top:100px;">
                     <div class="card-glass text-center">
                        <i class="fa fa-info-circle fa-5x" style="color:#ffffff; margin-bottom:20px;"></i>
                        <h2 style="color:#ffffff;">Belum Ada Kandidat</h2>
                        <p style="color:#e2e8f0;">Tidak ada data kandidat untuk periode '.htmlspecialchars($periode, ENT_QUOTES).'</p>
                        <a href="./" class="btn btn-vote btn-pilih">Kembali</a>
                     </div>
                  </div>';
            unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
         }
         $sql->close();
         ?>
      </div>
      
      <script type="text/javascript" src="./assets/js/jquery.js"></script>
      <script type="text/javascript" src="./assets/js/wow.js"></script>
      <script src="./assets/js/bootstrap.min.js"></script>
      <script type="text/javascript">new WOW().init();</script>
   </body>
</html>