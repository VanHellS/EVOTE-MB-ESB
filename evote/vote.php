<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if(!isset($_SESSION['siswa'])) {
   header('location:./index.php');
}

// Panggil Koneksi
require('./include/connection.php'); 
?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <title>E - Voting | Pilih Kandidat</title>
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
      
      <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
      <link rel="stylesheet" href="./assets/css/animate.css"/>
      <link rel="stylesheet" href="./assets/font-awesome/css/font-awesome.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

      <style media="screen">
         /* --- 1. GLOBAL STYLE --- */
         body {
            font-family: 'Poppins', sans-serif;
            background: #011b3b !important;
            background: radial-gradient(circle at center, #022a5b 0%, #011b3b 100%) !important;
            min-height: 100vh;
            color: #fff;
            padding-bottom: 50px;
            overflow-x: hidden;
         }

         /* --- 2. JUDUL HALAMAN --- */
         .page-title {
             margin-top: 50px; 
             margin-bottom: 40px;
             text-align: center;
             border-bottom: 1px solid rgba(255,255,255,0.1);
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
             color: #dcdcdc;
             margin-top: 0;
             margin-bottom: 20px;
         }
         
         .periode-text {
             font-size: 24px;
             font-weight: 700;
             color: #FFFF00; /* Kuning Cerah */
             letter-spacing: 2px;
             margin-bottom: 15px;
             text-transform: uppercase;
             text-shadow: none; 
         }

         /* --- 3. TIMER --- */
         .timer-badge {
            display: inline-block;
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.4);
            color: #ff6b6b;
            padding: 8px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(220, 53, 69, 0.1);
            animation: pulse 2s infinite;
         }
         @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
         }

         /* --- 4. KARTU KANDIDAT --- */
         .card-glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
         }
         .card-glass:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
         }
         .img-container {
            width: 100%; height: 300px; border-radius: 15px; overflow: hidden; margin-bottom: 15px; position: relative;
         }
         .img-kandidat { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
         .card-glass:hover .img-kandidat { transform: scale(1.1); }
         .nama-kandidat { font-size: 22px; font-weight: 700; margin: 10px 0; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
         .nomor-urut {
             position: absolute; top: 10px; left: 10px; background: linear-gradient(135deg, #d31027, #ea384d); color: #fff;
             width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
             font-weight: bold; font-size: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); z-index: 2;
         }
         
         .btn-vote { width: 100%; padding: 12px; border-radius: 50px; font-weight: 600; text-transform: uppercase; margin-top: 10px; transition: 0.3s; border: none; }
         .btn-pilih { background: linear-gradient(90deg, #11998e, #38ef7d); color: #fff; box-shadow: 0 5px 15px rgba(56, 239, 125, 0.3); }
         .btn-pilih:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(56, 239, 125, 0.5); color: #fff; }

         /* --- 5. MODAL (POP UP) --- */
         .modal-content { background: rgba(20, 30, 48, 0.95); backdrop-filter: blur(10px); color: #fff; border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; }
         .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
         .modal-footer { border-top: 1px solid rgba(255,255,255,0.1); }
         .close { color: #fff; opacity: 0.8; text-shadow: none; }
         .table-detail td { border: none !important; padding: 8px 0; vertical-align: top; color: #ddd; }
         .label-detail { color: #81ecec; font-weight: 600; width: 80px; }
      </style>
   </head>
   <body>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
      <script>
         var url = "./golput.php"; 
         var count = <?php echo (isset($DURASI_VOTE) && $DURASI_VOTE > 0) ? $DURASI_VOTE : 45; ?>;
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
         $periode = $PERIODE_AKTIF;
         $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
         $sql->bind_param('s', $periode);
         $sql->execute();
         $sql->store_result();
         
         if ($sql->num_rows() > 0) {
            $numb = $sql->num_rows();
         ?>
            <div class="text-center page-title wow fadeInDown" data-wow-delay="0.2s">
               <div class="judul-kandidat">Daftar Kandidat Ketua Umum</div>
               <div class="subjudul-kandidat">Marching Band Ekalavya Suara Brawijaya</div>
               <div class="periode-text">PERIODE <?php echo $periode; ?></div>
               <div class="timer-badge">
                   Sisa Waktu: <span id="timer-text">...</span>
               </div>
            </div>

            <div class="row">
               <div class="col-md-10 col-md-offset-1">
               <?php
                  for ($i = 1; $i <= $numb; $i++) {
                     $sql->bind_result($id, $nama, $foto, $visi, $misi, $kandidat_periode);
                     $sql->fetch();
               ?>       
                  <div class="col-md-4 text-center">
                    <section class="wow zoomIn" data-wow-delay="<?php echo $i * 0.2; ?>s">
                      <div class="card-glass">
                        <div class="nomor-urut"><?php echo $i; ?></div>
                        <div class="img-container">
                           <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img-kandidat" alt="Foto Kandidat">
                        </div>
                        <h3 class="nama-kandidat"><?php echo $nama; ?></h3>
                        <a data-toggle="modal" href="#Modal<?php echo $id; ?>" class="btn btn-vote btn-pilih">
                           <i class="fa fa-check-circle"></i> Lihat & Pilih
                        </a>
                      </div>
                    </section>
                  </div>

                  <div class="modal fade" id="Modal<?php echo $id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                     <div class="modal-dialog">
                        <div class="modal-content">
                           <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              
                              <h4 class="modal-title text-center" style="font-weight:700;">PROFIL KANDIDAT KETUA UMUM</h4>
                           
                           </div>
                           <div class="modal-body">
                              <div class="row">
                                 <div class="col-md-5">
                                    <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img-responsive" style="border-radius:10px; margin-bottom:10px;">
                                 </div>
                                 <div class="col-md-7 text-left">
                                    <h3 style="margin-top:0; font-weight:700; color:#FFFF00; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);"><?php echo $nama; ?></h3>
                                    <hr style="border-color:rgba(255,255,255,0.2);">
                                    <table class="table-detail" width="100%">
                                       <tr><td class="label-detail">Visi</td><td>: <?php echo nl2br($visi); ?></td></tr>
                                       <tr><td class="label-detail">Misi</td><td>: <?php echo nl2br($misi); ?></td></tr>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="modal-footer">
                              
                              <a href="./submit.php?id=<?php echo $id; ?>" class="btn btn-success btn-lg btn-block" style="border-radius:50px; font-weight:bold; background: linear-gradient(90deg, #11998e, #38ef7d); border:none;">
                                 BERI SUARA
                              </a>
                              
                              <button type="button" class="btn btn-default btn-block" data-dismiss="modal" style="border-radius:50px; background:transparent; color:#ccc; border:1px solid #555;">Kembali</button>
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
                        <i class="fa fa-info-circle fa-5x" style="color:#f39c12; margin-bottom:20px;"></i>
                        <h2>Belum Ada Kandidat</h2>
                        <p>Tidak ada data kandidat untuk periode '.$periode.'</p>
                        <a href="./" class="btn btn-warning btn-vote">Kembali</a>
                     </div>
                  </div>';
            unset($_SESSION['siswa']);
         }
         ?>
      </div>
      
      <script type="text/javascript" src="./assets/js/jquery.js"></script>
      <script type="text/javascript" src="./assets/js/wow.js"></script>
      <script src="./assets/js/bootstrap.min.js"></script>
      <script type="text/javascript">new WOW().init();</script>
   </body>
</html>