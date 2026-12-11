<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ../');
   exit;
}

if (!isset($con)) {
   require('../include/connection.php');
}
?>
<style>
   .status-list-table {
      color: #ffffff !important;
      margin-bottom: 20px;
   }
   .status-list-table > thead > tr > th {
      color: #ffffff !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.22) !important;
      font-weight: 700;
   }
   .status-list-table > tbody > tr > td {
      color: #f1f5f9 !important;
      border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
   }
   .status-list-table.table-hover > tbody > tr:hover,
   .status-list-table.table-hover > tbody > tr:hover > td,
   .status-list-table.table-hover > tbody > tr:hover > th {
      background-color: rgba(255, 255, 255, 0.1) !important;
      color: #ffffff !important;
   }
   .pagination > li > a,
   .pagination > li > span {
      background-color: rgba(255, 255, 255, 0.06) !important;
      border-color: rgba(255, 255, 255, 0.2) !important;
      color: #ffffff !important;
   }
   .pagination > li > a:hover,
   .pagination > li > span:hover {
      background-color: rgba(255, 255, 255, 0.16) !important;
      border-color: rgba(255, 255, 255, 0.35) !important;
      color: #ffffff !important;
   }
   .pagination > .active > a,
   .pagination > .active > span,
   .pagination > .active > a:hover,
   .pagination > .active > span:hover {
      background-color: rgba(255, 255, 255, 0.24) !important;
      border-color: rgba(255, 255, 255, 0.5) !important;
      color: #ffffff !important;
      font-weight: 700;
   }
</style>
<div class="row">
   <div class="col-md-8 col-sm-12">
      <table class="table table-striped table-hover status-list-table">
         <thead>
            <tr>
               <th style="text-align:center;">#</th>
               <th style="text-align:center;">Nama Status</th>
               <th style="text-align:center;">Jumlah Pemilih</th>
            </tr>
         </thead>
         <tbody>
            <?php
            if (isset($_GET['hlm']) && (int) $_GET['hlm'] > 0) {
               $hlm = (int) $_GET['hlm'];
            } else {
               $hlm = 1;
            }
            $start  = ($hlm - 1) * 5;
            $hitung = 0;

            $res_cnt = mysqli_query($con, "SELECT COUNT(*) AS jml FROM `t_kelas`");
            $row_cnt = $res_cnt ? mysqli_fetch_assoc($res_cnt) : ['jml' => 0];
            $hitung  = (int) ($row_cnt['jml'] ?? 0);

            $res_list = mysqli_query($con, "SELECT `id_kelas`, `nama_kelas` FROM `t_kelas` ORDER BY `id_kelas` ASC LIMIT $start, 5");
            if ($res_list && mysqli_num_rows($res_list) > 0) {
               while ($data = mysqli_fetch_assoc($res_list)) {
                  $jml_pemilih = 0;
                  $stmt_jml = $con->prepare("SELECT COUNT(*) FROM `t_user` WHERE `id_kelas` = ?");
                  if ($stmt_jml) {
                     $stmt_jml->bind_param('s', $data['id_kelas']);
                     $stmt_jml->execute();
                     $stmt_jml->bind_result($jml_pemilih);
                     $stmt_jml->fetch();
                     $stmt_jml->close();
                  }
                  ?>
                  <tr>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo htmlspecialchars((string) $data['id_kelas'], ENT_QUOTES); ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo htmlspecialchars((string) $data['nama_kelas'], ENT_QUOTES); ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo (int) $jml_pemilih; ?> Pemilih
                     </td>
                  </tr>
                  <?php
               }
            } else {
               echo "<tr>
                        <td colspan='3' style='text-align:center;'><h4>Belum ada data</h4></td>
                     </tr>";
            }
            ?>
         </tbody>
      </table>

      <?php
      $total = $hitung > 0 ? (int) ceil($hitung / 5) : 0;
      if ($total > 0) {
         echo '<ul class="pagination">';
            if ($hlm > 1) {
               $hlmn = $hlm - 1;
               ?>
               <li class="waves-effect">
                  <a href="?page=kelas&hlm=<?php echo (int) $hlmn; ?>">
                     <i class='fa fa-caret-left'></i> Prev
                  </a>
               </li>
               <?php
            }

            for ($i = 1; $i <= $total; $i++) {
               ?>
               <li <?php if ($hlm != $i) { echo 'class="waves-effect"'; } else { echo 'class="active"'; } ?>>
                  <a href="?page=kelas&hlm=<?php echo (int) $i; ?>">
                     <?php echo (int) $i; ?>
                  </a>
               </li>
               <?php
            }

            if ($hlm < $total) {
               $next = $hlm + 1;
               ?>
               <li class="waves-effect">
                  <a href="?page=kelas&hlm=<?php echo (int) $next; ?>">
                     Next <i class='fa fa-caret-right'></i>
                  </a>
               </li>
               <?php
            }
         echo '</ul>';
      }
      ?>
   </div>
</div>