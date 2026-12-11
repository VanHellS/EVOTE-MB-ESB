<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('location: ../');
    exit;
}

if (!isset($con)) {
    require_once __DIR__ . '/../include/connection.php';
}

$pesan_sukses = '';
$pesan_error  = '';

function ambil_konfig(mysqli $con, string $nama_konfig, string $default = ''): string
{
    $stmt = $con->prepare("SELECT `nilai_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = ? LIMIT 1");
    if (!$stmt) {
        return $default;
    }
    $stmt->bind_param('s', $nama_konfig);
    $stmt->execute();
    $stmt->bind_result($nilai);
    $ditemukan = $stmt->fetch();
    $stmt->close();

    return $ditemukan ? (string) $nilai : $default;
}

function simpan_konfig(mysqli $con, string $nama_konfig, string $nilai_konfig): bool
{
    $stmt_cek = $con->prepare("SELECT `id_konfig` FROM `t_konfigurasi` WHERE `nama_konfig` = ? LIMIT 1");
    if (!$stmt_cek) {
        return false;
    }
    $stmt_cek->bind_param('s', $nama_konfig);
    $stmt_cek->execute();
    $stmt_cek->store_result();
    $ada = $stmt_cek->num_rows > 0;
    $stmt_cek->close();

    if ($ada) {
        $stmt_upd = $con->prepare("UPDATE `t_konfigurasi` SET `nilai_konfig` = ? WHERE `nama_konfig` = ?");
        if (!$stmt_upd) {
            return false;
        }
        $stmt_upd->bind_param('ss', $nilai_konfig, $nama_konfig);
        $ok = $stmt_upd->execute();
        $stmt_upd->close();
        return (bool) $ok;
    }

    $stmt_ins = $con->prepare("INSERT INTO `t_konfigurasi` (`nama_konfig`, `nilai_konfig`) VALUES (?, ?)");
    if (!$stmt_ins) {
        return false;
    }
    $stmt_ins->bind_param('ss', $nama_konfig, $nilai_konfig);
    $ok = $stmt_ins->execute();
    $stmt_ins->close();
    return (bool) $ok;
}

$periode_aktif_db = trim(ambil_konfig($con, 'periode_aktif', '2026/2027'));
if ($periode_aktif_db === '') {
    $periode_aktif_db = '2026/2027';
}

$waktu_vote_raw_db = trim(ambil_konfig($con, 'waktu_vote', '45'));
$durasi_vote_db = (filter_var($waktu_vote_raw_db, FILTER_VALIDATE_INT) !== false && (int) $waktu_vote_raw_db > 0)
    ? (int) $waktu_vote_raw_db
    : 45;

$daftar_periode_db_str = trim(ambil_konfig($con, 'daftar_periode', '2026/2027,2027/2028'));
$daftar_periode = [];
foreach (explode(',', $daftar_periode_db_str) as $bagian_p) {
    $p_bersih = trim($bagian_p);
    if ($p_bersih !== '' && !in_array($p_bersih, $daftar_periode, true)) {
        $daftar_periode[] = $p_bersih;
    }
}
if (!in_array($periode_aktif_db, $daftar_periode, true)) {
    array_unshift($daftar_periode, $periode_aktif_db);
}

$periode_baru_input = '';
$periode_aktif_pilihan = $periode_aktif_db;
$durasi_vote_input = (string) $durasi_vote_db;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_periode'])) {
    $periode_baru_input = trim((string) ($_POST['periode_baru'] ?? ''));

    if ($periode_baru_input === '') {
        $pesan_error = 'Silakan isi format periode baru terlebih dahulu (contoh: 2028/2029).';
    } elseif (!preg_match('/^\d{4}\/\d{4}$/', $periode_baru_input)) {
        $pesan_error = 'Format periode harus YYYY/YYYY (contoh: 2028/2029).';
    } else {
        if (!in_array($periode_baru_input, $daftar_periode, true)) {
            $daftar_periode[] = $periode_baru_input;
        }
        $daftar_periode_baru_str = implode(',', $daftar_periode);
        if (simpan_konfig($con, 'daftar_periode', $daftar_periode_baru_str)) {
            $periode_aktif_pilihan = $periode_baru_input;
            $pesan_sukses = 'Opsi periode ' . $periode_baru_input . ' berhasil ditambahkan.';
            $periode_baru_input = '';
        } else {
            $pesan_error = 'Opsi periode baru belum berhasil disimpan.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_pengaturan'])) {
    $periode_aktif_pilihan = trim((string) ($_POST['periode_aktif'] ?? $periode_aktif_db));
    $durasi_raw = trim((string) ($_POST['durasi_vote'] ?? (string) $durasi_vote_db));

    if ($periode_aktif_pilihan === '') {
        $pesan_error = 'Silakan pilih Periode Aktif Voting.';
    } elseif (filter_var($durasi_raw, FILTER_VALIDATE_INT) === false || (int) $durasi_raw < 10 || (int) $durasi_raw > 600) {
        $pesan_error = 'Durasi vote harus berupa angka bulat antara 10 sampai 600 detik.';
        $durasi_vote_input = $durasi_raw;
    } else {
        $durasi_int = (int) $durasi_raw;
        if (!in_array($periode_aktif_pilihan, $daftar_periode, true)) {
            $daftar_periode[] = $periode_aktif_pilihan;
            simpan_konfig($con, 'daftar_periode', implode(',', $daftar_periode));
        }

        $ok_periode = simpan_konfig($con, 'periode_aktif', $periode_aktif_pilihan);
        $ok_waktu   = simpan_konfig($con, 'waktu_vote', (string) $durasi_int);

        if ($ok_periode && $ok_waktu) {
            $periode_aktif_db = $periode_aktif_pilihan;
            $durasi_vote_db   = $durasi_int;
            $durasi_vote_input = (string) $durasi_int;
            $PERIODE_AKTIF    = $periode_aktif_db;
            $DURASI_VOTE      = $durasi_vote_db;
            $pesan_sukses = 'Pengaturan sistem berhasil disimpan.';
        } else {
            $pesan_error = 'Pengaturan belum berhasil disimpan. Silakan coba kembali.';
        }
    }
}
?>

<style>
    .setting-panel-wrap {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 25px;
        padding: 28px 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        color: #ffffff;
        margin-top: 10px;
    }
    .setting-subbox {
        background: rgba(9, 30, 58, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 16px;
        padding: 20px 22px;
        margin-bottom: 24px;
    }
    .setting-panel-wrap .form-control,
    .setting-panel-wrap select.form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 9px 14px !important;
        height: auto !important;
    }
    .setting-panel-wrap .form-control:focus,
    .setting-panel-wrap select.form-control:focus {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .setting-panel-wrap select.form-control option,
    .setting-panel-wrap select.form-control optgroup {
        background-color: #091e3a;
        color: #ffffff;
    }
    .setting-panel-wrap select.form-control option:checked,
    .setting-panel-wrap select.form-control option:hover,
    .setting-panel-wrap select.form-control option:focus {
        background-color: #1d4ed8;
        color: #ffffff;
    }
    .btn-setting-white {
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        border-radius: 10px !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.25);
    }
    .btn-setting-white:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        color: #ffffff !important;
    }
</style>

<div class="setting-panel-wrap">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-cogs" style="color: #ffffff;"></i> Pengaturan Sistem</h3>
    <p style="color: #b0c4de; margin-bottom: 0; font-size: 13px;">
        Atur opsi periode pemilihan, periode aktif voting, serta durasi waktu bilik suara.
    </p>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <?php if ($pesan_sukses !== ''): ?>
        <div class="alert alert-success" role="alert" style="border-radius: 12px;">
            <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($pesan_sukses, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan_error !== ''): ?>
        <div class="alert alert-warning" role="alert" style="border-radius: 12px; color: #5c3c00; background-color: #fff3cd; border-color: #ffeeba;">
            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($pesan_error, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <div class="setting-subbox">
        <h4 style="margin-top: 0; font-weight: 700;"><i class="fa fa-calendar-plus-o" style="color: #ffffff;"></i> Tambah Opsi Periode</h4>
        <p style="color: #c5d6ea; margin-bottom: 15px;">
            Menambah opsi periode baru (untuk menyiapkan kandidat tahun berikutnya) tanpa mengubah periode aktif voting saat ini.
        </p>
        <form action="" method="post" class="form-inline">
            <div class="form-group" style="margin-right: 10px; margin-bottom: 8px;">
                <input
                    type="text"
                    name="periode_baru"
                    class="form-control"
                    placeholder="Contoh: 2028/2029"
                    value="<?php echo htmlspecialchars($periode_baru_input, ENT_QUOTES); ?>"
                    autocomplete="off"
                    style="min-width: 240px;"
                />
            </div>
            <button type="submit" name="tambah_periode" class="btn btn-setting-white" style="padding: 9px 18px; margin-bottom: 8px;">
                <i class="fa fa-plus-circle"></i> TAMBAH PERIODE
            </button>
        </form>
    </div>

    <form action="" method="post" class="form-horizontal" novalidate>
        <div class="form-group">
            <label for="periode_aktif" class="col-sm-3 control-label"><i class="fa fa-calendar-check-o" style="color: #ffffff;"></i> Periode Aktif Voting</label>
            <div class="col-sm-6">
                <select id="periode_aktif" name="periode_aktif" class="form-control">
                    <?php foreach ($daftar_periode as $item_p): ?>
                        <?php $label_p = $item_p . ($item_p === $periode_aktif_db ? ' (Aktif)' : ''); ?>
                        <option value="<?php echo htmlspecialchars($item_p, ENT_QUOTES); ?>" <?php echo $item_p === $periode_aktif_pilihan ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($label_p, ENT_QUOTES); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="durasi_vote" class="col-sm-3 control-label"><i class="fa fa-clock-o" style="color: #ffffff;"></i> Durasi Vote (Detik)</label>
            <div class="col-sm-6">
                <input
                    type="number"
                    id="durasi_vote"
                    name="durasi_vote"
                    class="form-control"
                    min="10"
                    max="600"
                    step="1"
                    value="<?php echo htmlspecialchars($durasi_vote_input, ENT_QUOTES); ?>"
                />
                <small style="color: #b0c4de; display: block; margin-top: 6px;"><i class="fa fa-info-circle"></i> Waktu hitung mundur per pemilih.</small>
            </div>
        </div>

        <div class="form-group" style="padding-top: 10px; margin-bottom: 0;">
            <div class="col-sm-6 col-sm-offset-3">
                <button type="submit" name="simpan_pengaturan" class="btn btn-setting-white" style="padding: 10px 22px;">
                    <i class="fa fa-save"></i> SIMPAN PENGATURAN
                </button>
            </div>
        </div>
    </form>
</div>