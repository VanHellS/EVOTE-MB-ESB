<?php
session_start();
if (!isset($_SESSION['siswa']) || !isset($_GET['id'])) {
   header('location:./');
   exit;
}

define('BASEPATH', dirname(__FILE__));

require('./include/connection.php');

$token       = trim((string) ($_SESSION['token_pemilih'] ?? $_SESSION['siswa']));
$periode     = trim((string) ($_SESSION['periode_voting'] ?? ($PERIODE_AKTIF ?? '')));
$id_kandidat = (int) $_GET['id'];

if ($token === '' || $periode === '' || $id_kandidat <= 0) {
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./');
   exit;
}

// Ambil data kelas pemilih sesuai token dan periode aktif
$kel = $con->prepare("SELECT id_user, fullname, id_kelas, jk, pemilih FROM t_user WHERE id_user = ? AND periode = ? AND pemilih = 'Y' LIMIT 1") or die($con->error);
$kel->bind_param('ss', $token, $periode);
$kel->execute();
$kel->store_result();

if ($kel->num_rows === 0) {
   $kel->close();
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./');
   exit;
}

$kel->bind_result($db_token, $user, $kelas, $jk, $pemilih);
$kel->fetch();
$kel->close();

// Cek apakah sudah memilih atau golput pada periode aktif
$cek_p = $con->prepare("SELECT id FROM t_pemilih WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
$cek_p->bind_param('ss', $token, $periode);
$cek_p->execute();
$cek_p->store_result();
$sudah_p = $cek_p->num_rows > 0;
$cek_p->close();

$cek_s = $con->prepare("SELECT id_suara FROM t_suara WHERE token = ? AND periode = ? LIMIT 1") or die($con->error);
$cek_s->bind_param('ss', $token, $periode);
$cek_s->execute();
$cek_s->store_result();
$sudah_s = $cek_s->num_rows > 0;
$cek_s->close();

if ($sudah_p || $sudah_s) {
   unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);
   header('location:./index.php');
   exit;
}

$con->begin_transaction();
try {
   // Simpan suara per periode
   $suara = $con->prepare("INSERT INTO t_suara(token, id_kandidat, id_kelas, periode) VALUES(?, ?, ?, ?)") or die($con->error);
   $suara->bind_param('siss', $token, $id_kandidat, $kelas, $periode);
   $suara->execute();
   $suara->close();

   // Catat token sudah memilih pada periode aktif
   $save = $con->prepare("INSERT INTO t_pemilih(token, periode) VALUES(?, ?)") or die($con->error);
   $save->bind_param('ss', $token, $periode);
   $save->execute();
   $save->close();

   $con->commit();
} catch (Throwable $e) {
   $con->rollback();
   die($con->error);
}

unset($_SESSION['siswa'], $_SESSION['token_pemilih'], $_SESSION['periode_voting']);

header('location:./index.php?page=thanks');
exit;
?>