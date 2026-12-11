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

$id = (int) ($_GET['id'] ?? 0);
$sql = $con->prepare("SELECT id_kandidat, no_urut, nama_calon, foto, visi, misi, periode FROM t_kandidat WHERE id_kandidat = ?") or die($con->error);
$sql->bind_param('i', $id);
$sql->execute();
$sql->store_result();
$sql->bind_result($id, $no_urut, $nama, $foto, $visi, $misi, $periode);
$sql->fetch();
$sql->close();

$url_foto = kandidat_resolve_foto((string) $foto, (string) $periode, __DIR__ . '/../../assets/img/kandidat', '../assets/img/kandidat');
?>

<style>
    .kandidat-detail-panel {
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
    .kandidat-detail-photo {
        background: rgba(9, 30, 58, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 16px;
        padding: 14px;
    }
    .kandidat-detail-photo img {
        border-radius: 10px;
        width: 100%;
    }
</style>

<div class="kandidat-detail-panel">
    <h3 style="margin-top: 0; font-weight: 700;"><i class="fa fa-id-card-o" style="color: #ffffff;"></i> Detail Kandidat</h3>
    <hr style="border-color: rgba(255, 255, 255, 0.14);" />
    <div class="row">
        <div class="col-md-3">
            <div class="kandidat-detail-photo text-center">
                <img src="<?php echo htmlspecialchars($url_foto, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?>" class="img-responsive">
            </div>
        </div>
        <div class="col-md-9" style="padding-top: 10px;">
            <table class="table table-striped" style="color: #ffffff;">
                <tbody>
                    <tr>
                        <td width="150">No. Urut</td>
                        <td>: <?php echo (int) $no_urut; ?></td>
                    </tr>
                    <tr>
                        <td>Nama Kandidat</td>
                        <td>: <?php echo htmlspecialchars((string) $nama, ENT_QUOTES); ?></td>
                    </tr>
                    <tr>
                        <td>Visi</td>
                        <td>: <?php echo nl2br(htmlspecialchars((string) $visi, ENT_QUOTES)); ?></td>
                    </tr>
                    <tr>
                        <td>Misi</td>
                        <td>: <?php echo nl2br(htmlspecialchars((string) $misi, ENT_QUOTES)); ?></td>
                    </tr>
                    <tr>
                        <td>Periode</td>
                        <td>: <?php echo htmlspecialchars((string) $periode, ENT_QUOTES); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-9 col-md-offset-3" style="margin-top: 10px;">
            <a href="?page=kandidat&action=edit&id=<?php echo (int) $id; ?>" class="btn btn-warning" style="font-weight: 700; border-radius: 10px;"><i class="fa fa-pencil"></i> Edit</a>
            <a href="?page=kandidat&periode=<?php echo urlencode((string) $periode); ?>" class="btn btn-danger" style="font-weight: 700; border-radius: 10px;"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>