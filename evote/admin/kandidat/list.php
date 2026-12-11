<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('location: ../');
    exit;
}

if (!isset($con)) {
    require_once __DIR__ . '/../../include/connection.php';
}

$periode_aktif = '2026/2027';
if ($res_cfg = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'periode_aktif' LIMIT 1")) {
    if ($row_cfg = $res_cfg->fetch_assoc()) {
        if (trim((string) $row_cfg['nilai_konfig']) !== '') {
            $periode_aktif = trim((string) $row_cfg['nilai_konfig']);
        }
    }
    $res_cfg->free();
}

$daftar_periode = [];
if ($res_dp = $con->query("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = 'daftar_periode' LIMIT 1")) {
    if ($row_dp = $res_dp->fetch_assoc()) {
        foreach (explode(',', (string) $row_dp['nilai_konfig']) as $p_item) {
            $p_bersih = trim($p_item);
            if ($p_bersih !== '' && !in_array($p_bersih, $daftar_periode, true)) {
                $daftar_periode[] = $p_bersih;
            }
        }
    }
    $res_dp->free();
}

if ($res_p = $con->query("SELECT DISTINCT `periode` FROM `t_kandidat` WHERE `periode` IS NOT NULL AND `periode` != '' ORDER BY `periode` DESC")) {
    while ($row_p = $res_p->fetch_assoc()) {
        $p_val = trim((string) $row_p['periode']);
        if ($p_val !== '' && !in_array($p_val, $daftar_periode, true)) {
            $daftar_periode[] = $p_val;
        }
    }
    $res_p->free();
}

for ($i = 2023; $i <= (int) date('Y') + 1; $i++) {
    $p_gen = $i . '/' . ($i + 1);
    if (!in_array($p_gen, $daftar_periode, true)) {
        $daftar_periode[] = $p_gen;
    }
}

if (!in_array($periode_aktif, $daftar_periode, true)) {
    array_unshift($daftar_periode, $periode_aktif);
}

$periode_terpilih = trim((string) ($_GET['periode'] ?? $periode_aktif));
if ($periode_terpilih === '') {
    $periode_terpilih = $periode_aktif;
}

$kandidat_list = [];
$stmt_knd = $con->prepare("SELECT `id_kandidat`, `no_urut`, `nama_calon`, `foto`, `periode` FROM `t_kandidat` WHERE `periode` = ? ORDER BY `no_urut` ASC");
if ($stmt_knd) {
    $stmt_knd->bind_param('s', $periode_terpilih);
    $stmt_knd->execute();
    $stmt_knd->bind_result($k_id, $k_urut, $k_nama, $k_foto, $k_periode);
    while ($stmt_knd->fetch()) {
        $kandidat_list[] = [
            'id_kandidat' => (int) $k_id,
            'no_urut'     => (int) $k_urut,
            'nama_calon'  => (string) $k_nama,
            'foto'        => (string) $k_foto,
            'periode'     => (string) $k_periode,
        ];
    }
    $stmt_knd->close();
}
?>

<style>
    .kandidat-list-wrap {
        color: #ffffff;
    }
    .kandidat-list-wrap select#periode.form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        height: auto !important;
    }
    .kandidat-list-wrap select#periode.form-control:focus {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .kandidat-list-wrap select#periode.form-control option,
    .kandidat-list-wrap select#periode.form-control optgroup {
        background-color: #091e3a;
        color: #ffffff;
    }
    .kandidat-list-wrap select#periode.form-control option:checked,
    .kandidat-list-wrap select#periode.form-control option:hover,
    .kandidat-list-wrap select#periode.form-control option:focus {
        background-color: #1d4ed8;
        color: #ffffff;
    }
    .kandidat-card-item {
        background: rgba(13, 39, 71, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 24px;
        text-align: center;
        position: relative;
    }
    .kandidat-no-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 10px;
        border-radius: 8px;
    }
    .kandidat-photo-frame {
        width: 100%;
        height: 230px;
        border-radius: 12px;
        overflow: hidden;
        margin-top: 24px;
        margin-bottom: 14px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.06);
    }
    .kandidat-photo-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .kandidat-action-btn {
        display: block;
        width: 100%;
        margin-top: 8px;
        font-weight: 700;
        border-radius: 8px;
    }
    .btn-kandidat-white {
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
    }
    .btn-kandidat-white:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        color: #ffffff !important;
    }
</style>

<div class="kandidat-list-wrap">
    <div class="row">
        <div class="col-md-9 col-sm-8">
            <h3 style="font-weight: 700;"><i class="fa fa-user-circle-o" style="color: #ffffff;"></i> Daftar Kandidat</h3>
        </div>
        <div class="col-md-3 col-sm-4" style="padding-top: 10px; text-align: right;">
            <a class="btn btn-kandidat-white" style="font-weight: 700;" href="?page=kandidat&action=tambah&periode=<?php echo urlencode($periode_terpilih); ?>">
                <i class="fa fa-plus-circle"></i> TAMBAH KANDIDAT
            </a>
        </div>
    </div>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <div class="row">
        <div class="col-md-5 col-sm-8">
            <label for="periode" style="display: block; margin-bottom: 8px; font-weight: 600;">
                Pilih Periode (Tampilan Kandidat):
            </label>
            <select id="periode" name="periode" class="form-control">
                <?php foreach ($daftar_periode as $item_p): ?>
                    <?php $label_p = $item_p . ($item_p === $periode_aktif ? ' (Periode Aktif Voting)' : ''); ?>
                    <option value="<?php echo htmlspecialchars($item_p, ENT_QUOTES); ?>" <?php echo $item_p === $periode_terpilih ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($label_p, ENT_QUOTES); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <br />

    <div class="row" id="data">
        <?php if (!empty($kandidat_list)): ?>
            <?php foreach ($kandidat_list as $knd): ?>
                <?php
                $file_foto = trim($knd['foto']);
                if ($file_foto === '' || !file_exists(__DIR__ . '/../../assets/img/kandidat/' . basename($file_foto))) {
                    $file_foto = 'default.png';
                }
                $url_foto = '../assets/img/kandidat/' . rawurlencode(basename($file_foto));
                ?>
                <div class="col-md-4 col-sm-6">
                    <div class="kandidat-card-item">
                        <span class="kandidat-no-badge">No. <?php echo (int) $knd['no_urut']; ?></span>
                        <div class="kandidat-photo-frame">
                            <img src="<?php echo htmlspecialchars($url_foto, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($knd['nama_calon'], ENT_QUOTES); ?>" />
                        </div>
                        <h4 style="font-weight: 700; margin-bottom: 12px; min-height: 44px;">
                            <?php echo htmlspecialchars(strtoupper($knd['nama_calon']), ENT_QUOTES); ?>
                        </h4>
                        <a href="?page=kandidat&action=edit&id=<?php echo (int) $knd['id_kandidat']; ?>" class="btn btn-warning kandidat-action-btn">
                            EDIT
                        </a>
                        <a href="?page=kandidat&action=detail&id=<?php echo (int) $knd['id_kandidat']; ?>" class="btn btn-kandidat-white kandidat-action-btn">
                            DETAIL
                        </a>
                        <a href="?page=kandidat&action=hapus&id=<?php echo (int) $knd['id_kandidat']; ?>" onclick="return confirm('Yakin ingin menghapus kandidat ini?');" class="btn btn-danger kandidat-action-btn">
                            HAPUS
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-md-12">
                <div class="alert alert-info" style="border-radius: 12px;">
                    Belum ada data kandidat pada periode <strong><?php echo htmlspecialchars($periode_terpilih, ENT_QUOTES); ?></strong>.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function () {
    var selectPeriode = document.getElementById('periode');
    if (selectPeriode) {
        selectPeriode.addEventListener('change', function () {
            var val = this.value;
            if (!val) {
                return;
            }
            var targetUrl = 'dashboard.php?page=kandidat&periode=' + encodeURIComponent(val);
            window.location.href = targetUrl;
        });
    }
})();
</script>