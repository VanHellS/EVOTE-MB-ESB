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

$id_user_awal = trim((string) ($_GET['id'] ?? ''));
$periode_url  = trim((string) ($_GET['periode'] ?? ($PERIODE_AKTIF ?? '')));

if ($id_user_awal === '') {
    echo '<script type="text/javascript">alert("Data pemilih tidak ditemukan."); window.location.replace("dashboard.php?page=user");</script>';
    exit;
}

if ($periode_url !== '') {
    $stmt_cek = $con->prepare("SELECT `id_user`, `fullname`, `id_kelas`, `jk`, `periode` FROM `t_user` WHERE `id_user` = ? AND `periode` = ? LIMIT 1") or die($con->error);
    $stmt_cek->bind_param('ss', $id_user_awal, $periode_url);
} else {
    $stmt_cek = $con->prepare("SELECT `id_user`, `fullname`, `id_kelas`, `jk`, `periode` FROM `t_user` WHERE `id_user` = ? LIMIT 1") or die($con->error);
    $stmt_cek->bind_param('s', $id_user_awal);
}
$stmt_cek->execute();
$stmt_cek->bind_result($db_id_user, $db_fullname, $db_id_kelas, $db_jk, $db_periode);
$ada_data = $stmt_cek->fetch();
$stmt_cek->close();

if (!$ada_data) {
    echo '<script type="text/javascript">alert("Data pemilih tidak ditemukan."); window.location.replace("dashboard.php?page=user");</script>';
    exit;
}

$no_token     = (string) $db_id_user;
$nama_pemilih = (string) $db_fullname;
$id_kelas     = (string) $db_id_kelas;
$jk           = (string) $db_jk;
$periode_user = trim((string) $db_periode) !== '' ? (string) $db_periode : $periode_url;
$pesan_error  = '';

$daftar_status = [];
if ($res_st = $con->query("SELECT `id_kelas`, `nama_kelas` FROM `t_kelas` ORDER BY `id_kelas` ASC")) {
    while ($row_st = $res_st->fetch_assoc()) {
        $daftar_status[] = [
            'id_kelas'   => (string) $row_st['id_kelas'],
            'nama_kelas' => (string) $row_st['nama_kelas'],
        ];
    }
    $res_st->free();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $no_token     = trim((string) ($_POST['no_token'] ?? ''));
    $nama_pemilih = trim((string) ($_POST['nama'] ?? ''));
    $jk           = trim((string) ($_POST['jk'] ?? ''));
    $id_kelas     = trim((string) ($_POST['kelas'] ?? ''));

    $kosong = [];
    if ($no_token === '') {
        $kosong[] = 'No. Token';
    }
    if ($nama_pemilih === '') {
        $kosong[] = 'Nama Pemilih';
    }
    if ($jk === '') {
        $kosong[] = 'Jenis Kelamin';
    }
    if ($id_kelas === '' || $id_kelas === '#') {
        $kosong[] = 'Status';
    }

    if (!empty($kosong)) {
        $pesan_error = 'Mohon lengkapi bagian berikut terlebih dahulu: ' . implode(', ', $kosong) . '.';
    } elseif (!preg_match("/^[a-zA-Z \'.]*$/", $nama_pemilih)) {
        $pesan_error = 'Nama hanya boleh mengandung huruf, spasi, titik (.), dan petik tunggal (\').';
    } else {
        $stmt_dup = $con->prepare("SELECT `id_user` FROM `t_user` WHERE `id_user` = ? AND `periode` = ? AND `id_user` != ? LIMIT 1") or die($con->error);
        $stmt_dup->bind_param('sss', $no_token, $periode_user, $db_id_user);
        $stmt_dup->execute();
        $stmt_dup->store_result();
        $sudah_dipakai = $stmt_dup->num_rows > 0;
        $stmt_dup->close();

        if ($sudah_dipakai) {
            $pesan_error = 'No. Token tersebut sudah digunakan oleh pemilih lain pada periode ini. Silakan masukkan No. Token yang berbeda.';
        } else {
            $con->begin_transaction();

            try {
                $stmt_upd = $con->prepare("UPDATE `t_user` SET `id_user` = ?, `fullname` = ?, `id_kelas` = ?, `jk` = ? WHERE `id_user` = ? AND `periode` = ? LIMIT 1");
                if (!$stmt_upd) {
                    throw new Exception('Gagal menyiapkan pembaruan data');
                }
                $stmt_upd->bind_param('ssssss', $no_token, $nama_pemilih, $id_kelas, $jk, $db_id_user, $periode_user);
                $berhasil = $stmt_upd->execute();
                $errno = $stmt_upd->errno;
                $stmt_upd->close();

                if (!$berhasil) {
                    if ((int) $errno === 1062) {
                        throw new Exception('DUPLICATE_TOKEN', 1062);
                    }
                    throw new Exception('Gagal memperbarui data');
                }

                if ($no_token !== $db_id_user) {
                    foreach (['t_suara', 't_golput', 't_pemilih'] as $tbl_ref) {
                        $stmt_ref = $con->prepare("UPDATE `{$tbl_ref}` SET `token` = ? WHERE `token` = ? AND `periode` = ?");
                        if ($stmt_ref) {
                            $stmt_ref->bind_param('sss', $no_token, $db_id_user, $periode_user);
                            $stmt_ref->execute();
                            $stmt_ref->close();
                        }
                    }
                }

                $con->commit();
                echo '<script type="text/javascript">alert("Data pemilih berhasil diperbarui."); window.location.replace("dashboard.php?page=user&periode=' . urlencode($periode_user) . '");</script>';
                exit;
            } catch (Throwable $e) {
                $con->rollback();
                if ((int) $e->getCode() === 1062 || (int) $con->errno === 1062) {
                    $pesan_error = 'No. Token tersebut sudah digunakan oleh pemilih lain pada periode ini. Silakan masukkan No. Token yang berbeda.';
                } else {
                    $pesan_error = 'Data pemilih belum berhasil diperbarui. Silakan coba kembali.';
                }
            }
        }
    }
}
?>

<style>
    .user-edit-panel {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        color: #ffffff;
        margin-top: 20px;
    }
    .user-edit-panel .form-control,
    .user-edit-panel select.form-control {
        background-color: #0d2747 !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 10px;
    }
    .user-edit-panel .form-control:focus,
    .user-edit-panel select.form-control:focus {
        background-color: #113259 !important;
        color: #ffffff !important;
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18) !important;
    }
    .user-edit-panel select.form-control option {
        background-color: #0d2747;
        color: #ffffff;
    }
    .user-edit-panel select.form-control option:hover,
    .user-edit-panel select.form-control option:checked {
        background-color: #1e568c;
        color: #ffffff;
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

<div class="user-edit-panel">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-pencil-square-o" style="color: #ffffff;"></i> Update Data Pemilih</h3>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />

    <?php if ($pesan_error !== ''): ?>
        <div class="alert alert-warning" role="alert" style="border-radius: 10px; color: #5c3c00; background-color: #fff3cd; border-color: #ffeeba;">
            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($pesan_error, ENT_QUOTES); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8 col-sm-12">
            <form action="" method="post" class="form-horizontal" novalidate>
                <div class="form-group">
                    <label for="no_token" class="col-sm-2 control-label">No. Token</label>
                    <div class="col-md-4">
                        <input
                            type="text"
                            id="no_token"
                            name="no_token"
                            class="form-control"
                            placeholder="No. Token"
                            value="<?php echo htmlspecialchars($no_token, ENT_QUOTES); ?>"
                            autocomplete="off"
                        />
                        <small style="color: #b0c4de; display: block; margin-top: 5px;">Bersifat unik pada periode ini dan tidak boleh sama dengan pemilih lain.</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama" class="col-sm-2 control-label">Nama Pemilih</label>
                    <div class="col-md-8">
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control"
                            placeholder="Nama Pemilih"
                            value="<?php echo htmlspecialchars($nama_pemilih, ENT_QUOTES); ?>"
                            autocomplete="off"
                        />
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-2 control-label">Jenis Kelamin</label>
                    <div class="col-md-10" style="padding-top: 7px;">
                        <label class="radio-inline" style="color: #fff; margin-right: 20px;">
                            <input type="radio" name="jk" value="L" id="L" <?php echo strtoupper($jk) === 'L' ? 'checked' : ''; ?> /> Laki - laki
                        </label>
                        <label class="radio-inline" style="color: #fff;">
                            <input type="radio" name="jk" value="P" id="P" <?php echo strtoupper($jk) === 'P' ? 'checked' : ''; ?> /> Perempuan
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kelas" class="col-sm-2 control-label">Status</label>
                    <div class="col-md-6">
                        <select id="kelas" name="kelas" class="form-control">
                            <option value="#">-- Pilih Status --</option>
                            <?php foreach ($daftar_status as $st): ?>
                                <option value="<?php echo htmlspecialchars($st['id_kelas'], ENT_QUOTES); ?>" <?php echo $st['id_kelas'] === $id_kelas ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($st['nama_kelas'], ENT_QUOTES); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="padding-top: 10px;">
                    <div class="col-md-8 col-md-offset-2">
                        <button type="submit" name="update_user" class="btn btn-user-white">Update Pemilih</button>
                        <a href="dashboard.php?page=user<?php echo $periode_user !== '' ? '&periode=' . urlencode($periode_user) : ''; ?>" class="btn btn-danger" style="font-weight: 700;">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>