<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ../');
   exit;
}

if (!function_exists('kandidat_slug_periode')) {
    function kandidat_slug_periode(string $periode): string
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

if (isset($_GET['action'])) {
   switch ($_GET['action']) {
      case 'tambah':
         include('./kandidat/add.php');
         break;
      case 'edit':
         include('./kandidat/edit.php');
         break;
      case 'view':
         include('./kandidat/view.php');
         break;
      case 'hapus':
         if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $sql_img = $con->prepare("SELECT foto, periode FROM t_kandidat WHERE id_kandidat = ?");
            $sql_img->bind_param('i', $id);
            $sql_img->execute();
            $sql_img->store_result();
            $sql_img->bind_result($foto_name, $periode_knd);
            $sql_img->fetch();
            $sql_img->close();

            $foto_rel = ltrim(str_replace('\\', '/', trim((string) $foto_name)), '/');
            if ($foto_rel !== '' && strtolower(basename($foto_rel)) !== 'default.png') {
                $base_dir = __DIR__ . '/../assets/img/kandidat';
                $folder_p = kandidat_slug_periode((string) $periode_knd);
                $kandidat_file = [
                    $base_dir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $foto_rel),
                    $base_dir . DIRECTORY_SEPARATOR . $folder_p . DIRECTORY_SEPARATOR . basename($foto_rel),
                    $base_dir . DIRECTORY_SEPARATOR . basename($foto_rel),
                ];
                foreach ($kandidat_file as $path) {
                    if (is_file($path)) {
                        @unlink($path);
                        break;
                    }
                }
            }

            $sql = $con->prepare("DELETE FROM t_kandidat WHERE id_kandidat = ?");
            $sql->bind_param('i', $id);
            $sql->execute();
            $sql->close();
            $redirect_p = trim((string) $periode_knd) !== '' ? '&periode=' . urlencode(trim((string) $periode_knd)) : '';
            echo '<script>window.location.replace("?page=kandidat' . $redirect_p . '");</script>';
         }
         break;
   }
} else {

$periode_aktif_setting = !empty($PERIODE_AKTIF) ? trim((string) $PERIODE_AKTIF) : '2026/2027';
if (isset($con) && $con instanceof mysqli) {
    if ($res_aktif = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'periode_aktif' LIMIT 1")) {
        if ($row_aktif = $res_aktif->fetch_assoc()) {
            $nilai_aktif_db = trim((string) $row_aktif['nilai_konfig']);
            if ($nilai_aktif_db !== '') {
                $periode_aktif_setting = $nilai_aktif_db;
            }
        }
        $res_aktif->free();
    }
}

$periode_terpilih_knd = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
    ? trim((string) $_GET['periode'])
    : $periode_aktif_setting;

$tahun_list = [];
if ($periode_aktif_setting !== '') {
    $tahun_list[] = $periode_aktif_setting;
}
if ($periode_terpilih_knd !== '' && !in_array($periode_terpilih_knd, $tahun_list, true)) {
    $tahun_list[] = $periode_terpilih_knd;
}

if (isset($con) && $con instanceof mysqli) {
    if ($res_dp = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'daftar_periode' LIMIT 1")) {
        if ($row_dp = $res_dp->fetch_assoc()) {
            foreach (explode(',', (string) $row_dp['nilai_konfig']) as $p_item) {
                $p_bersih = trim($p_item);
                if ($p_bersih !== '' && !in_array($p_bersih, $tahun_list, true)) {
                    $tahun_list[] = $p_bersih;
                }
            }
        }
        $res_dp->free();
    }

    if ($q_tahun = $con->query("SELECT DISTINCT `periode` FROM `t_kandidat` WHERE `periode` IS NOT NULL AND `periode` != '' ORDER BY `periode` DESC")) {
        while ($row = $q_tahun->fetch_assoc()) {
            $p_knd = trim((string) $row['periode']);
            if ($p_knd !== '' && !in_array($p_knd, $tahun_list, true)) {
                $tahun_list[] = $p_knd;
            }
        }
        $q_tahun->free();
    }
}

$tahun_list = array_unique($tahun_list);
rsort($tahun_list);
?>
<style>
    .kandidat-glass-panel {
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
    .kandidat-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }
    .kandidat-index-wrap select#periode.form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        height: auto !important;
    }
    .kandidat-index-wrap select#periode.form-control:focus {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .kandidat-index-wrap select#periode.form-control option,
    .kandidat-index-wrap select#periode.form-control optgroup {
        background-color: #091e3a;
        color: #ffffff;
    }
    .kandidat-index-wrap select#periode.form-control option:checked,
    .kandidat-index-wrap select#periode.form-control option:hover,
    .kandidat-index-wrap select#periode.form-control option:focus {
        background-color: #1d4ed8;
        color: #ffffff;
    }
    .btn-kandidat-add-white {
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 9px 16px !important;
        font-weight: 600 !important;
    }
    .btn-kandidat-add-white:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        color: #ffffff !important;
    }
</style>

<div class="kandidat-glass-panel kandidat-index-wrap">
    <div class="kandidat-header-bar">
        <div>
            <h3 style="margin: 0; font-weight: 700;"><i class="fa fa-user-circle-o" style="color: #ffffff;"></i> Daftar Kandidat</h3>
            <p style="color: #b0c4de; margin: 6px 0 0; font-size: 13px;">
                Periode Ditampilkan: <b><?php echo htmlspecialchars($periode_terpilih_knd, ENT_QUOTES); ?></b>
            </p>
        </div>
        <div>
            <a class="btn btn-kandidat-add-white" href="?page=kandidat&action=tambah">
                <i class="fa fa-plus-circle"></i> Tambah Kandidat
            </a>
        </div>
    </div>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="periode"><i class="fa fa-calendar" style="color: #ffffff;"></i> Pilih Periode:</label>
                <select id="periode" class="form-control">
                    <?php
                    foreach ($tahun_list as $thn) {
                        $selected = ($thn === $periode_terpilih_knd) ? 'selected' : '';
                        $label = ($thn === $periode_aktif_setting) ? ($thn . ' (Aktif)') : $thn;
                        echo '<option value="' . htmlspecialchars($thn, ENT_QUOTES) . '" ' . $selected . '>' . htmlspecialchars($label, ENT_QUOTES) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
    </div>

    <div id="data"></div>
</div>

<?php } ?>