<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <title>Profil Calon ~ E - Voting</title>
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
      
      <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
      <link rel="stylesheet" href="./assets/css/animate.css"/>
      <link rel="stylesheet" href="./assets/font-awesome/css/font-awesome.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

      <style type="text/css">
         /* GLOBAL STYLE (NAVY THEME) */
         body {
            font-family: 'Poppins', sans-serif;
            background: #011b3b !important;
            background: radial-gradient(circle at center, #022a5b 0%, #011b3b 100%) !important;
            min-height: 100vh;
            color: #fff;
            padding-bottom: 50px;
         }

         /* GLASS CARD */
         .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 25px;
            padding: 40px;
            margin-top: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: fadeIn 1s ease;
         }

         /* HEADER */
         h2.page-title {
             font-weight: 700;
             text-transform: uppercase;
             letter-spacing: 2px;
             text-align: center;
             margin-bottom: 30px;
             text-shadow: 0 4px 10px rgba(0,0,0,0.5);
             color: #ffffff;
         }

         /* FOTO */
         .img-detail {
            width: 100%;
            max-width: 300px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 2px solid rgba(255,255,255,0.28);
            transition: transform 0.3s;
         }
         .img-detail:hover {
            transform: scale(1.05);
         }

         /* TABLE */
         .table-transparent {
             background: transparent !important;
             color: #f1f5f9;
             font-size: 16px;
         }
         .table-transparent td {
             border-top: 1px solid rgba(255,255,255,0.14) !important;
             padding: 15px 5px !important;
         }
         .label-detail {
             font-weight: 600;
             color: #ffffff;
             width: 150px;
         }

         /* BUTTONS */
         .btn-action {
             border-radius: 50px;
             padding: 12px 30px;
             font-weight: 600;
             text-transform: uppercase;
             letter-spacing: 1px;
             transition: 0.3s;
             margin-right: 10px;
         }
         .btn-back {
             background: rgba(255,255,255,0.1);
             color: #ffffff;
             border: 1px solid rgba(255,255,255,0.28);
         }
         .btn-back:hover {
             background: rgba(255,255,255,0.22);
             color: #ffffff;
         }
         .btn-vote {
             background: rgba(255,255,255,0.18);
             border: 1px solid rgba(255,255,255,0.42);
             color: #ffffff;
             box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
         }
         .btn-vote:hover {
             transform: translateY(-3px);
             background: rgba(255,255,255,0.26);
             box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
             color: #ffffff;
         }
      </style>
   </head>
   <body>
      <div class="container">
         
         <?php
         define('BASEPATH', dirname(__FILE__));
         session_start();

         if(!isset($_SESSION['siswa'])) {
            header('location:./');
         }

         if(isset($_GET['id'])) {

            require('./include/connection.php');

            $sql = $con->prepare("SELECT * FROM t_kandidat WHERE id_kandidat = ?") or die($con->error);
            $sql->bind_param('i', $_GET['id']);
            $sql->execute();
            $sql->store_result();
            $sql->bind_result($id, $nama, $foto, $visi, $misi, $periode);
            $sql->fetch();
            ?>
            
            <div class="glass-panel">
                <h2 class="page-title">Profil Calon Ketua Umum</h2>
                
                <div class="row">
                   <div class="col-md-4 text-center">
                       <img src="./assets/img/kandidat/<?php echo htmlspecialchars((string) $foto, ENT_QUOTES); ?>" class="img-detail" alt="<?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?>">
                   </div>

                   <div class="col-md-8">
                      <h3 style="color:#ffffff; font-weight:700; text-transform:uppercase; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); margin-top:0;">
                          <?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?>
                      </h3>
                      
                      <table class="table table-transparent">
                         <tr>
                            <td class="label-detail">Visi</td>
                            <td>: <?php echo nl2br(htmlspecialchars((string) $visi, ENT_QUOTES)); ?></td>
                         </tr>
                         <tr>
                            <td class="label-detail">Misi</td>
                            <td>: <?php echo nl2br(htmlspecialchars((string) $misi, ENT_QUOTES)); ?></td>
                         </tr>
                         <tr>
                            <td class="label-detail">Periode</td>
                            <td>: <span style="color:#ffffff; font-weight:bold;"><?php echo htmlspecialchars((string) $periode, ENT_QUOTES); ?></span></td>
                         </tr>
                      </table>
                      
                      <div style="margin-top:20px;">
                         <button type="button" onclick="window.history.go(-1)" class="btn btn-action btn-back">
                             <i class="fa fa-arrow-left" style="color:#ffffff;"></i> Kembali
                         </button>
                         <a href="./submit.php?id=<?php echo (int) $id; ?>" class="btn btn-action btn-vote">
                             <i class="fa fa-check-circle" style="color:#ffffff;"></i> Beri Suara
                         </a>
                      </div>
                   </div>
                </div>
            </div>

            <?php

         } else {
            header('location: ./');
         }
         ?>
      </div>
   </body>
</html>