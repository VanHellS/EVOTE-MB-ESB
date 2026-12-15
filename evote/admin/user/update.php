<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('location: ../');
    exit;
}

if (!isset($_POST['update'])) {
    header('location: ../');
    exit;
}

define('BASEPATH', dirname(__FILE__));
include('../../include/connection.php');

$nis  = trim((string) ($_POST['nis'] ?? ''));
$nama = trim((string) ($_POST['nama'] ?? ''));
$jk   = trim((string) ($_POST['jk'] ?? ''));
$kls  = trim((string) ($_POST['kelas'] ?? ''));
$pil  = trim((string) ($_POST['pemilih'] ?? 'Y'));

if ($nis === '' || $nama === '' || $jk === '' || $kls === '') {
    echo '<script type="text/javascript">alert("Semua form harus terisi");window.history.go(-1);</script>';
    exit;
}

if (!preg_match("/^[a-zA-Z \'.]*$/", $nama)) {
    echo '<script type="text/javascript">alert("Nama hanya boleh mengandung huruf, titik(.), petik tunggal");window.history.go(-1);</script>';
    exit;
}

$sql = $con->prepare("UPDATE t_user SET fullname = ?, id_kelas = ?, jk = ?, pemilih = ? WHERE id_user = ?");
$sql->bind_param('sssss', $nama, $kls, $jk, $pil, $nis);
$sql->execute();
$sql->close();

header('location:../dashboard.php?page=user');
exit;