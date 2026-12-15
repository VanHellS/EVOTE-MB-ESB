<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('location:../');
    exit;
}

if (!isset($con)) {
    require_once __DIR__ . '/../include/connection.php';
}

$periode_aktif = trim((string) ($PERIODE_AKTIF ?? ''));
if (isset($con) && $con instanceof mysqli) {
    if ($res_pa = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'periode_aktif' LIMIT 1")) {
        if ($row_pa = $res_pa->fetch_assoc()) {
            $nilai_pa_db = trim((string) $row_pa['nilai_konfig']);
            if ($nilai_pa_db !== '') {
                $periode_aktif = $nilai_pa_db;
            }
        }
        $res_pa->free();
    }
}

$periode = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
    ? trim((string) $_GET['periode'])
    : $periode_aktif;

$daftar_periode_arsip = [];
if ($periode_aktif !== '') {
    $daftar_periode_arsip[] = $periode_aktif;
}
if ($periode !== '' && !in_array($periode, $daftar_periode_arsip, true)) {
    $daftar_periode_arsip[] = $periode;
}
if ($res_dp = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'daftar_periode' LIMIT 1")) {
    if ($row_dp = $res_dp->fetch_assoc()) {
        foreach (explode(',', (string) $row_dp['nilai_konfig']) as $p_item) {
            $p_clean = trim($p_item);
            if ($p_clean !== '' && !in_array($p_clean, $daftar_periode_arsip, true)) {
                $daftar_periode_arsip[] = $p_clean;
            }
        }
    }
    $res_dp->free();
}
foreach (['t_suara', 't_pemilih', 't_golput', 't_kandidat'] as $tbl_p) {
    if ($res_tp = $con->query("SELECT DISTINCT `periode` FROM `{$tbl_p}` WHERE `periode` IS NOT NULL AND `periode` != ''")) {
        while ($row_tp = $res_tp->fetch_assoc()) {
            $p_val = trim((string) $row_tp['periode']);
            if ($p_val !== '' && !in_array($p_val, $daftar_periode_arsip, true)) {
                $daftar_periode_arsip[] = $p_val;
            }
        }
        $res_tp->free();
    }
}
$daftar_periode_arsip = array_values(array_unique($daftar_periode_arsip));
rsort($daftar_periode_arsip);

$pesan_reset = '';
$tipe_pesan_reset = '';
$buka_modal_reset = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_reset_suara'])) {
    $username_input = trim((string) ($_POST['confirm_username'] ?? ''));
    $password_input = (string) ($_POST['confirm_password'] ?? '');
    $periode_reset  = trim((string) ($_POST['periode_reset'] ?? $periode));
    if ($periode_reset === '') {
        $periode_reset = $periode;
    }

    if ($username_input === '' || $password_input === '') {
        $pesan_reset = 'Silakan masukkan username dan password admin terlebih dahulu.';
        $tipe_pesan_reset = 'warning';
        $buka_modal_reset = true;
    } else {
        $id_admin_login = (int) $_SESSION['id_admin'];

        $stmt_admin = $con->prepare("SELECT `username`, `password` FROM `t_admin` WHERE `id_admin` = ? LIMIT 1") or die($con->error);
        $stmt_admin->bind_param('i', $id_admin_login);
        $stmt_admin->execute();
        $stmt_admin->bind_result($db_username, $db_password_hash);
        $ditemukan = $stmt_admin->fetch();
        $stmt_admin->close();

        if (!$ditemukan || !hash_equals((string) $db_username, $username_input) || !password_verify($password_input, (string) $db_password_hash)) {
            $pesan_reset = 'Username atau password admin tidak cocok. Reset suara dibatalkan.';
            $tipe_pesan_reset = 'danger';
            $buka_modal_reset = true;
        } else {
            $con->begin_transaction();

            try {
                $del_suara = $con->prepare("DELETE FROM `t_suara` WHERE `periode` = ?") or die($con->error);
                $del_suara->bind_param('s', $periode_reset);
                $del_suara->execute();
                $del_suara->close();

                $del_pemilih = $con->prepare("DELETE FROM `t_pemilih` WHERE `periode` = ?") or die($con->error);
                $del_pemilih->bind_param('s', $periode_reset);
                $del_pemilih->execute();
                $del_pemilih->close();

                $del_golput = $con->prepare("DELETE FROM `t_golput` WHERE `periode` = ?") or die($con->error);
                $del_golput->bind_param('s', $periode_reset);
                $del_golput->execute();
                $del_golput->close();

                $con->commit();

                echo '<script type="text/javascript">'
                    . 'alert(' . json_encode('Verifikasi berhasil. Data suara periode ' . $periode_reset . ' telah direset dan status pemilih dikembalikan menjadi belum vote.') . ');'
                    . 'window.location.replace("dashboard.php?page=perolehan&periode=' . urlencode($periode_reset) . '");'
                    . '</script>';
                exit;
            } catch (Throwable $e) {
                $con->rollback();
                $pesan_reset = 'Terjadi kendala saat mereset data suara. Silakan coba kembali.';
                $tipe_pesan_reset = 'danger';
                $buka_modal_reset = true;
            }
        }
    }
}
?>
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        color: #fff;
        margin-bottom: 30px;
        margin-top: 20px;
    }

    .btn-white-action {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 22px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
        transition: 0.25s;
    }
    .btn-white-action:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.24);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
        color: #fff;
    }

    .btn-danger-action {
        background: linear-gradient(90deg, #dc2626, #ef4444);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 22px;
        box-shadow: 0 5px 15px rgba(220, 38, 38, 0.3);
        transition: 0.25s;
    }
    .btn-danger-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.45);
        color: #fff;
    }

    .info-golput {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .chart-container {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    select#periode_arsip.form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        height: auto !important;
    }
    select#periode_arsip.form-control:focus {
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    select#periode_arsip.form-control option {
        background-color: #091e3a;
        color: #ffffff;
    }
    select#periode_arsip.form-control option:checked,
    select#periode_arsip.form-control option:hover {
        background-color: #1d4ed8;
        color: #ffffff;
    }

    #modalVerifikasiReset {
        z-index: 99999 !important;
        pointer-events: auto !important;
    }
    #modalVerifikasiReset .modal-dialog,
    #modalVerifikasiReset .modal-content,
    #modalVerifikasiReset form,
    #modalVerifikasiReset input,
    #modalVerifikasiReset button {
        pointer-events: auto !important;
        position: relative;
        z-index: 100000;
    }
    .modal-backdrop {
        z-index: 99990 !important;
    }
</style>

<div class="glass-panel">
    
    <div class="row">
        <div class="col-md-6">
            <h3 style="margin-top:0; font-weight:700;"><i class="fa fa-bar-chart" style="color: #ffffff;"></i> Hasil Perolehan Suara</h3>
            <p style="color:#b0c4de;">
                Periode Ditampilkan: <b><?php echo htmlspecialchars($periode, ENT_QUOTES); ?></b>
                <?php if ($periode_aktif !== ''): ?>
                    &nbsp;|&nbsp; Periode Aktif: <b><?php echo htmlspecialchars($periode_aktif, ENT_QUOTES); ?></b>
                <?php endif; ?>
            </p>
        </div>
        
        <div class="col-md-6 text-right">
            <button type="button" id="save-img" class="btn btn-white-action">
                <i class="fa fa-download"></i> Simpan Grafik
            </button>
            <button type="button" class="btn btn-danger-action" data-toggle="modal" data-target="#modalVerifikasiReset">
                <i class="fa fa-trash"></i> Reset Suara
            </button>
        </div>
    </div>

    <div class="row" style="margin-top: 10px;">
        <div class="col-md-4">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="periode_arsip"><i class="fa fa-calendar" style="color: #ffffff;"></i> Pilih Periode:</label>
                <select id="periode_arsip" class="form-control" onchange="if(this.value){ window.location.href='dashboard.php?page=perolehan&periode=' + encodeURIComponent(this.value); }">
                    <?php foreach ($daftar_periode_arsip as $p_opt): ?>
                        <?php
                        $is_sel = ($p_opt === $periode) ? 'selected' : '';
                        $lbl_opt = ($p_opt === $periode_aktif) ? ($p_opt . ' (Aktif)') : $p_opt;
                        ?>
                        <option value="<?php echo htmlspecialchars($p_opt, ENT_QUOTES); ?>" <?php echo $is_sel; ?>>
                            <?php echo htmlspecialchars($lbl_opt, ENT_QUOTES); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <?php if ($pesan_reset !== ''): ?>
        <div class="alert alert-<?php echo htmlspecialchars($tipe_pesan_reset, ENT_QUOTES); ?>" style="margin-top: 15px; border-radius: 12px;">
            <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($pesan_reset, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <hr style="border-color: rgba(255, 255, 255, 0.14);">

    <?php 
    $gp = $con->prepare("SELECT id FROM t_golput WHERE periode = ?") or die($con->error);
    $gp->bind_param('s', $periode);
    $gp->execute();
    $gp->store_result();
    $jml_golput = $gp->num_rows();
    $gp->close();

    $pm = $con->prepare("SELECT id FROM t_pemilih WHERE periode = ?") or die($con->error);
    $pm->bind_param('s', $periode);
    $pm->execute();
    $pm->store_result();
    $jml_pemilih_vote = $pm->num_rows();
    $pm->close();
    ?>

    <div class="row">
        <div class="col-md-12 text-center">
            <div class="info-golput">
                <i class="fa fa-users" style="color: #ffffff;"></i> Total Sudah Memilih : <?php echo (int) $jml_pemilih_vote; ?>
                &nbsp;&nbsp;|&nbsp;&nbsp;
                <i class="fa fa-ban" style="color: #ffffff;"></i> Total Golput : <?php echo (int) $jml_golput; ?> Suara
            </div>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="canvas" style="width: 100%; height: 450px;"></canvas>
    </div>

</div>

<div class="modal fade" id="modalVerifikasiReset" tabindex="-1" role="dialog" aria-labelledby="modalVerifikasiResetLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background: #0b2240; color: #fff; border: 1px solid rgba(255, 255, 255, 0.22); border-radius: 18px;">
            <form action="" method="post" autocomplete="off">
                <div class="modal-header" style="border-bottom-color: rgba(255, 255, 255, 0.14);">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup" style="color: #fff; opacity: 0.85;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="modalVerifikasiResetLabel" style="font-weight: 700; color: #ffffff;">
                        <i class="fa fa-lock" style="color: #ffffff;"></i> Verifikasi Reset Suara
                    </h4>
                </div>
                <div class="modal-body">
                    <p style="color: #ffffff; margin-bottom: 15px;">
                        Semua data suara, catatan pemilih, dan golput pada periode <b><?php echo htmlspecialchars($periode, ENT_QUOTES); ?></b> akan dihapus dan status pemilih kembali menjadi belum vote.
                    </p>
                    <p style="color: #cfd8dc; font-size: 13px; margin-bottom: 18px;">
                        Masukkan kembali <b>Username</b> dan <b>Password</b> akun admin yang sedang login untuk mengonfirmasi.
                    </p>

                    <input type="hidden" name="periode_reset" value="<?php echo htmlspecialchars($periode, ENT_QUOTES); ?>" />

                    <div class="form-group">
                        <label for="confirm_username">Username Admin</label>
                        <input type="text" id="confirm_username" name="confirm_username" class="form-control" style="background: rgba(255, 255, 255, 0.12); color: #fff; border-color: rgba(255, 255, 255, 0.25);" placeholder="Masukkan username admin" required />
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Password Admin</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" style="background: rgba(255, 255, 255, 0.12); color: #fff; border-color: rgba(255, 255, 255, 0.25);" placeholder="Masukkan password admin" required />
                    </div>
                </div>
                <div class="modal-footer" style="border-top-color: rgba(255, 255, 255, 0.14);">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 10px; padding: 8px 20px;">Batal</button>
                    <button type="submit" name="konfirmasi_reset_suara" class="btn btn-danger-action">
                        <i class="fa fa-check"></i> Konfirmasi &amp; Reset Suara
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
(function() {
    var modalEl = document.getElementById('modalVerifikasiReset');
    if (modalEl && modalEl.parentNode !== document.body) {
        document.body.appendChild(modalEl);
    }

    if (window.jQuery && typeof jQuery.fn.modal === 'function') {
        jQuery(function($) {
            $('#modalVerifikasiReset').appendTo('body');
            $('#modalVerifikasiReset').on('shown.bs.modal', function() {
                $('#confirm_username').trigger('focus');
            });
            <?php if ($buka_modal_reset): ?>
            $('#modalVerifikasiReset').modal('show');
            <?php endif; ?>
        });
    }
})();
</script>