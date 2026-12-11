<?php
ob_start();
session_start();
if (!isset($_SESSION['id_admin'])) {
    header('location: ./');
    exit;
}
define('BASEPATH', dirname(__FILE__));
include('../include/connection.php');

$admin_nama = htmlspecialchars((string) ($_SESSION['user'] ?? 'Admin'), ENT_QUOTES);
$current_page = isset($_GET['page']) ? trim((string) $_GET['page']) : '';
$current_action = isset($_GET['action']) ? trim((string) $_GET['action']) : '';
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>E-Voting | Dashboard Admin</title>
    <link rel="icon" type="image/png" href="/evote/assets/img/esb1.png">
    <link rel="shortcut icon" type="image/png" href="/evote/assets/img/esb1.png">
    <link rel="apple-touch-icon" href="/evote/assets/img/esb1.png">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../assets/css/skins/_all-skins.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
      body, .wrapper, .main-header, .content-wrapper {
          font-family: 'Poppins', sans-serif !important;
          background: #011b3b !important;
          background: radial-gradient(circle at top right, #05336b 0%, #011b3b 55%, #000d1f 100%) !important;
          color: #fff !important;
      }

      /* Reset Transparansi & Header/Sidebar AdminLTE */
      .skin-blue .wrapper,
      .skin-blue .main-sidebar,
      .skin-blue .left-side {
          background: rgba(2, 22, 48, 0.72) !important;
          backdrop-filter: blur(14px);
          -webkit-backdrop-filter: blur(14px);
      }
      .skin-blue .main-header {
          background: rgba(2, 26, 56, 0.85) !important;
          backdrop-filter: blur(14px);
          -webkit-backdrop-filter: blur(14px);
          border-bottom: 1px solid rgba(255, 255, 255, 0.14);
      }
      .skin-blue .main-header .logo {
          background: rgba(3, 33, 71, 0.9) !important;
          border-bottom: 1px solid rgba(255, 255, 255, 0.14);
          color: #fff !important;
          font-weight: 600;
          letter-spacing: 0.4px;
      }
      .skin-blue .main-header .logo:hover {
          background: rgba(7, 45, 94, 0.95) !important;
      }
      .skin-blue .main-header .navbar {
          background: transparent !important;
          border-bottom: none;
      }
      .skin-blue .main-header .navbar .sidebar-toggle {
          color: #e2e8f0 !important;
      }
      .skin-blue .main-header .navbar .sidebar-toggle:hover {
          background: rgba(255, 255, 255, 0.08) !important;
          color: #fff !important;
      }
      .skin-blue .main-header .navbar .nav > li > a:hover,
      .skin-blue .main-header .navbar .nav > .open > a {
          background: rgba(255, 255, 255, 0.08) !important;
          color: #fff !important;
      }

      /* Sidebar Style */
      .main-sidebar {
          border-right: 1px solid rgba(255, 255, 255, 0.14);
      }
      .sidebar-menu > li {
          margin: 3px 8px;
      }
      .sidebar-menu > li > a {
          color: #cbd5e1 !important;
          font-weight: 400;
          border-radius: 12px;
          padding: 11px 14px;
          transition: all 0.22s ease;
      }
      .sidebar-menu > li > a > .fa {
          width: 22px;
          color: rgba(255, 255, 255, 0.75);
          transition: color 0.22s ease;
      }
      .sidebar-menu > li:hover > a,
      .sidebar-menu > li.active > a {
          color: #fff !important;
          background: rgba(255, 255, 255, 0.12) !important;
          border-left: none !important;
          box-shadow: inset 3px 0 0 #ffffff;
      }
      .sidebar-menu > li:hover > a > .fa,
      .sidebar-menu > li.active > a > .fa {
          color: #ffffff;
      }
      .sidebar-menu > li.header {
          background: transparent !important;
          color: rgba(255, 255, 255, 0.65) !important;
          font-size: 11px;
          font-weight: 600;
          letter-spacing: 1.2px;
          padding: 14px 16px 6px;
      }

      /* CONTENT WRAPPER & KOTAK KACA */
      .content-wrapper .content {
          padding: 20px 22px 35px;
      }
      .box {
          background: rgba(255, 255, 255, 0.04) !important;
          backdrop-filter: blur(15px);
          -webkit-backdrop-filter: blur(15px);
          border: 1px solid rgba(255, 255, 255, 0.14);
          border-radius: 22px;
          box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
          color: #fff;
          border-top: none !important;
          margin-bottom: 0;
      }
      .box-body {
          padding: 24px 28px !important;
      }
      .box-header {
          color: #fff !important;
          border-bottom: 1px solid rgba(255, 255, 255, 0.14);
      }

      /* Form Elements */
      .form-control {
          background: rgba(9, 30, 58, 0.85) !important;
          border: 1px solid rgba(255, 255, 255, 0.24) !important;
          color: #fff !important;
          border-radius: 10px !important;
          padding: 10px 14px !important;
          height: auto !important;
      }
      .form-control:focus {
          border-color: #ffffff !important;
          box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
      }
      label {
          font-weight: 500;
          color: #f1f5f9;
      }

      /* Buttons */
      .btn-primary {
          background: rgba(255, 255, 255, 0.16) !important;
          border: 1px solid rgba(255, 255, 255, 0.35) !important;
          color: #fff !important;
          box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
      }
      .btn-primary:hover {
          background: rgba(255, 255, 255, 0.24) !important;
          color: #fff !important;
      }
      .btn-warning {
          background: linear-gradient(90deg, #f59e0b, #fbbf24) !important;
          border: none !important;
          color: #111827 !important;
      }
      .btn-danger {
          background: linear-gradient(90deg, #dc2626, #ef4444) !important;
          border: none !important;
          color: #fff !important;
      }
      .btn {
          border-radius: 10px !important;
          padding: 8px 18px;
          font-weight: 600;
          letter-spacing: 0.3px;
          transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      .btn-sm {
          border-radius: 8px !important;
          padding: 5px 12px !important;
          font-size: 12px !important;
      }
      .btn:hover {
          transform: translateY(-1px);
          box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
      }

      /* Table Style */
      .table {
          color: #f1f5f9;
      }
      .table-striped > tbody > tr:nth-of-type(odd) {
          background-color: rgba(255, 255, 255, 0.04);
      }
      .table > tbody > tr > td,
      .table > tbody > tr > th,
      .table > tfoot > tr > td,
      .table > tfoot > tr > th,
      .table > thead > tr > td,
      .table > thead > tr > th {
          border-top: 1px solid rgba(255, 255, 255, 0.12);
      }

      /* Dropdown Menu */
      .dropdown-menu {
          background-color: #072247 !important;
          border: 1px solid rgba(255, 255, 255, 0.18) !important;
          border-radius: 12px !important;
          padding: 6px !important;
          box-shadow: 0 14px 30px rgba(0, 0, 0, 0.45) !important;
      }
      .dropdown-menu > li > a {
          color: #e2e8f0 !important;
          border-radius: 8px;
          padding: 8px 14px !important;
      }
      .dropdown-menu > li > a:hover {
          background-color: rgba(255, 255, 255, 0.12) !important;
          color: #fff !important;
      }

      /* Pagination */
      .pagination > li > a,
      .pagination > li > span {
          background-color: rgba(9, 30, 58, 0.85) !important;
          border-color: rgba(255, 255, 255, 0.18) !important;
          color: #e2e8f0 !important;
          border-radius: 8px !important;
          margin: 0 2px;
      }
      .pagination > .active > a,
      .pagination > .active > a:hover {
          background: rgba(255, 255, 255, 0.22) !important;
          border-color: rgba(255, 255, 255, 0.45) !important;
          color: #fff !important;
      }

      /* Scrollbar Custom */
      ::-webkit-scrollbar { width: 8px; height: 8px; }
      ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.45); border-radius: 10px; }
      ::-webkit-scrollbar-track { background: #011630; }
    </style>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <a href="./" class="logo">
          <span class="logo-mini"><b>E</b>V</span>
          <span class="logo-lg"><i class="fa fa-check-square-o" style="color:#ffffff; margin-right:6px;"></i><b>Admin</b> E-Voting</span>
        </a>
        <nav class="navbar navbar-static-top">
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff;">
                  <span class="hidden-xs"><i class="fa fa-user-circle" style="color:#ffffff;"></i> Halo, <?php echo $admin_nama; ?></span> &nbsp;<i class="fa fa-caret-down"></i>
                </a>
                <ul class="dropdown-menu">
                  <li><a href="?page=edit_profil"><i class="fa fa-user fa-fw" style="color:#ffffff;"></i> Edit Profil</a></li>
                  <li><a href="?page=change_password"><i class="fa fa-key fa-fw" style="color:#ffffff;"></i> Ganti Password</a></li>
                  <li class="divider" style="background: rgba(255,255,255,0.14); margin: 4px 0;"></li>
                  <li><a href="?page=logout" style="color:#ff6b6b !important;"><i class="fa fa-sign-out fa-fw"></i> Sign out</a></li>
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
            <li <?php if ($current_page === '') { echo 'class="active"'; } ?>>
                <a href="./"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>
            <li <?php if ($current_page === 'user') { echo 'class="active"'; } ?>>
                <a href="?page=user"><i class="fa fa-users"></i> <span>Data Pemilih</span></a>
            </li>
            <li <?php if ($current_page === 'kandidat') { echo 'class="active"'; } ?>>
                <a href="?page=kandidat"><i class="fa fa-user-secret"></i> <span>Data Kandidat</span></a>
            </li>
            <li <?php if ($current_page === 'kelas') { echo 'class="active"'; } ?>>
                <a href="?page=kelas"><i class="fa fa-sitemap"></i> <span>Data Status</span></a>
            </li>
            <li <?php if ($current_page === 'perolehan') { echo 'class="active"'; } ?>>
                <a href="?page=perolehan"><i class="fa fa-bar-chart"></i> <span>Perolehan Suara</span></a>
            </li>
            <li <?php if ($current_page === 'setting') { echo 'class="active"'; } ?>>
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
                  if ($current_page !== '') {
                      switch ($current_page) {
                        case 'user': include('./user/index.php'); break;
                        case 'kelas': include('./kelas/index.php'); break;
                        case 'kandidat': include('./kandidat/index.php'); break;
                        case 'perolehan': include('./perolehan.php'); break;
                        case 'setting': include('./setting.php'); break;
                        case 'edit_profil': include('./edit.php'); break;
                        case 'change_password': include('./pass.php'); break;
                        
                        case 'logout':
                            unset($_SESSION['id_admin']); unset($_SESSION['user']);
                            header('location:./'); exit;
                        
                        case 'hapus':
                            $periode = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
                                ? trim((string) $_GET['periode'])
                                : $PERIODE_AKTIF;
                            $stmt_h1 = $con->prepare("DELETE FROM t_suara WHERE periode = ?");
                            $stmt_h1->bind_param('s', $periode);
                            $stmt_h1->execute();
                            $stmt_h1->close();

                            $stmt_h2 = $con->prepare("DELETE FROM t_pemilih WHERE periode = ?");
                            $stmt_h2->bind_param('s', $periode);
                            $stmt_h2->execute();
                            $stmt_h2->close();

                            $stmt_h3 = $con->prepare("DELETE FROM t_golput WHERE periode = ?");
                            $stmt_h3->bind_param('s', $periode);
                            $stmt_h3->execute();
                            $stmt_h3->close();

                            echo "<script>window.location.replace('?page=perolehan&periode=" . urlencode($periode) . "');</script>";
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
    
    <?php if ($current_page === 'perolehan') { ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/javascript-canvas-to-blob/3.29.0/js/canvas-to-blob.min.js"></script>
    <?php } ?>
    
    <?php if ($current_page === 'kandidat' && $current_action === '') { ?>
    <script type="text/javascript">
      function tampil(periodeVal) {
          $.ajax({
              url: 'ajax.php',
              method: 'POST',
              data: { periode: periodeVal },
              success: function(data) {
                  $('#data').html(data);
              }
          });
      }
      $(document).ready(function(){
          var periodeAwal = $('#periode').val();
          tampil(periodeAwal);

          $('#periode').change(function(){
              var periode = $(this).val();
              var newUrl = '?page=kandidat' + (periode ? '&periode=' + encodeURIComponent(periode) : '');
              window.history.replaceState({}, '', newUrl);
              $('a[href*="action=tambah"]').attr('href', '?page=kandidat&action=tambah&periode=' + encodeURIComponent(periode));
              tampil(periode);
          });
      });
    </script>
    <?php } ?>
    
    <?php
    if ($current_page === 'perolehan') {
      $periode_aktif_default = trim((string) ($PERIODE_AKTIF ?? ''));
      $periode = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
          ? trim((string) $_GET['periode'])
          : $periode_aktif_default;
      
      $kan = $con->prepare("SELECT id_kandidat, no_urut, nama_calon, foto, visi, misi, periode FROM t_kandidat WHERE periode = ? ORDER BY no_urut ASC, id_kandidat ASC") or die($con->error);
      $kan->bind_param('s', $periode);
      $kan->execute();
      $kan->store_result();
      $numb = $kan->num_rows();
      
      $label = '';
      $data_suara = '';
      
      $stmt_tot = $con->prepare("SELECT id_kelas FROM t_suara WHERE periode = ?");
      $stmt_tot->bind_param('s', $periode);
      $stmt_tot->execute();
      $stmt_tot->bind_result($kelas_tot);
      $jumdes = 0; $jumpeng = 0; $jumang = 0;

      while($stmt_tot->fetch()) {
          if($kelas_tot == 'K01') $jumdes++;
          elseif($kelas_tot == 'K02') $jumpeng++;
          elseif($kelas_tot == 'K03') $jumang++;
      }
      $stmt_tot->close();
      
      if ($numb > 0) {
          $kan->bind_result($id, $no_urut, $nama, $foto, $visi, $misi, $kandidat_periode);
          $stmt_suara_knd = $con->prepare("SELECT id_kelas FROM t_suara WHERE id_kandidat = ? AND periode = ?");

          while($kan->fetch()) {
              $stmt_suara_knd->bind_param('is', $id, $periode);
              $stmt_suara_knd->execute();
              $stmt_suara_knd->bind_result($kelas_knd);

              $desif = 0; $pengurus = 0; $anggota = 0;
              while($stmt_suara_knd->fetch()){
                  if($kelas_knd == 'K01') $desif++;
                  elseif($kelas_knd == 'K02') $pengurus++;
                  elseif($kelas_knd == 'K03') $anggota++;
              }

              $totdes = ($jumdes > 0) ? ($desif/$jumdes) * 30 : 0;
              $totpeng = ($jumpeng > 0) ? ($pengurus/$jumpeng) * 30 : 0;
              $totang = ($jumang > 0) ? ($anggota/$jumang) * 40 : 0;
              
              $suara_akhir = $totdes + $totpeng + $totang;
              
              $label .= "'".addslashes((string) $nama)."',";
              $data_suara .= number_format($suara_akhir, 2, '.', '').',';
          }
          $stmt_suara_knd->close();
      }
      $kan->close();
      
      $labels = trim($label, ',');
      $datas  = trim($data_suara, ',');
      $safe_periode_slug = preg_replace('/[^A-Za-z0-9_-]+/', '_', $periode);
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
                      text: 'GRAFIK PEROLEHAN SUARA (<?php echo addslashes((string) $periode); ?>)',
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

    $("#save-img").click(function(){
        var canvas = document.getElementById("canvas");
        var ctx = canvas.getContext("2d");
        ctx.globalCompositeOperation = 'destination-over';
        ctx.fillStyle = "white";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        canvas.toBlob(function(blob) {
            saveAs(blob, "Grafik_Perolehan_Suara_<?php echo $safe_periode_slug; ?>.png");
        });
    });
    </script>
    <?php } ?>
  </body>
</html>
<?php ob_flush(); ?>