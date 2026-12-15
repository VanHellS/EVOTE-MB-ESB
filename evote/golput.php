<?php
session_start();
if (!isset($_SESSION['siswa']) || trim((string) $_SESSION['siswa']) === '') {
   header('location:./');
   exit;
}

define('BASEPATH', dirname(__FILE__));

require('./include/connection.php');

$token   = trim((string) ($_SESSION['token_pemilih'] ?? $_SESSION['siswa']));
$periode = trim((string) ($_SESSION['periode_voting'] ?? ($PERIODE_AKTIF ?? '')));

if ($token !== '' && $periode !== '') {
   $cek_gp = $con->prepare("SELECT id FROM t_golput WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
   $cek_gp->bind_param('ss', $token, $periode);
   $cek_gp->execute();
   $cek_gp->store_result();
   $sudah_gp = $cek_gp->num_rows > 0;
   $cek_gp->close();

   if (!$sudah_gp) {
      $save = $con->prepare("INSERT INTO t_golput(token, periode) VALUES(?, ?)") or die($con->error);
      $save->bind_param('ss', $token, $periode);
      $save->execute();
      $save->close();
   }
}

unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);

header('location:./index.php?page=sorry');
exit;
?>