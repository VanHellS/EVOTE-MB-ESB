<?php
define("BASEPATH", dirname(__FILE__));
session_start();
if(!isset($_SESSION['siswa'])) {
   header('location:./index.php');
}

?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <title>E - Voting</title>
      <link rel="stylesheet" href="./assets/css/bootstrap.min.css"/>
      <link rel="stylesheet" href="./assets/css/animate.css"/>
      <link rel="stylesheet" href="./assets/font-awesome/css/font-awesome.min.css">
      <link rel="stylesheet" href="./assets/css/AdminLTE.min.css">
      <link rel="stylesheet" href="./assets/css/skins/_all-skins.min.css">
      <style media="screen">
         body {
            background-color: #011b3b;
            color:#fff;
         }
         .img {
            width: 250px; /* Lebar tetap */
            height: 250px; /* Tinggi tetap */
            object-fit: cover; /* Memastikan gambar memenuhi kotak tanpa merusak proporsi */
            border-radius: 5px; /* Opsional, untuk sudut melengkung */
            overflow: hidden; /* Opsional, untuk mencegah overflow jika ada */   
         }

         .button.success {
           background-color: #059f3e;
           color: #ebebeb;
         }

         .button.success:hover, .button.success:focus {
            background-color: #22bb5b;
            color: #fefefe;
         }
         .nama {
           position:absolute;
           background: rgba(35, 35, 35, 0.624);
           width: 196px;
           top: 178px;
           font-size:16px;
           padding:3px 0px;
         }
      </style>
   </head>
   <body>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
      <script>
         var url = "./golput.php"; // membuat url tujuan
         var count = 21; // membuat hitungan kedalam detik
         function countDown() {
            if (count > 0) {
               count--;
               var waktu = count + 1;
               $('#msg').html('Sisa waktu anda: ' + waktu + ' detik'+'<i>');
               setTimeout("countDown()", 1000);
            } else {
               window.location.href = url;
            }
         }
         countDown();
      </script>
      <div class="container">
         <?php
         require('./include/connection.php');

         $thn     = date('Y');
         $dpn     = date('Y') + 1;
         $periode = $thn.'/'.$dpn;

         $sql = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
         $sql->bind_param('s', $periode);
         $sql->execute();
         $sql->store_result();
         if ($sql->num_rows() > 0) {
            $numb = $sql->num_rows();
            echo '<div class="text-center" style="padding-top:20px;">
                     <h1>Daftar Kandidat Ketua Umum</h1>
                     <h2>Marching Band Ekalavya Suara Brawijaya</h2>
                     <h2>Periode '.$periode.'</h2>
                     <div id="msg" style = "font-size: 20px" ></div>
                  </div>
                  <hr />';

            echo '<div class="row">';

            echo '<div class="col-md-10 col-md-offset-1">';

               for ($i = 1; $i <= $numb; $i++) {
                  $sql->bind_result($id, $nama, $foto, $visi, $misi, $periode);
                  $sql->fetch();
         ?>       
                  <div class="col-md-4 text-center" >
                    <section class="wow fadeInDown" data-wow-delay="<?php echo $i; ?>s">
                      <div class="thumbnail">  
                        <div class="text-center">
                           <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img">
                           <p class="nama"><?php echo $nama; ?></p>
                           <div class="caption">
                              <!-- 
                              <a href="./detail.php?id=<?php echo $id; ?>" class="btn btn-warning btn-block">Lihat Visi Misi</a>
                              -->
                              <!--<a href="./submit.php?id=<?php echo $id; ?>" class="btn btn-success btn-block">Beri Suara</a>-->
                              <a data-toggle="modal" href="#Modal<?php echo $id; ?>" class="btn btn-success btn-block">Beri Suara</a>
                       
                           </div>
                          </div>
                        </div>
                     </section>
                  </div>

                  <!-- Modal -->
                  <div class="modal fade" id="Modal<?php echo $id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                     <div class="modal-dialog">
                        <div class="modal-content">
                           <div class="modal-header">
                           <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                           <h4 class="modal-title text-center" id="myModalLabel" style="color:#666666;">Profil Kandidat Ketua Umum</h4>
                           </div>
                           <div class="modal-body" style="color:#666666;">
                              <div class="row">
                                 <div class="col-md-10 col-md-offset-1">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <div class="text-center">
                                             <img src="./assets/img/kandidat/<?php echo $foto; ?>" class="img-responsive">
                                          </div>
                                       </div>
                                       <div class="col-md-8" style = "font-size: 16px">
                                          <h3 style="color:#000000" style = "font-size: 20px">Informasi Kandidat</h3>
                                          <table class="table table-striped" style="background: #fff;">
                                             <tr>
                                                <td width="75px" >Nama </td>
                                                <td>:</td>
                                                <td><?php echo $nama; ?></td>
                                             </tr>
                                             <tr>
                                                <td>Visi</td>
                                                <td>:</td>
                                                <td><?php echo nl2br($visi); ?></td>
                                             </tr>
                                             <tr>
                                                <td>Misi</td>
                                                <td>:</td>
                                                <td><?php echo nl2br($misi); ?></td>
                                             </tr>
                                          </table>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="modal-footer">
                           <a href="./submit.php?id=<?php echo $id; ?>" class="btn btn-success">Beri Suara</a>
                           <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
                           </div>
                        </div>
                     </div>
                  </div>                  

         <?php
               }

            echo '</div>';

         } else {
            unset($_SESSION['siswa']);
            echo '<div class="callout warning">
                     <center> 
                        <h2 class="text-center" style="padding-top:50px;">Belum Ada Kandidat Ketua Umum</h2> 
                        <button onclick="window.history.go(-1)" class="btn btn-warning">Kembali</button>
                     </center>
                  </div>';
         }

         echo '</div>';
         ?>
      </div>

      

      <script type="text/javascript" src="./assets/js/jquery.js"></script>
      <script type="text/javascript" src="./assets/js/wow.js"></script>
          <!-- jQuery 2.2.3 -->
    <script src="./assets/js/jquery-2.2.3.min.js"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- AdminLTE App -->
    <script src="./assets/js/app.min.js"></script>
      <script type="text/javascript">
         wow = new WOW(
            {
               animateClass: 'animated',
               offset:100,
               callback:function(box) {
                  console.log("WOW: animating <" + box.tagName.toLowerCase() + ">")
               }
            }
         );
         wow.init();
      </script>
      
   </body>
</html>
