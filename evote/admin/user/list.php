<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ../');
   exit;
}

if (!isset($con)) {
   require('../include/connection.php');
}

$periode_aktif_list = trim((string) ($PERIODE_AKTIF ?? ''));
if (isset($con) && $con instanceof mysqli) {
   if ($res_pa = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'periode_aktif' LIMIT 1")) {
      if ($row_pa = $res_pa->fetch_assoc()) {
         $nilai_pa_db = trim((string) $row_pa['nilai_konfig']);
         if ($nilai_pa_db !== '') {
            $periode_aktif_list = $nilai_pa_db;
         }
      }
      $res_pa->free();
   }
}

$periode_terpilih = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
    ? trim((string) $_GET['periode'])
    : $periode_aktif_list;

$daftar_periode_user = [];
if ($periode_aktif_list !== '') {
   $daftar_periode_user[] = $periode_aktif_list;
}
if ($periode_terpilih !== '' && !in_array($periode_terpilih, $daftar_periode_user, true)) {
   $daftar_periode_user[] = $periode_terpilih;
}
if (isset($con) && $con instanceof mysqli) {
   if ($res_dp = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'daftar_periode' LIMIT 1")) {
      if ($row_dp = $res_dp->fetch_assoc()) {
         foreach (explode(',', (string) $row_dp['nilai_konfig']) as $p_item) {
            $p_clean = trim($p_item);
            if ($p_clean !== '' && !in_array($p_clean, $daftar_periode_user, true)) {
               $daftar_periode_user[] = $p_clean;
            }
         }
      }
      $res_dp->free();
   }
   if ($res_pu = $con->query("SELECT DISTINCT `periode` FROM `t_user` WHERE `periode` IS NOT NULL AND `periode` != ''")) {
      while ($row_pu = $res_pu->fetch_assoc()) {
         $p_val = trim((string) $row_pu['periode']);
         if ($p_val !== '' && !in_array($p_val, $daftar_periode_user, true)) {
            $daftar_periode_user[] = $p_val;
         }
      }
      $res_pu->free();
   }
}
$daftar_periode_user = array_values(array_unique($daftar_periode_user));
rsort($daftar_periode_user);
?>
<style>
   .pemilih-list-table.table-hover > tbody > tr:hover,
   .pemilih-list-table.table-hover > tbody > tr:hover > td,
   .pemilih-list-table.table-hover > tbody > tr:hover > th {
      background-color: rgba(255, 255, 255, 0.1) !important;
      color: #ffffff !important;
   }
   select#periode_pemilih.form-control {
      background-color: #091e3a !important;
      color: #ffffff !important;
      border: 1px solid rgba(255, 255, 255, 0.24) !important;
      border-radius: 10px !important;
      padding: 8px 14px !important;
      height: auto !important;
   }
   select#periode_pemilih.form-control:focus {
      border-color: #ffffff !important;
      box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
   }
   select#periode_pemilih.form-control option {
      background-color: #091e3a;
      color: #ffffff;
   }
   select#periode_pemilih.form-control option:checked,
   select#periode_pemilih.form-control option:hover {
      background-color: #1d4ed8;
      color: #ffffff;
   }
</style>
<div class="row">
   <?php if (!empty($daftar_periode_user)): ?>
   <div class="col-md-4 col-sm-6" style="margin-bottom: 18px;">
      <div class="form-group" style="margin-bottom: 0;">
         <label for="periode_pemilih"><i class="fa fa-calendar" style="color: #ffffff;"></i> Pilih Periode:</label>
         <select id="periode_pemilih" class="form-control" onchange="if(this.value){ window.location.href='?page=user&periode=' + encodeURIComponent(this.value); }">
            <?php foreach ($daftar_periode_user as $p_opt): ?>
               <?php
               $is_sel = ($p_opt === $periode_terpilih) ? 'selected' : '';
               $lbl_opt = ($p_opt === $periode_aktif_list) ? ($p_opt . ' (Aktif)') : $p_opt;
               ?>
               <option value="<?php echo htmlspecialchars($p_opt, ENT_QUOTES); ?>" <?php echo $is_sel; ?>>
                  <?php echo htmlspecialchars($lbl_opt, ENT_QUOTES); ?>
               </option>
            <?php endforeach; ?>
         </select>
      </div>
   </div>
   <div style="clear:both"></div>
   <?php endif; ?>

   <div class="col-md-10 col-sm-12">
      <table class="table table-striped table-hover pemilih-list-table">
         <thead>
            <tr>
               <th style="text-align:center;">No. Token</th>
               <th style="text-align:center;">Nama Pemilih</th>
               <th style="text-align:center;">Status</th>
               <th width="130px" style="text-align:center;">Jenis Kelamin</th>
               <th width="200px" style="text-align:center;">Opsi</th>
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

            if ($periode_terpilih !== '') {
               $stmt_cnt = $con->prepare("SELECT COUNT(*) FROM `t_user` WHERE `periode` = ?");
               $stmt_cnt->bind_param('s', $periode_terpilih);
               $stmt_cnt->execute();
               $stmt_cnt->bind_result($hitung);
               $stmt_cnt->fetch();
               $stmt_cnt->close();

               $stmt_list = $con->prepare("SELECT `t_user`.`id_user`, `t_user`.`fullname`, `t_user`.`jk`, `t_user`.`periode`, `t_kelas`.`nama_kelas` FROM `t_user` JOIN `t_kelas` ON `t_user`.`id_kelas` = `t_kelas`.`id_kelas` WHERE `t_user`.`periode` = ? LIMIT ?, 5");
               $stmt_list->bind_param('si', $periode_terpilih, $start);
               $stmt_list->execute();
               $res_list = $stmt_list->get_result();
            } else {
               $res_cnt = mysqli_query($con, "SELECT COUNT(*) AS jml FROM `t_user`");
               $row_cnt = $res_cnt ? mysqli_fetch_assoc($res_cnt) : ['jml' => 0];
               $hitung  = (int) ($row_cnt['jml'] ?? 0);

               $res_list = mysqli_query($con, "SELECT `t_user`.`id_user`, `t_user`.`fullname`, `t_user`.`jk`, `t_user`.`periode`, `t_kelas`.`nama_kelas` FROM `t_user` JOIN `t_kelas` ON `t_user`.`id_kelas` = `t_kelas`.`id_kelas` LIMIT $start, 5");
            }

            if ($res_list && mysqli_num_rows($res_list) > 0) {
               while ($data = mysqli_fetch_array($res_list)) {
                  $p_row = trim((string) ($data['periode'] ?? $periode_terpilih));
                  $q_per_param = $p_row !== '' ? '&periode=' . urlencode($p_row) : '';
                  ?>
                  <tr>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo htmlspecialchars((string) $data['id_user'], ENT_QUOTES); ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo htmlspecialchars((string) $data['fullname'], ENT_QUOTES); ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php echo htmlspecialchars((string) $data['nama_kelas'], ENT_QUOTES); ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <?php
                        if ($data['jk'] == 'L') {
                           echo 'Laki - laki';
                        } else {
                           echo 'Perempuan';
                        }
                        ?>
                     </td>
                     <td style="text-align:center;vertical-align:middle;">
                        <a href="?page=user&action=edit&id=<?php echo urlencode((string) $data['id_user']); ?><?php echo htmlspecialchars($q_per_param, ENT_QUOTES); ?>" class="btn btn-warning btn-sm">
                           Edit
                        </a>
                        <a href="?page=user&action=hapus&id=<?php echo urlencode((string) $data['id_user']); ?><?php echo htmlspecialchars($q_per_param, ENT_QUOTES); ?>" onclick="return confirm('Yakin ingin menghapus Pemilih ini ?');" class="btn btn-danger btn-sm">
                           Hapus
                        </a>
                     </td>
                  </tr>
                  <?php
               }
            } else {
               echo "<tr>
                        <td colspan='5' style='text-align:center;'><h4>Belum ada data</h4></td>
                     </tr>";
            }

            if (isset($stmt_list) && $stmt_list instanceof mysqli_stmt) {
               $stmt_list->close();
            }
            ?>
         </tbody>
      </table>

      <?php
      $total = $hitung > 0 ? (int) ceil($hitung / 5) : 0;
      $q_base_per = $periode_terpilih !== '' ? '&periode=' . urlencode($periode_terpilih) : '';
      if ($total > 0) {
         echo '<ul class="pagination">';
            if ($hlm > 1) {
               $hlmn = $hlm - 1;
               ?>
               <li class="waves-effect">
                  <a href="?page=user<?php echo htmlspecialchars($q_base_per, ENT_QUOTES); ?>&hlm=<?php echo (int) $hlmn; ?>">
                     <i class='fa fa-caret-left'></i> Prev
                  </a>
               </li>
               <?php
            }

            for ($i = 1; $i <= $total; $i++) {
               ?>
               <li <?php if ($hlm != $i) { echo 'class="waves-effect"'; } else { echo 'class="active"'; } ?>>
                  <a href="?page=user<?php echo htmlspecialchars($q_base_per, ENT_QUOTES); ?>&hlm=<?php echo (int) $i; ?>">
                     <?php echo (int) $i; ?>
                  </a>
               </li>
               <?php
            }

            if ($hlm < $total) {
               $next = $hlm + 1;
               ?>
               <li class="waves-effect">
                  <a href="?page=user<?php echo htmlspecialchars($q_base_per, ENT_QUOTES); ?>&hlm=<?php echo (int) $next; ?>">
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