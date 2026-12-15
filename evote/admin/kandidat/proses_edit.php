<?php
session_start();
define('BASEPATH', dirname(__FILE__));

if (!isset($_SESSION['id_admin']) || !isset($_POST['update'])) {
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

$id      = (int) $_POST['id'];
$no_urut = (int) ($_POST['no_urut'] ?? 1);
if ($no_urut < 1) {
   $no_urut = 1;
}
$nama    = trim($_POST['nama'] ?? '');
$foto    = $_FILES['foto'];
$visi    = trim($_POST['visi'] ?? '');
$misi    = trim($_POST['misi'] ?? '');
$f       = ltrim(str_replace('\\', '/', trim((string) ($_POST['f'] ?? 'default.png'))), '/');
$periode = trim($_POST['periode'] ?? '');

if ($nama == '' || $visi == '' || $misi == '') {
   echo '<script type="text/javascript">alert("Semua form harus terisi");window.history.go(-1);</script>';
   exit;
}

include('../../include/connection.php');

$foto_db_lama = $f;
$q_per = $con->prepare("SELECT periode, foto FROM t_kandidat WHERE id_kandidat = ? LIMIT 1");
$q_per->bind_param('i', $id);
$q_per->execute();
$q_per->bind_result($per_db, $foto_db);
if ($q_per->fetch()) {
   if ($periode === '') {
      $periode = (string) $per_db;
   }
   if ($foto_db !== '') {
      $foto_db_lama = ltrim(str_replace('\\', '/', (string) $foto_db), '/');
   }
}
$q_per->close();

$cek_urut = $con->prepare("SELECT id_kandidat FROM t_kandidat WHERE periode = ? AND no_urut = ? AND id_kandidat <> ? LIMIT 1");
$cek_urut->bind_param('sii', $periode, $no_urut, $id);
$cek_urut->execute();
$cek_urut->store_result();
if ($cek_urut->num_rows > 0) {
   $cek_urut->close();
   echo '<script type="text/javascript">alert("No. Urut ' . (int) $no_urut . ' sudah digunakan kandidat lain pada periode ' . htmlspecialchars($periode, ENT_QUOTES) . '!");window.history.go(-1);</script>';
   exit;
}
$cek_urut->close();

$redirect_p     = $periode !== '' ? '&periode=' . urlencode($periode) : '';
$base_dir       = "../../assets/img/kandidat/";
$folder_periode = kandidat_slug_periode($periode);
$dir_periode    = $base_dir . $folder_periode . "/";

if (is_uploaded_file($foto['tmp_name'])) {
   $ext  = array('image/jpg','image/jpeg','image/pjpeg','image/png','image/x-png','image/webp');
   $tipe = $_FILES['foto']['type'];
   $size = $_FILES['foto']['size'];

   if (!in_array(($tipe), $ext)) {
      echo '<script type="text/javascript">alert("Format gambar tidak diperbolehkan!");window.history.go(-1)</script>';
   } else if ($size > 2097152) {
      echo '<script type="text/javascript">alert("Ukuran gambar terlalu besar!");window.history.go(-1);</script>';
   } else {
      $extractFile = pathinfo($foto['name']);
      if (!is_dir($dir_periode)) {
         mkdir($dir_periode, 0777, true);
      }
      $newName = $no_urut . '-' . kandidat_slug_nama($nama) . '.' . strtolower($extractFile['extension']);
      $foto_db_baru = $folder_periode . '/' . $newName;

      if (move_uploaded_file($foto['tmp_name'], $dir_periode . $newName)) {
         if ($foto_db_lama !== '' && strtolower(basename($foto_db_lama)) !== 'default.png' && $foto_db_lama !== $foto_db_baru) {
            foreach ([$base_dir . $foto_db_lama, $base_dir . basename($foto_db_lama)] as $path_lama) {
               if (is_file($path_lama)) {
                  @unlink($path_lama);
                  break;
               }
            }
         }

         $sql = $con->prepare("UPDATE t_kandidat SET no_urut = ?, nama_calon = ?, foto = ?, visi = ?, misi = ? WHERE id_kandidat = ?") or die($con->error);
         $sql->bind_param('issssi', $no_urut, $nama, $foto_db_baru, $visi, $misi, $id);
         $sql->execute();

         header('location:../dashboard.php?page=kandidat' . $redirect_p);
         exit;
      } else {
         echo '<script type="text/javascript">alert("Foto gagal diupload");window.history.go(-1);</script>';
      }
   }
} else {
   $foto_db_final = $foto_db_lama;
   if ($foto_db_lama !== '' && strtolower(basename($foto_db_lama)) !== 'default.png') {
      $ext_lama = strtolower(pathinfo(basename($foto_db_lama), PATHINFO_EXTENSION));
      if ($ext_lama !== '') {
         if (!is_dir($dir_periode)) {
            mkdir($dir_periode, 0777, true);
         }
         $newName = $no_urut . '-' . kandidat_slug_nama($nama) . '.' . $ext_lama;
         $target_baru = $dir_periode . $newName;
         $sumber_lama = is_file($base_dir . $foto_db_lama) ? ($base_dir . $foto_db_lama) : ($base_dir . basename($foto_db_lama));

         if (is_file($sumber_lama)) {
            if ($sumber_lama !== $target_baru && @rename($sumber_lama, $target_baru)) {
               $foto_db_final = $folder_periode . '/' . $newName;
            } elseif ($sumber_lama === $target_baru) {
               $foto_db_final = $folder_periode . '/' . $newName;
            }
         }
      }
   }

   $sql = $con->prepare("UPDATE t_kandidat SET no_urut = ?, nama_calon = ?, foto = ?, visi = ?, misi = ? WHERE id_kandidat = ?") or die($con->error);
   $sql->bind_param('issssi', $no_urut, $nama, $foto_db_final, $visi, $misi, $id);
   $sql->execute();

   header('location:../dashboard.php?page=kandidat' . $redirect_p);
   exit;
}
?>