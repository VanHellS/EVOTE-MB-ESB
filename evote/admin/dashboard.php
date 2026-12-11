<?php
ob_start();
session_start();
if (!isset($_SESSION['id_admin'])) { header('location: ./'); }
define('BASEPATH', dirname(__FILE__));
include('../include/connection.php');
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>E-Voting | Dashboard Admin</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../assets/css/skins/_all-skins.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
      body, .wrapper, .main-header, .content-wrapper {
          font-family: 'Poppins', sans-serif !important;
          background: #011b3b !important;
          background: radial-gradient(circle at center, #022a5b 0%, #011b3b 100%) !important;
          color: #fff !important;
      }
      
      /* Reset Transparansi AdminLTE */
      .skin-blue .wrapper, .skin-blue .main-sidebar, .skin-blue .left-side { background: transparent !important; }
      .skin-blue .main-header .logo { background: transparent !important; border-bottom: 1px solid rgba(255,255,255,0.1); color: #fff !important; }
      .skin-blue .main-header .navbar { background: transparent !important; border-bottom: 1px solid rgba(255,255,255,0.1); }
      
      /* Sidebar Style */
      .sidebar-menu > li > a { color: #ccc !important; font-weight: 300; }
      .sidebar-menu > li:hover > a, .sidebar-menu > li.active > a { 
          color: #fff !important; background: rgba(255,255,255,0.1) !important; border-left-color: #38ef7d !important; 
      }
      .sidebar-menu > li.header { background: rgba(255,255,255,0.05) !important; color: #888 !important; letter-spacing: 1px; }

      /* CONTENT BOX (KOTAK KACA) */
      .box {
          background: rgba(255, 255, 255, 0.05) !important;
          backdrop-filter: blur(15px);
          border: 1px solid rgba(255, 255, 255, 0.1);
          border-radius: 20px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
          color: #fff;
          border-top: none !important;
      }
      .box-header { color: #fff !important; border-bottom: 1px solid rgba(255,255,255,0.1); }
      
      /* Form Elements */
      .form-control {
          background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.2) !important;
          color: #fff !important; border-radius: 10px !important; padding: 20px 15px !important; height: auto !important;
      }
      .form-control:focus { border-color: #38ef7d !important; box-shadow: 0 0 10px rgba(56, 239, 125, 0.3); }
      
      /* Buttons */
      .btn-primary { background: linear-gradient(90deg, #11998e, #38ef7d) !important; border: none; box-shadow: 0 5px 15px rgba(56, 239, 125, 0.3); }
      .btn-warning { background: linear-gradient(90deg, #f1c40f, #f39c12) !important; border: none; }
      .btn-danger { background: linear-gradient(90deg, #d31027, #ea384d) !important; border: none; }
      .btn { border-radius: 50px !important; padding: 8px 25px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
      .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }

      /* Table Style */
      .table-striped > tbody > tr:nth-of-type(odd) { background-color: rgba(255,255,255,0.05); }
      .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th { border-top: 1px solid rgba(255,255,255,0.1); }
      
      /* Dropdown Menu */
      .dropdown-menu { background-color: #022a5b !important; border: 1px solid rgba(255,255,255,0.1) !important; }
      .dropdown-menu > li > a { color: #fff !important; }
      .dropdown-menu > li > a:hover { background-color: rgba(255,255,255,0.1) !important; }
      
      /* Scrollbar Custom */
      ::-webkit-scrollbar { width: 8px; }
      ::-webkit-scrollbar-thumb { background: #38ef7d; border-radius: 10px; }
      ::-webkit-scrollbar-track { background: #011b3b; }
    </style>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <a href="./" class="logo">
          <span class="logo-mini"><b>E</b>V</span>
          <span class="logo-lg"><b>Admin</b> E-Voting</span>
        </a>
        <nav class="navbar navbar-static-top">
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff;">
                  <span class="hidden-xs"><i class="fa fa-user"></i> Halo, <?php echo $_SESSION['user']; ?></span> &nbsp;<i class="fa fa-caret-down"></i>
                </a>
                <ul class="dropdown-menu">
                  <li><a href="?page=edit_profil">Edit Profil</a></li>
                  <li><a href="?page=change_password">Ganti Password</a></li>
                  <li><a href="?page=logout" style="color:#ff6b6b;">Sign out</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>

      <aside class="main-sidebar">
        <section class="sidebar">
          <ul class="sidebar-menu">
            <li class="header">MENU UTAMA</li>
            <li <?php if (!isset($_GET['page'])) { echo 'class="active"'; } ?>>
                <a href="./"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>
            <li <?php if (isset($_GET['page']) && $_GET['page'] == 'user') { echo 'class="active"'; } ?>>
                <a href="?page=user"><i class="fa fa-users"></i> <span>Data Pemilih</span></a>
            </li>
            <li <?php if (isset($_GET['page']) && $_GET['page'] == 'kandidat') { echo 'class="active"'; } ?>>
                <a href="?page=kandidat"><i class="fa fa-user-secret"></i> <span>Data Kandidat</span></a>
            </li>
            <li <?php if (isset($_GET['page']) && $_GET['page'] == 'kelas') { echo 'class="active"'; } ?>>
                <a href="?page=kelas"><i class="fa fa-sitemap"></i> <span>Data Status</span></a>
            </li>
            <li <?php if (isset($_GET['page']) && $_GET['page'] == 'perolehan') { echo 'class="active"'; } ?>>
                <a href="?page=perolehan"><i class="fa fa-bar-chart"></i> <span>Perolehan Suara</span></a>
            </li>
            <li <?php if (isset($_GET['page']) && $_GET['page'] == 'setting') { echo 'class="active"'; } ?>>
                <a href="?page=setting"><i class="fa fa-gears"></i> <span>Pengaturan</span></a>
            </li>
          </ul>
        </section>
      </aside>

      <div class="content-wrapper">
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box">
                <div class="box-body">
              <?php
                  if(isset($_GET['page'])) {
                      switch ($_GET['page']) {
                        case 'user': include('./user/index.php'); break;
                        case 'kelas': include('./kelas/index.php'); break;
                        case 'kandidat': include('./kandidat/index.php'); break;
                        case 'perolehan': include('./perolehan.php'); break;
                        case 'setting': include('./setting.php'); break;
                        case 'edit_profil': include('./edit.php'); break;
                        case 'change_password': include('./pass.php'); break;
                        
                        case 'logout':
                            unset($_SESSION['id_admin']); unset($_SESSION['user']);
                            header('location:./'); break;
                        
                        case 'hapus':
                            $periode = $PERIODE_AKTIF;
                            $con->query("DELETE FROM t_suara WHERE periode = '$periode'");
                            $con->query("DELETE FROM t_pemilih WHERE periode = '$periode'");
                            $con->query("DELETE FROM t_golput WHERE periode = '$periode'");
                            echo "<script>window.location.replace('?page=perolehan');</script>";
                            break;
                            
                        default: include('./welcome.php'); break;
                      }
                  } else {
                      include('./welcome.php');
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

    <script src="../assets/js/jquery-2.2.3.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/app.min.js"></script>
    
    <?php if (isset($_GET['page']) && $_GET['page'] == 'perolehan') { ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/javascript-canvas-to-blob/3.29.0/js/canvas-to-blob.min.js"></script>
    <?php } ?>
    
    <?php if (isset($_GET['page']) && $_GET['page'] == 'kandidat') { ?>
    <script type="text/javascript">
      function tampil() {
          $.ajax({ url: 'ajax.php', method: "GET", success: function(data) { $('#data').html(data); } });
      }
      $(document).ready(function(){
          $('#periode').change(function(){
            var periode = $('#periode').val();
            $.ajax({ url: "ajax.php", method: "POST", data: {periode : periode}, success: function(data) { $('#data').html(data); } });
          });
      });
      window.onload = function(){ tampil(); };
    </script>
    <?php } ?>
    
    <?php
    if (isset($_GET['page']) && $_GET['page'] == 'perolehan') {
      $periode = $PERIODE_AKTIF;
      
      // Ambil Data Kandidat
      $kan = $con->prepare("SELECT * FROM t_kandidat WHERE periode = ?") or die($con->error);
      $kan->bind_param('s', $periode);
      $kan->execute();
      $kan->store_result();
      $numb = $kan->num_rows();
      
      $label = '';
      $data_suara = '';
      
      // Hitung Total Pemilih per Kelas (Query Biasa agar aman di loop)
      $q_total = mysqli_query($con, "SELECT id_kelas FROM t_suara WHERE periode = '$periode'");
      $jumdes = 0; $jumpeng = 0; $jumang = 0;

      while($d = mysqli_fetch_array($q_total)) {
          if($d['id_kelas'] == 'K01') $jumdes++;
          elseif($d['id_kelas'] == 'K02') $jumpeng++;
          elseif($d['id_kelas'] == 'K03') $jumang++;
      }
      
      if ($numb > 0) {
          for ($i = 1; $i <= $numb; $i++) {
              $kan->bind_result($id, $nama, $foto, $visi, $misi, $kandidat_periode);
              $kan->fetch();
              
              $q_suara = mysqli_query($con, "SELECT id_kelas FROM t_suara WHERE id_kandidat = '$id'");
              $desif = 0; $pengurus = 0; $anggota = 0;
              
              while($s = mysqli_fetch_array($q_suara)){
                  if($s['id_kelas'] == 'K01') $desif++;
                  elseif($s['id_kelas'] == 'K02') $pengurus++;
                  elseif($s['id_kelas'] == 'K03') $anggota++;
              }

              $totdes = ($jumdes > 0) ? ($desif/$jumdes) * 30 : 0;
              $totpeng = ($jumpeng > 0) ? ($pengurus/$jumpeng) * 30 : 0;
              $totang = ($jumang > 0) ? ($anggota/$jumang) * 40 : 0;
              
              $suara_akhir = $totdes + $totpeng + $totang;
              
              $label .= "'".$nama."',";
              $data_suara .= number_format($suara_akhir, 2).',';
          }
      }
      
      $labels = trim($label, ',');
      $datas  = trim($data_suara, ',');
    ?>
    <script>
    var chartData = {
      labels: [ <?php echo $labels; ?> ],
      datasets: [{
          type: 'bar',
          label: 'Persentase Suara (%)',
          borderColor: '#ffffff',
          borderWidth: 2,
          backgroundColor: [
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)'
          ],
          data: [ <?php echo $datas; ?> ]
      }]
    };

    var myMixedChart;

    window.onload = function() {
        var ctx = document.getElementById("canvas");
        if (ctx) {
            myMixedChart = new Chart(ctx, {
              type: 'bar',
              data: chartData,
              options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    title: {
                      display: true,
                      text: 'GRAFIK PEROLEHAN SUARA',
                      fontSize: 18,
                      fontFamily: 'Poppins',
                      fontColor: '#333'
                    },
                    legend: { display: false },
                    scales: {
                      xAxes: [{
                          ticks: {
                              fontSize: 12,
                              fontStyle: 'normal',
                              fontFamily: 'Poppins',
                              fontColor: '#333'
                          }
                      }],
                      yAxes: [{
                          ticks: {
                              beginAtZero: true,
                              max: 100,
                              fontSize: 12,
                              fontFamily: 'Poppins'
                          },
                          scaleLabel: { display: true, labelString: 'Persentase (%)' }
                      }]
                    }
                }
            });
        }
    };

    // FUNGSI DOWNLOAD GRAFIK
    $("#save-img").click(function(){
        var canvas = document.getElementById("canvas");
        // Ubah background jadi putih agar tidak hitam saat didownload
        var ctx = canvas.getContext("2d");
        ctx.globalCompositeOperation = 'destination-over';
        ctx.fillStyle = "white";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        canvas.toBlob(function(blob) {
            saveAs(blob, "Grafik_Perolehan_Suara.png");
        });
    });
    </script>
    <?php } ?>
  </body>
</html>
<?php ob_flush(); ?>