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

if (!function_exists('kandidat_resolve_foto')) {
    function kandidat_resolve_foto(string $foto_db, string $periode, string $base_dir, string $base_url): string
    {
        $foto_clean = ltrim(str_replace('\\', '/', trim($foto_db)), '/');
        $folder_p   = kandidat_slug_periode($periode);
        $kandidat   = [];

        if ($foto_clean !== '') {
            if (strpos($foto_clean, '/') !== false) {
                $kandidat[] = $foto_clean;
            } else {
                $kandidat[] = $folder_p . '/' . basename($foto_clean);
                $kandidat[] = basename($foto_clean);
            }
        }

        foreach ($kandidat as $rel) {
            $full = rtrim($base_dir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($full)) {
                $parts = array_map('rawurlencode', explode('/', $rel));
                return rtrim($base_url, '/') . '/' . implode('/', $parts);
            }
        }

        return rtrim($base_url, '/') . '/default.png';
    }
}

$id_kandidat = (int) ($_GET['id'] ?? 0);
if ($id_kandidat <= 0) {
    echo '<script type="text/javascript">alert("Data kandidat tidak ditemukan."); window.location.replace("dashboard.php?page=kandidat");</script>';
    exit;
}

$stmt_cek = $con->prepare("SELECT `id_kandidat`, `no_urut`, `nama_calon`, `foto`, `visi`, `misi`, `periode` FROM `t_kandidat` WHERE `id_kandidat` = ? LIMIT 1") or die($con->error);
$stmt_cek->bind_param('i', $id_kandidat);
$stmt_cek->execute();
$stmt_cek->bind_result($db_id, $db_no_urut, $db_nama, $db_foto, $db_visi, $db_misi, $db_periode);
$ada_data = $stmt_cek->fetch();
$stmt_cek->close();

if (!$ada_data) {
    echo '<script type="text/javascript">alert("Data kandidat tidak ditemukan."); window.location.replace("dashboard.php?page=kandidat");</script>';
    exit;
}

$no_urut     = (int) $db_no_urut;
$nama_calon  = (string) $db_nama;
$foto_lama   = (string) $db_foto;
$visi        = (string) $db_visi;
$misi        = (string) $db_misi;
$periode_knd = (string) $db_periode;
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_kandidat'])) {
    $no_urut_raw = trim((string) ($_POST['no_urut'] ?? ''));
    $nama_calon  = trim((string) ($_POST['nama_calon'] ?? ''));
    $visi        = trim((string) ($_POST['visi'] ?? ''));
    $misi        = trim((string) ($_POST['misi'] ?? ''));

    $kosong = [];
    if ($no_urut_raw === '') {
        $kosong[] = 'No. Urut';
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
        if (is_numeric($no_urut_raw)) {
            $no_urut = (int) $no_urut_raw;
        }
        $pesan_error = 'No. Urut hanya diperbolehkan 1 sampai 3.';
    } else {
        $no_urut = (int) $no_urut_raw;

        $stmt_dup = $con->prepare("SELECT `id_kandidat` FROM `t_kandidat` WHERE `periode` = ? AND `no_urut` = ? AND `id_kandidat` != ? LIMIT 1") or die($con->error);
        $stmt_dup->bind_param('sii', $periode_knd, $no_urut, $id_kandidat);
        $stmt_dup->execute();
        $stmt_dup->store_result();
        $sudah_dipakai = $stmt_dup->num_rows > 0;
        $stmt_dup->close();

        if ($sudah_dipakai) {
            $pesan_error = 'No. Urut tersebut sudah digunakan oleh kandidat lain pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
        } else {
            $foto_simpan = $foto_lama;
            $base_dir = __DIR__ . '/../../assets/img/kandidat';
            $folder_periode = kandidat_slug_periode($periode_knd);
            $dir_upload = $base_dir . DIRECTORY_SEPARATOR . $folder_periode . DIRECTORY_SEPARATOR;

            if (isset($_FILES['foto']) && isset($_FILES['foto']['error']) && (int) $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ((int) $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo((string) $_FILES['foto']['name'], PATHINFO_EXTENSION));
                    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
                    if (!in_array($ext, $allowed_ext, true)) {
                        $pesan_error = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
                    } else {
                        if (!is_dir($dir_upload)) {
                            mkdir($dir_upload, 0777, true);
                        }
                        $nama_file_baru = $no_urut . '-' . kandidat_slug_nama($nama_calon) . '.' . $ext;
                        if (move_uploaded_file($_FILES['foto']['tmp_name'], $dir_upload . $nama_file_baru)) {
                            $foto_simpan = $folder_periode . '/' . $nama_file_baru;
                            $lama_rel = ltrim(str_replace('\\', '/', trim($foto_lama)), '/');
                            if ($lama_rel !== '' && strtolower(basename($lama_rel)) !== 'default.png' && $lama_rel !== $foto_simpan) {
                                foreach ([$base_dir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $lama_rel), $base_dir . DIRECTORY_SEPARATOR . basename($lama_rel)] as $lama_full) {
                                    if (is_file($lama_full)) {
                                        @unlink($lama_full);
                                        break;
                                    }
                                }
                            }
                        } else {
                            $pesan_error = 'Foto kandidat belum berhasil diunggah. Silakan coba kembali.';
                        }
                    }
                } else {
                    $pesan_error = 'Terjadi kendala saat mengunggah foto kandidat.';
                }
            } else {
                $lama_rel = ltrim(str_replace('\\', '/', trim($foto_lama)), '/');
                if ($lama_rel !== '' && strtolower(basename($lama_rel)) !== 'default.png') {
                    $ext_lama = strtolower(pathinfo(basename($lama_rel), PATHINFO_EXTENSION));
                    if ($ext_lama !== '') {
                        if (!is_dir($dir_upload)) {
                            mkdir($dir_upload, 0777, true);
                        }
                        $nama_file_baru = $no_urut . '-' . kandidat_slug_nama($nama_calon) . '.' . $ext_lama;
                        $target_baru = $dir_upload . $nama_file_baru;
                        $sumber_lama = is_file($base_dir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $lama_rel))
                            ? $base_dir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $lama_rel)
                            : $base_dir . DIRECTORY_SEPARATOR . basename($lama_rel);

                        if (is_file($sumber_lama)) {
                            if ($sumber_lama !== $target_baru && @rename($sumber_lama, $target_baru)) {
                                $foto_simpan = $folder_periode . '/' . $nama_file_baru;
                            } elseif ($sumber_lama === $target_baru) {
                                $foto_simpan = $folder_periode . '/' . $nama_file_baru;
                            }
                        }
                    }
                }
            }

            if ($pesan_error === '') {
                try {
                    $stmt_upd = $con->prepare("UPDATE `t_kandidat` SET `no_urut` = ?, `nama_calon` = ?, `foto` = ?, `visi` = ?, `misi` = ? WHERE `id_kandidat` = ? LIMIT 1");
                    if (!$stmt_upd) {
                        throw new Exception('Gagal menyiapkan pembaruan data');
                    }
                    $stmt_upd->bind_param('issssi', $no_urut, $nama_calon, $foto_simpan, $visi, $misi, $id_kandidat);
                    $berhasil = $stmt_upd->execute();
                    $errno = $stmt_upd->errno;
                    $stmt_upd->close();

                    if ($berhasil) {
                        echo '<script type="text/javascript">alert("Data kandidat berhasil diperbarui."); window.location.replace("dashboard.php?page=kandidat&periode=' . urlencode($periode_knd) . '");</script>';
                        exit;
                    }

                    if ((int) $errno === 1062) {
                        $pesan_error = 'No. Urut tersebut sudah digunakan oleh kandidat lain pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
                    } else {
                        $pesan_error = 'Data kandidat belum berhasil diperbarui. Silakan coba kembali.';
                    }
                } catch (Throwable $e) {
                    if ((int) $e->getCode() === 1062 || (int) $con->errno === 1062) {
                        $pesan_error = 'No. Urut tersebut sudah digunakan oleh kandidat lain pada periode ini. Silakan pilih No. Urut yang lain (1 sampai 3).';
                    } else {
                        $pesan_error = 'Data kandidat belum berhasil diperbarui. Silakan coba kembali.';
                    }
                }
            }
        }
    }
}

$url_foto_tampil = kandidat_resolve_foto($foto_lama, $periode_knd, __DIR__ . '/../../assets/img/kandidat', '../assets/img/kandidat');
?>

<style>
    .kandidat-edit-panel {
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
    .kandidat-edit-panel .form-control {
        background-color: #091e3a !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px !important;
        padding: 9px 14px !important;
        height: auto !important;
    }
    .kandidat-edit-panel .form-control:focus {
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .preview-kandidat-box {
        width: 190px;
        height: 230px;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.06);
    }
    .preview-kandidat-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

<div class="kandidat-edit-panel">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-pencil-square-o" style="color: #ffffff;"></i> Edit Data Kandidat</h3>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <?php if ($pesan_error !== ''): ?>
        <div class="alert alert-warning" role="alert" style="border-radius: 10px; color: #5c3c00; background-color: #fff3cd; border-color: #ffeeba;">
            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($pesan_error, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-3" style="margin-bottom: 20px;">
            <div class="preview-kandidat-box">
                <img src="<?php echo htmlspecialchars($url_foto_tampil, ENT_QUOTES); ?>" alt="Foto Kandidat" />
            </div>
        </div>

        <div class="col-md-9">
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
                            value="<?php echo htmlspecialchars((string) $no_urut, ENT_QUOTES); ?>"
                        />
                        <small style="color: #b0c4de; display: block; margin-top: 5px;">Hanya angka 1 sampai 3.</small>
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
                        <button type="submit" name="update_kandidat" class="btn btn-kandidat-white" style="padding: 10px 22px;"><i class="fa fa-save"></i> UPDATE KANDIDAT</button>
                        <a href="dashboard.php?page=kandidat" class="btn btn-danger" style="font-weight: 700; padding: 10px 22px;"><i class="fa fa-arrow-left"></i> KEMBALI</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>