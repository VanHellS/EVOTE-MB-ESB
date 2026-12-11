<?php
session_start();
define('BASEPATH', dirname(__FILE__));

include('../../include/connection.php');

if (!isset($_SESSION['id_admin']) || !isset($_POST['add_kandidat'])) {
   header('location:../');
   exit;
}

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

function kandidat_slug_nama(string $nama): string
{
    $slug = strtolower(trim($nama));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim((string) $slug, '-');
    return $slug !== '' ? $slug : 'kandidat';
}

$no_urut  = (int) ($_POST['no_urut'] ?? 1);
if ($no_urut < 1) {
   $no_urut = 1;
}
$nama     = trim($_POST['nama'] ?? '');
$visi     = trim($_POST['visi'] ?? '');
$misi     = trim($_POST['misi'] ?? '');
$foto     = $_FILES['foto'];
$periode  = trim($_POST['periode'] ?? '');
if ($periode === '') {
   $periode = $PERIODE_AKTIF;
}

if ($nama == '' || $visi == '' || $misi == '') {
   echo '<script type="text/javascript">alert("Semua form harus terisi");window.history.go(-1);</script>';
   exit;
}

$cek_urut = $con->prepare("SELECT id_kandidat FROM t_kandidat WHERE periode = ? AND no_urut = ? LIMIT 1");
$cek_urut->bind_param('si', $periode, $no_urut);
$cek_urut->execute();
$cek_urut->store_result();
if ($cek_urut->num_rows > 0) {
   $cek_urut->close();
   echo '<script type="text/javascript">alert("No. Urut ' . (int) $no_urut . ' sudah digunakan pada periode ' . htmlspecialchars($periode, ENT_QUOTES) . '!");window.history.go(-1);</script>';
   exit;
}
$cek_urut->close();

$ext  = array('image/jpg','image/jpeg','image/pjpeg','image/png','image/x-png','image/webp');
$tipe = $_FILES['foto']['type'];
$size = $_FILES['foto']['size'];

if (is_uploaded_file($foto['tmp_name'])) {
   if (!in_array(($tipe), $ext)) {
      echo '<script type="text/javascript">alert("Format gambar tidak diperbolehkan!");window.history.go(-1)</script>';
   } else if ($size > 2097152) {
      echo '<script type="text/javascript">alert("Ukuran gambar terlalu besar!");window.history.go(-1);</script>';
   } else {
      $extractFile    = pathinfo($foto['name']);
      $folder_periode = kandidat_slug_periode($periode);
      $dir            = "../../assets/img/kandidat/" . $folder_periode . "/";
      if (!is_dir($dir)) {
         mkdir($dir, 0777, true);
      }
      $newName        = $no_urut . '-' . kandidat_slug_nama($nama) . '.' . strtolower($extractFile['extension']);
      $foto_db        = $folder_periode . '/' . $newName;

      if (move_uploaded_file($foto['tmp_name'], $dir . $newName)) {
         $sql = $con->prepare("INSERT INTO t_kandidat(no_urut, nama_calon, foto, visi, misi, periode) VALUES(?, ?, ?, ?, ?, ?)") or die($con->error);
         $sql->bind_param('isssss', $no_urut, $nama, $foto_db, $visi, $misi, $periode);
         $sql->execute();

         header('location:../dashboard.php?page=kandidat&periode=' . urlencode($periode));
         exit;
      } else {
         echo '<script type="text/javascript">alert("Foto gagal diupload");window.history.go(-1);</script>';
      }
   }
} else {
   echo '<script type="text/javascript">alert("Tidak ada foto yang dipilih");window.history.go(-1);</script>';
}
?>