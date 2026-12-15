<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('location:../');
    exit;
}

if (!isset($con)) {
    require_once __DIR__ . '/../../include/connection.php';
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

if (!function_exists('kandidat_slug_nama')) {
    function kandidat_slug_nama(string $nama): string
    {
        $slug = strtolower(trim($nama));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim((string) $slug, '-');
        return $slug !== '' ? $slug : 'kandidat';
    }
}

$periode_default = trim((string) ($_GET['periode'] ?? ($PERIODE_AKTIF ?? '')));
$no_urut = '';
$periode_knd = $periode_default;
$nama_calon = '';
$visi = '';
$misi = '';
$pesan_error = '';

$daftar_periode = [];
if ($periode_default !== '') {
    $daftar_periode[] = $periode_default;
}
if (isset($PERIODE_AKTIF) && trim((string) $PERIODE_AKTIF) !== '' && !in_array(trim((string) $PERIODE_AKTIF), $daftar_periode, true)) {
    $daftar_periode[] = trim((string) $PERIODE_AKTIF);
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
if (empty($daftar_periode)) {
    $daftar_periode[] = '2026/2027';
    $daftar_periode[] = '2027/2028';
}
if ($periode_knd === '') {
    $periode_knd = $daftar_periode[0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kandidat'])) {
    $no_urut_raw = trim((string) ($_POST['no_urut'] ?? ''));
    $periode_knd = trim((string) ($_POST['periode'] ?? $periode_knd));
    $nama_calon  = trim((string) ($_POST['nama_calon'] ?? ''));
    $visi        = trim((string) ($_POST['visi'] ?? ''));
    $misi        = trim((string) ($_POST['misi'] ?? ''));
    $no_urut     = $no_urut_raw;

    $kosong = [];
    if ($no_urut_raw === '') {
        $kosong[] = 'No. Urut';
    }
    if ($periode_knd === '') {
        $kosong[] = 'Periode Kandidat';
    }
    if ($nama_calon === '') {
        $kosong[] = 'Nama Kandidat';
    }
    if ($visi === '') {
        $kosong[] = 'Visi';
    }
    if ($misi === '') {
        $kosong[] = 'Misi';
    }

    if (!empty($kosong)) {
        $pesan_error = 'Mohon lengkapi bagian berikut terlebih dahulu: ' . implode(', ', $kosong) . '.';
    } elseif (filter_var($no_urut_raw, FILTER_VALIDATE_INT) === false || (int) $no_urut_raw < 1 || (int) $no_urut_raw > 3) {
        $pesan_error = 'No. Urut hanya diperbolehkan 1 sampai 3.';
    } else {
        $no_urut_int = (int) $no_urut_raw;

        $stmt_dup = $con->prepare("SELECT `id_kandidat` FROM `t_kandidat` WHERE `periode` = ? AND `no_urut` = ? LIMIT 1") or die($con->error);
        $stmt_dup->bind_param('si', $periode_knd, $no_urut_int);
        $stmt_dup->execute();
        $stmt_dup->store_result();
        $sudah_dipakai = $stmt_dup->num_rows > 0;
        $stmt_dup->close();

        if ($sudah_dipakai) {
            $pesan_error = 'No. Urut tersebut sudah digunakan pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
        } else {
            $foto_simpan = 'default.png';

            if (isset($_FILES['foto']) && isset($_FILES['foto']['error']) && (int) $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ((int) $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo((string) $_FILES['foto']['name'], PATHINFO_EXTENSION));
                    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
                    if (!in_array($ext, $allowed_ext, true)) {
                        $pesan_error = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
                    } else {
                        $folder_periode = kandidat_slug_periode($periode_knd);
                        $dir_upload = __DIR__ . '/../../assets/img/kandidat/' . $folder_periode . '/';
                        if (!is_dir($dir_upload)) {
                            mkdir($dir_upload, 0777, true);
                        }
                        $nama_file_baru = $no_urut_int . '-' . kandidat_slug_nama($nama_calon) . '.' . $ext;
                        if (move_uploaded_file($_FILES['foto']['tmp_name'], $dir_upload . $nama_file_baru)) {
                            $foto_simpan = $folder_periode . '/' . $nama_file_baru;
                        } else {
                            $pesan_error = 'Foto kandidat belum berhasil diunggah. Silakan coba kembali.';
                        }
                    }
                } else {
                    $pesan_error = 'Terjadi kendala saat mengunggah foto kandidat.';
                }
            }

            if ($pesan_error === '') {
                try {
                    $stmt_ins = $con->prepare("INSERT INTO `t_kandidat` (`no_urut`, `nama_calon`, `foto`, `visi`, `misi`, `periode`) VALUES (?, ?, ?, ?, ?, ?)");
                    if (!$stmt_ins) {
                        throw new Exception('Gagal menyiapkan penyimpanan data');
                    }
                    $stmt_ins->bind_param('isssss', $no_urut_int, $nama_calon, $foto_simpan, $visi, $misi, $periode_knd);
                    $berhasil = $stmt_ins->execute();
                    $errno = $stmt_ins->errno;
                    $stmt_ins->close();

                    if ($berhasil) {
                        echo '<script type="text/javascript">alert("Data kandidat berhasil ditambahkan."); window.location.replace("dashboard.php?page=kandidat&periode=' . urlencode($periode_knd) . '");</script>';
                        exit;
                    }

                    if ((int) $errno === 1062) {
                        $pesan_error = 'No. Urut tersebut sudah digunakan pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
                    } else {
                        $pesan_error = 'Data kandidat belum berhasil disimpan. Silakan coba kembali.';
                    }
                } catch (Throwable $e) {
                    if ((int) $e->getCode() === 1062 || (int) $con->errno === 1062) {
                        $pesan_error = 'No. Urut tersebut sudah digunakan pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
                    } else {
                        $pesan_error = 'Data kandidat belum berhasil disimpan. Silakan coba kembali.';
                    }
                }
            }
        }
    }
}
?>

<style>
    .kandidat-tambah-panel {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        color: #ffffff;
        margin-top: 20px;
        margin-bottom: 30px;
    }
    .kandidat-tambah-panel .form-control,
    .kandidat-tambah-panel select.form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 9px 14px !important;
        height: auto !important;
    }
    .kandidat-tambah-panel .form-control:focus,
    .kandidat-tambah-panel select.form-control:focus {
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .kandidat-tambah-panel select.form-control option {
        background-color: #091e3a;
        color: #ffffff;
    }
    .kandidat-tambah-panel select.form-control option:checked,
    .kandidat-tambah-panel select.form-control option:hover {
        background-color: #1d4ed8;
        color: #ffffff;
    }
    .btn-kandidat-white {
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        border-radius: 10px !important;
    }
    .btn-kandidat-white:hover {
        background: rgba(255, 255, 255, 0.24) !important;
        color: #ffffff !important;
    }
</style>

<div class="kandidat-tambah-panel">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-user-plus" style="color: #ffffff;"></i> Tambah Kandidat</h3>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <?php if ($pesan_error !== ''): ?>
        <div class="alert alert-warning" role="alert" style="border-radius: 10px; color: #5c3c00; background-color: #fff3cd; border-color: #ffeeba;">
            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($pesan_error, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" novalidate>
        <div class="form-group">
            <label for="no_urut" class="col-sm-3 control-label">No. Urut</label>
            <div class="col-sm-4">
                <input
                    type="number"
                    id="no_urut"
                    name="no_urut"
                    class="form-control"
                    min="1"
                    max="3"
                    step="1"
                    value="<?php echo htmlspecialchars($no_urut, ENT_QUOTES); ?>"
                />
                <small style="color: #b0c4de; display: block; margin-top: 5px;">Hanya angka 1 sampai 3.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="periode" class="col-sm-3 control-label">Periode Kandidat</label>
            <div class="col-sm-8">
                <select id="periode" name="periode" class="form-control">
                    <?php foreach ($daftar_periode as $item_periode): ?>
                        <option value="<?php echo htmlspecialchars($item_periode, ENT_QUOTES); ?>" <?php echo $item_periode === $periode_knd ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($item_periode, ENT_QUOTES); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="nama_calon" class="col-sm-3 control-label">Nama Kandidat</label>
            <div class="col-sm-8">
                <input
                    type="text"
                    id="nama_calon"
                    name="nama_calon"
                    class="form-control"
                    value="<?php echo htmlspecialchars($nama_calon, ENT_QUOTES); ?>"
                    autocomplete="off"
                />
            </div>
        </div>

        <div class="form-group">
            <label for="foto" class="col-sm-3 control-label">Foto Kandidat</label>
            <div class="col-sm-8">
                <input
                    type="file"
                    id="foto"
                    name="foto"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp,image/*"
                />
                <small style="color: #b0c4de; display: block; margin-top: 5px;">Boleh dikosongkan, otomatis memakai <b>default.png</b>.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="visi" class="col-sm-3 control-label">Visi</label>
            <div class="col-sm-8">
                <textarea id="visi" name="visi" rows="3" class="form-control"><?php echo htmlspecialchars($visi, ENT_QUOTES); ?></textarea>
            </div>
        </div>

        <div class="form-group">
            <label for="misi" class="col-sm-3 control-label">Misi</label>
            <div class="col-sm-8">
                <textarea id="misi" name="misi" rows="3" class="form-control"><?php echo htmlspecialchars($misi, ENT_QUOTES); ?></textarea>
            </div>
        </div>

        <div class="form-group" style="padding-top: 10px; margin-bottom: 0;">
            <div class="col-sm-8 col-sm-offset-3">
                <button type="submit" name="tambah_kandidat" class="btn btn-kandidat-white" style="padding: 10px 22px;"><i class="fa fa-save"></i> TAMBAH KANDIDAT</button>
                <a href="dashboard.php?page=kandidat" class="btn btn-danger" style="font-weight: 700; padding: 10px 22px;"><i class="fa fa-arrow-left"></i> KEMBALI</a>
            </div>
        </div>
    </form>
</div>