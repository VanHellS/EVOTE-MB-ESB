<?php
session_start();
if(!isset($_SESSION['siswa']) || !isset($_GET['id'])) {
   header('location:./');
}

define('BASEPATH', dirname(__FILE__));

require('./include/connection.php');

$thn     = date('Y');
$dpn     = date('Y') + 1;
$periode = $thn.'/'.$dpn;
//$suara   = $_GET['s'] + 1;

//lihat kelas
$kel = $con->prepare("SELECT * FROM t_user WHERE id_user = ?") or die($con->error);
$kel->bind_param('s', $_SESSION['siswa']);
$kel->execute();
$kel->store_result();
$kel->bind_result($nis, $user, $kelas, $jk, $pemilih);
$kel->fetch();

//update suara
$suara = $con->prepare("INSERT INTO t_suara(nis, id_kandidat, id_kelas, periode) VALUES(?,?,?,?)") or die($con->error);
$suara->bind_param('ssss', $nis, $_GET['id'], $kelas, $periode);
$suara->execute();

//$update  = $con->prepare("UPDATE t_kandidat SET suara = ? WHERE id_kandidat = ?") or die($con->error);
//$update->bind_param('is', $suara, $_GET['id']);
//$update->execute();


//simpan data pemilih
$save = $con->prepare("INSERT INTO t_pemilih(nis, periode) VALUES(?,?)") or die($con->error);
$save->bind_param('ss', $_SESSION['siswa'], $periode);
$save->execute();

unset($_SESSION['siswa']);

header('location:./index.php?page=thanks');
?>
