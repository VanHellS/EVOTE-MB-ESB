<?php
if (!isset($_SESSION['id_admin'])) {
   header('location:../');
   exit;
}

if (!isset($con)) {
   require_once __DIR__ . '/../../include/connection.php';
}

$periode_aktif_add = trim((string) ($PERIODE_AKTIF ?? ''));
if ($periode_aktif_add === '' && isset($con) && $con instanceof mysqli) {
   if ($res_pa = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'periode_aktif' LIMIT 1")) {
      if ($row_pa = $res_pa->fetch_assoc()) {
         $periode_aktif_add = trim((string) $row_pa['nilai_konfig']);
      }
      $res_pa->free();
   }
}

$periode_default_add = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
    ? trim((string) $_GET['periode'])
    : $periode_aktif_add;

$daftar_periode_add = [];
if ($periode_aktif_add !== '') {
   $daftar_periode_add[] = $periode_aktif_add;
}
if ($periode_default_add !== '' && !in_array($periode_default_add, $daftar_periode_add, true)) {
   $daftar_periode_add[] = $periode_default_add;
}
if (isset($con) && $con instanceof mysqli) {
   if ($res_dp = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'daftar_periode' LIMIT 1")) {
      if ($row_dp = $res_dp->fetch_assoc()) {
         foreach (explode(',', (string) $row_dp['nilai_konfig']) as $p_item) {
            $p_clean = trim($p_item);
            if ($p_clean !== '' && !in_array($p_clean, $daftar_periode_add, true)) {
               $daftar_periode_add[] = $p_clean;
            }
         }
      }
      $res_dp->free();
   }
}
$daftar_periode_add = array_values(array_unique($daftar_periode_add));
rsort($daftar_periode_add);
if (empty($daftar_periode_add)) {
   $daftar_periode_add[] = '2026/2027';
   $daftar_periode_add[] = '2027/2028';
}

$kelas_list = [];
$q_kelas = $con->query("SELECT id_kelas, nama_kelas FROM t_kelas ORDER BY id_kelas ASC");
if ($q_kelas) {
   while ($row = $q_kelas->fetch_assoc()) {
      $kelas_list[] = $row;
   }
   $q_kelas->close();
}

$max_batch = 10;
$pesan_error = '';
$mode_input = (isset($_GET['mode']) && $_GET['mode'] === 'batch') ? 'batch' : 'single';
$nilai_periode = $periode_default_add !== '' ? $periode_default_add : $daftar_periode_add[0];

// State mode tunggal
$nilai_id_user  = '';
$nilai_fullname = '';
$nilai_jk       = '';
$nilai_kelas    = '';

// State mode massal (maks. 10 baris)
$batch_rows = [];
for ($i = 0; $i < $max_batch; $i++) {
   $batch_rows[$i] = [
      'id_user'  => '',
      'fullname' => '',
      'jk'       => '',
      'id_kelas' => ''
   ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pemilih'])) {
   $mode_input = (($_POST['mode_input'] ?? 'single') === 'batch') ? 'batch' : 'single';
   $nilai_periode = trim((string) ($_POST['periode'] ?? $nilai_periode));
   $pemilih = 'Y';

   if ($mode_input === 'batch') {
      $raw_tokens = $_POST['batch_id_user'] ?? [];
      $raw_names  = $_POST['batch_fullname'] ?? [];
      $raw_jks    = $_POST['batch_jk'] ?? [];
      $raw_kelas  = $_POST['batch_id_kelas'] ?? [];

      $total_slot = max(
         is_array($raw_tokens) ? count($raw_tokens) : 0,
         is_array($raw_names) ? count($raw_names) : 0,
         is_array($raw_jks) ? count($raw_jks) : 0,
         is_array($raw_kelas) ? count($raw_kelas) : 0,
         $max_batch
      );

      for ($i = 0; $i < min($total_slot, $max_batch); $i++) {
         $batch_rows[$i] = [
            'id_user'  => trim((string) ($raw_tokens[$i] ?? '')),
            'fullname' => trim((string) ($raw_names[$i] ?? '')),
            'jk'       => trim((string) ($raw_jks[$i] ?? '')),
            'id_kelas' => trim((string) ($raw_kelas[$i] ?? ''))
         ];
      }

      $filled_rows = [];
      $extra_filled = false;

      for ($i = 0; $i < $total_slot; $i++) {
         $t_val = trim((string) ($raw_tokens[$i] ?? ''));
         $n_val = trim((string) ($raw_names[$i] ?? ''));
         $j_val = trim((string) ($raw_jks[$i] ?? ''));
         $k_val = trim((string) ($raw_kelas[$i] ?? ''));

         if ($t_val !== '' || $n_val !== '' || $j_val !== '' || $k_val !== '') {
            if ($i >= $max_batch) {
               $extra_filled = true;
               break;
            }
            $filled_rows[] = [
               'baris'    => $i + 1,
               'id_user'  => $t_val,
               'fullname' => $n_val,
               'jk'       => $j_val,
               'id_kelas' => $k_val
            ];
         }
      }

      if ($nilai_periode === '') {
         $pesan_error = 'Silakan pilih Periode terlebih dahulu.';
      } elseif ($extra_filled) {
         $pesan_error = 'Input massal dibatasi maksimal ' . $max_batch . ' data pemilih dalam sekali simpan.';
      } elseif (empty($filled_rows)) {
         $pesan_error = 'Silakan isi minimal 1 baris data pemilih (maksimal ' . $max_batch . ' baris).';
      } else {
         $baris_errors = [];
         $seen_tokens_in_batch = [];

         foreach ($filled_rows as $item) {
            $b_num = $item['baris'];
            $missing = [];
            if ($item['id_user'] === '') {
               $missing[] = 'No. Token';
            }
            if ($item['fullname'] === '') {
               $missing[] = 'Nama Pemilih';
            }
            if ($item['jk'] === '') {
               $missing[] = 'Jenis Kelamin';
            }
            if ($item['id_kelas'] === '') {
               $missing[] = 'Status';
            }

            if (!empty($missing)) {
               $baris_errors[] = 'Baris #' . $b_num . ': lengkapi ' . implode(', ', $missing) . '.';
               continue;
            }

            if ($item['jk'] !== 'L' && $item['jk'] !== 'P') {
               $baris_errors[] = 'Baris #' . $b_num . ': Jenis Kelamin tidak valid.';
               continue;
            }

            if (isset($seen_tokens_in_batch[$item['id_user']])) {
               $baris_errors[] = 'Baris #' . $b_num . ': No. Token "' . htmlspecialchars($item['id_user'], ENT_QUOTES) . '" ganda pada input ini (sama dengan Baris #' . $seen_tokens_in_batch[$item['id_user']] . ').';
               continue;
            }
            $seen_tokens_in_batch[$item['id_user']] = $b_num;

            $cek_user = $con->prepare("SELECT id_user FROM t_user WHERE id_user = ? AND periode = ? LIMIT 1");
            if ($cek_user) {
               $cek_user->bind_param('ss', $item['id_user'], $nilai_periode);
               $cek_user->execute();
               $cek_user->store_result();
               if ($cek_user->num_rows > 0) {
                  $baris_errors[] = 'Baris #' . $b_num . ': No. Token "' . htmlspecialchars($item['id_user'], ENT_QUOTES) . '" sudah terdaftar pada periode ' . htmlspecialchars($nilai_periode, ENT_QUOTES) . '.';
               }
               $cek_user->close();
            }
         }

         if (!empty($baris_errors)) {
            $pesan_error = implode(' ', $baris_errors);
         } else {
            $con->begin_transaction();
            try {
               $stmt = $con->prepare("INSERT INTO t_user (id_user, fullname, id_kelas, jk, pemilih, periode) VALUES (?, ?, ?, ?, ?, ?)");
               if (!$stmt) {
                  throw new Exception('Gagal menyiapkan penyimpanan data massal.');
               }

               foreach ($filled_rows as $item) {
                  $stmt->bind_param(
                     'ssssss',
                     $item['id_user'],
                     $item['fullname'],
                     $item['id_kelas'],
                     $item['jk'],
                     $pemilih,
                     $nilai_periode
                  );
                  if (!$stmt->execute()) {
                     $err_code = (int) $stmt->errno;
                     $stmt->close();
                     throw new Exception('Gagal menyimpan Baris #' . $item['baris'], $err_code);
                  }
               }

               $stmt->close();
               $con->commit();

               $jml_tersimpan = count($filled_rows);
               echo '<script type="text/javascript">alert(' . json_encode($jml_tersimpan . ' data pemilih berhasil ditambahkan untuk periode ' . $nilai_periode . '!') . '); window.location.replace("?page=user&periode=' . urlencode($nilai_periode) . '");</script>';
               exit;
            } catch (Throwable $e) {
               $con->rollback();
               if ((int) $e->getCode() === 1062 || (int) $con->errno === 1062) {
                  $pesan_error = 'Terdapat No. Token yang sudah terdaftar pada periode ' . htmlspecialchars($nilai_periode, ENT_QUOTES) . '. Penyimpanan dibatalkan.';
               } else {
                  $pesan_error = 'Data pemilih massal belum berhasil disimpan. Silakan periksa kembali input Anda.';
               }
            }
         }
      }
   } else {
      $nilai_id_user  = trim((string) ($_POST['id_user'] ?? ''));
      $nilai_fullname = trim((string) ($_POST['fullname'] ?? ''));
      $nilai_jk       = trim((string) ($_POST['jk'] ?? ''));
      $nilai_kelas    = trim((string) ($_POST['id_kelas'] ?? ''));

      $kosong = [];
      if ($nilai_id_user === '') {
         $kosong[] = 'No. Token';
      }
      if ($nilai_periode === '') {
         $kosong[] = 'Periode';
      }
      if ($nilai_fullname === '') {
         $kosong[] = 'Nama Pemilih';
      }
      if ($nilai_jk === '') {
         $kosong[] = 'Jenis Kelamin';
      }
      if ($nilai_kelas === '') {
         $kosong[] = 'Status';
      }

      if (!empty($kosong)) {
         $pesan_error = 'Mohon lengkapi bagian berikut terlebih dahulu: ' . implode(', ', $kosong) . '.';
      } elseif ($nilai_jk !== 'L' && $nilai_jk !== 'P') {
         $pesan_error = 'Silakan pilih Jenis Kelamin (Laki - laki atau Perempuan).';
      } else {
         $cek_user = $con->prepare("SELECT id_user FROM t_user WHERE id_user = ? AND periode = ? LIMIT 1") or die($con->error);
         $cek_user->bind_param('ss', $nilai_id_user, $nilai_periode);
         $cek_user->execute();
         $cek_user->store_result();

         if ($cek_user->num_rows > 0) {
            $cek_user->close();
            $pesan_error = 'No. Token tersebut sudah terdaftar pada periode ' . htmlspecialchars($nilai_periode, ENT_QUOTES) . '. Silakan gunakan No. Token yang lain.';
         } else {
            $cek_user->close();

            try {
               $stmt = $con->prepare("INSERT INTO t_user (id_user, fullname, id_kelas, jk, pemilih, periode) VALUES (?, ?, ?, ?, ?, ?)");
               if (!$stmt) {
                  throw new Exception('Gagal menyiapkan penyimpanan data');
               }
               $stmt->bind_param('ssssss', $nilai_id_user, $nilai_fullname, $nilai_kelas, $nilai_jk, $pemilih, $nilai_periode);

               if ($stmt->execute()) {
                  $stmt->close();
                  echo '<script type="text/javascript">alert("Data pemilih berhasil ditambahkan!"); window.location.replace("?page=user&periode=' . urlencode($nilai_periode) . '");</script>';
                  exit;
               }

               $errno = $stmt->errno;
               $stmt->close();
               if ((int) $errno === 1062) {
                  $pesan_error = 'No. Token tersebut sudah terdaftar pada periode ini.';
               } else {
                  $pesan_error = 'Data pemilih belum berhasil disimpan. Silakan coba beberapa saat lagi.';
               }
            } catch (Throwable $e) {
               if ((int) $e->getCode() === 1062 || (int) $con->errno === 1062) {
                  $pesan_error = 'No. Token tersebut sudah terdaftar pada periode ini.';
               } else {
                  $pesan_error = 'Data pemilih belum berhasil disimpan. Silakan coba beberapa saat lagi.';
               }
            }
         }
      }
   }
}
?>

<style>
   .add-pemilih-panel {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 25px;
      padding: 25px 30px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
      color: #ffffff;
      margin-top: 10px;
   }
   .add-pemilih-panel .form-control,
   .add-pemilih-panel select.form-control,
   .add-pemilih-panel select.add-pemilih-select {
      background-color: #091e3a !important;
      color: #ffffff !important;
      border: 1px solid rgba(255, 255, 255, 0.24) !important;
      border-radius: 10px !important;
      padding: 9px 12px !important;
      height: auto !important;
   }
   .add-pemilih-panel .form-control:focus,
   .add-pemilih-panel select.form-control:focus,
   .add-pemilih-panel select.add-pemilih-select:focus {
      border-color: #ffffff !important;
      box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
   }
   .add-pemilih-panel select.form-control option,
   .add-pemilih-panel select.add-pemilih-select option {
      background-color: #091e3a !important;
      color: #ffffff !important;
   }
   .add-pemilih-panel select.form-control option:checked,
   .add-pemilih-panel select.form-control option:hover,
   .add-pemilih-panel select.add-pemilih-select option:checked,
   .add-pemilih-panel select.add-pemilih-select option:hover {
      background-color: #1d4ed8 !important;
      color: #ffffff !important;
   }
   .mode-switcher {
      display: inline-flex;
      gap: 8px;
      margin-bottom: 18px;
      flex-wrap: wrap;
   }
   .mode-switcher .btn-mode {
      border-radius: 20px;
      padding: 7px 16px;
      font-weight: 600;
      border: 1px solid rgba(255, 255, 255, 0.24);
      background: rgba(9, 30, 58, 0.75);
      color: #e2e8f0;
      transition: 0.2s;
   }
   .mode-switcher .btn-mode:hover {
      border-color: rgba(255, 255, 255, 0.45);
      color: #ffffff;
   }
   .mode-switcher .btn-mode.active {
      background: rgba(255, 255, 255, 0.2);
      color: #ffffff;
      border-color: #ffffff;
      box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.25);
   }
   .batch-table-wrapper {
      overflow-x: auto;
      margin-top: 10px;
      border-radius: 14px;
      border: 1px solid rgba(255, 255, 255, 0.14);
   }
   .batch-table {
      width: 100%;
      margin-bottom: 0;
      color: #ffffff;
      background: rgba(6, 22, 44, 0.75);
   }
   .batch-table thead th {
      background: rgba(15, 44, 84, 0.95) !important;
      color: #ffffff !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
      font-size: 13px;
      padding: 10px 8px;
      white-space: nowrap;
   }
   .batch-table tbody td {
      vertical-align: middle !important;
      border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
      padding: 8px 6px;
   }
   .batch-table tbody tr:hover td {
      background: rgba(255, 255, 255, 0.08) !important;
   }
   .btn-user-white {
      background: rgba(255, 255, 255, 0.16) !important;
      border: 1px solid rgba(255, 255, 255, 0.35) !important;
      color: #ffffff !important;
      font-weight: 700 !important;
   }
   .btn-user-white:hover {
      background: rgba(255, 255, 255, 0.24) !important;
      color: #ffffff !important;
   }
</style>

<div class="add-pemilih-panel">
   <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-user-plus" style="color: #ffffff;"></i> Tambah Data Pemilih</h3>
   <hr style="border-color: rgba(255, 255, 255, 0.14);" />

   <div class="mode-switcher">
      <button type="button" id="btnModeSingle" class="btn btn-mode <?php echo ($mode_input === 'single') ? 'active' : ''; ?>" onclick="setModePemilih('single')">
         <i class="fa fa-user"></i> Input 1 Pemilih
      </button>
      <button type="button" id="btnModeBatch" class="btn btn-mode <?php echo ($mode_input === 'batch') ? 'active' : ''; ?>" onclick="setModePemilih('batch')">
         <i class="fa fa-users"></i> Input Sekaligus (Maks. 10)
      </button>
   </div>

   <?php if ($pesan_error !== ''): ?>
      <div class="alert alert-warning" role="alert" style="border-radius: 8px; color: #5c3c00; background-color: #fff3cd; border-color: #ffeeba;">
         <i class="fa fa-exclamation-triangle"></i> <?php echo $pesan_error; ?>
      </div>
   <?php endif; ?>

   <form action="" method="post" class="form-horizontal" novalidate>
      <input type="hidden" name="mode_input" id="modeInputField" value="<?php echo htmlspecialchars($mode_input, ENT_QUOTES); ?>" />

      <div class="form-group">
         <label class="col-sm-3 control-label">Periode</label>
         <div class="col-sm-5">
            <select name="periode" class="form-control add-pemilih-select">
               <?php foreach ($daftar_periode_add as $p_item): ?>
                  <option value="<?php echo htmlspecialchars($p_item, ENT_QUOTES); ?>" <?php echo ($nilai_periode === $p_item) ? 'selected' : ''; ?>>
                     <?php echo htmlspecialchars($p_item . ($p_item === $periode_aktif_add ? ' (Aktif)' : ''), ENT_QUOTES); ?>
                  </option>
               <?php endforeach; ?>
            </select>
         </div>
      </div>

      <!-- MODE 1 PEMILIH -->
      <div id="panelSingleInput" style="<?php echo ($mode_input === 'batch') ? 'display:none;' : ''; ?>">
         <div class="row">
            <div class="col-md-9">
               <div class="form-group">
                  <label class="col-sm-4 control-label">No. Token</label>
                  <div class="col-sm-6">
                     <input type="text" name="id_user" class="form-control" placeholder="Masukkan No. Token" value="<?php echo htmlspecialchars($nilai_id_user, ENT_QUOTES); ?>" autocomplete="off" />
                  </div>
               </div>

               <div class="form-group">
                  <label class="col-sm-4 control-label">Nama Pemilih</label>
                  <div class="col-sm-8">
                     <input type="text" name="fullname" class="form-control" placeholder="Masukkan Nama Pemilih" value="<?php echo htmlspecialchars($nilai_fullname, ENT_QUOTES); ?>" autocomplete="off" />
                  </div>
               </div>

               <div class="form-group">
                  <label class="col-sm-4 control-label">Jenis Kelamin</label>
                  <div class="col-sm-8">
                     <label class="radio-inline" style="margin-right: 20px; color: #ffffff;">
                        <input type="radio" name="jk" value="L" <?php echo ($nilai_jk === 'L') ? 'checked' : ''; ?> /> Laki - laki
                     </label>
                     <label class="radio-inline" style="color: #ffffff;">
                        <input type="radio" name="jk" value="P" <?php echo ($nilai_jk === 'P') ? 'checked' : ''; ?> /> Perempuan
                     </label>
                  </div>
               </div>

               <div class="form-group">
                  <label class="col-sm-4 control-label">Status</label>
                  <div class="col-sm-6">
                     <select name="id_kelas" class="form-control add-pemilih-select">
                        <option value="">-- Pilih Status --</option>
                        <?php foreach ($kelas_list as $k): ?>
                           <option value="<?php echo htmlspecialchars($k['id_kelas'], ENT_QUOTES); ?>" <?php echo ($nilai_kelas === $k['id_kelas']) ? 'selected' : ''; ?>>
                              <?php echo htmlspecialchars($k['nama_kelas'], ENT_QUOTES); ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- MODE MASSAL MAKSIMAL 10 PEMILIH -->
      <div id="panelBatchInput" style="<?php echo ($mode_input === 'batch') ? '' : 'display:none;'; ?>">
         <p style="color: #c5d6ea; font-size: 13px; margin-bottom: 8px;">
            Isi maksimal <b>10 data pemilih</b> sekaligus untuk periode yang dipilih. Baris yang kosong tidak akan diproses.
         </p>
         <div class="batch-table-wrapper">
            <table class="table batch-table">
               <thead>
                  <tr>
                     <th style="width: 55px; text-align: center;">Baris</th>
                     <th style="width: 170px;">No. Token</th>
                     <th>Nama Pemilih</th>
                     <th style="width: 150px;">Jenis Kelamin</th>
                     <th style="width: 210px;">Status</th>
                     <th style="width: 75px; text-align: center;">Kosongkan</th>
                  </tr>
               </thead>
               <tbody>
                  <?php for ($i = 0; $i < $max_batch; $i++): ?>
                     <?php $row_b = $batch_rows[$i]; ?>
                     <tr class="batch-row-item">
                        <td style="text-align: center; font-weight: 600;"><?php echo ($i + 1); ?></td>
                        <td>
                           <input type="text" name="batch_id_user[]" class="form-control batch-token" placeholder="No. Token" value="<?php echo htmlspecialchars($row_b['id_user'], ENT_QUOTES); ?>" autocomplete="off" />
                        </td>
                        <td>
                           <input type="text" name="batch_fullname[]" class="form-control batch-name" placeholder="Nama Pemilih" value="<?php echo htmlspecialchars($row_b['fullname'], ENT_QUOTES); ?>" autocomplete="off" />
                        </td>
                        <td>
                           <select name="batch_jk[]" class="form-control add-pemilih-select batch-jk">
                              <option value="">-- Pilih JK --</option>
                              <option value="L" <?php echo ($row_b['jk'] === 'L') ? 'selected' : ''; ?>>Laki - laki</option>
                              <option value="P" <?php echo ($row_b['jk'] === 'P') ? 'selected' : ''; ?>>Perempuan</option>
                           </select>
                        </td>
                        <td>
                           <select name="batch_id_kelas[]" class="form-control add-pemilih-select batch-kelas">
                              <option value="">-- Pilih Status --</option>
                              <?php foreach ($kelas_list as $k): ?>
                                 <option value="<?php echo htmlspecialchars($k['id_kelas'], ENT_QUOTES); ?>" <?php echo ($row_b['id_kelas'] === $k['id_kelas']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($k['nama_kelas'], ENT_QUOTES); ?>
                                 </option>
                              <?php endforeach; ?>
                           </select>
                        </td>
                        <td style="text-align: center;">
                           <button type="button" class="btn btn-user-white btn-xs" title="Kosongkan baris ini" onclick="clearBatchRow(this)">
                              <i class="fa fa-eraser"></i>
                           </button>
                        </td>
                     </tr>
                  <?php endfor; ?>
               </tbody>
            </table>
         </div>
      </div>

      <div class="form-group" style="padding-top: 18px; margin-bottom: 0;">
         <div class="col-sm-9 col-sm-offset-3">
            <button type="submit" name="add_pemilih" class="btn btn-user-white">SIMPAN DATA PEMILIH</button>
            <a href="?page=user<?php echo $nilai_periode !== '' ? '&periode=' . urlencode($nilai_periode) : ''; ?>" class="btn btn-danger">KEMBALI</a>
         </div>
      </div>
   </form>
</div>

<script type="text/javascript">
function setModePemilih(mode) {
   var isBatch = (mode === 'batch');
   var modeField = document.getElementById('modeInputField');
   var panelSingle = document.getElementById('panelSingleInput');
   var panelBatch = document.getElementById('panelBatchInput');
   var btnSingle = document.getElementById('btnModeSingle');
   var btnBatch = document.getElementById('btnModeBatch');

   if (modeField) {
      modeField.value = isBatch ? 'batch' : 'single';
   }
   if (panelSingle) {
      panelSingle.style.display = isBatch ? 'none' : '';
   }
   if (panelBatch) {
      panelBatch.style.display = isBatch ? '' : 'none';
   }
   if (btnSingle) {
      btnSingle.classList.toggle('active', !isBatch);
   }
   if (btnBatch) {
      btnBatch.classList.toggle('active', isBatch);
   }
}

function clearBatchRow(btnEl) {
   var tr = btnEl ? btnEl.closest('tr') : null;
   if (!tr) return;
   tr.querySelectorAll('input[type="text"]').forEach(function(inp) {
      inp.value = '';
   });
   tr.querySelectorAll('select').forEach(function(sel) {
      sel.selectedIndex = 0;
   });
}
</script>