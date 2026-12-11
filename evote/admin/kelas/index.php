<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ../');
   exit;
}

if (isset($_GET['action']) && $_GET['action'] !== '') {
   header('location: ?page=kelas');
   exit;
}
?>
<style>
   .modul-glass-panel {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 25px;
      padding: 28px 30px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
      color: #ffffff;
      margin-top: 20px;
      margin-bottom: 30px;
   }
   .modul-header-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 15px;
      flex-wrap: wrap;
   }
   .modul-header-title {
      margin: 0;
      font-weight: 700;
      color: #ffffff;
   }
   .modul-sub-info {
      color: #e2e8f0;
      margin: 6px 0 0;
      font-size: 13px;
   }
   .status-readonly-badge {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 50px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.28);
      color: #ffffff;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.6px;
   }
</style>

<div class="modul-glass-panel">
   <div class="modul-header-bar">
      <div>
         <h3 class="modul-header-title"><i class="fa fa-sitemap" style="color: #ffffff;"></i> Data Status</h3>
         <p class="modul-sub-info">Data kategori status pemilih bersifat tetap dan ditampilkan dalam mode baca saja.</p>
      </div>
      <div>
         <span class="status-readonly-badge"><i class="fa fa-lock"></i> Data Tetap (Read-Only)</span>
      </div>
   </div>
   <hr style="border-color: rgba(255, 255, 255, 0.14);" />

   <?php include('./kelas/list.php'); ?>
</div>