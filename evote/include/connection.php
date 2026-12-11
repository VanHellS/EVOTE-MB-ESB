<?php
defined('BASEPATH') or die("No access direct allowed");

// Settingan Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'evote'; // Pastikan nama database ini sesuai

// Membuat koneksi (Object Oriented Style agar cocok dengan file lain)
$con  = new mysqli($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if ($con->connect_errno) {
    die("Koneksi database gagal: " . $con->connect_error);
}

// ==========================================================
// KONFIGURASI DINAMIS (Agar tidak perlu ganti kodingan tiap tahun)
// ==========================================================

// 1. Ambil PERIODE AKTIF dari database
// Kita gunakan query biasa karena tidak ada input user di sini (aman)
$q_periode = $con->query("SELECT nilai_konfig FROM t_konfigurasi WHERE nama_konfig='periode_aktif'");

if ($q_periode && $q_periode->num_rows > 0) {
    // Jika ada di database, pakai nilai dari database
    $d_periode = $q_periode->fetch_assoc();
    $PERIODE_AKTIF = $d_periode['nilai_konfig'];
} else {
    // FALLBACK: Jika tabel belum dibuat atau kosong, pakai hitungan manual (Tahun Depan)
    // Ini menjaga agar aplikasi tidak error jika database belum disetting
    $PERIODE_AKTIF = (date('Y') + 1) . '/' . (date('Y') + 2);
}

// 2. Ambil DURASI WAKTU VOTE dari database
$q_waktu = $con->query("SELECT nilai_konfig FROM t_konfigurasi WHERE nama_konfig='waktu_vote'");

if ($q_waktu && $q_waktu->num_rows > 0) {
    $d_waktu = $q_waktu->fetch_assoc();
    $DURASI_VOTE = $d_waktu['nilai_konfig'];
} else {
    // Default jika belum disetting: 45 detik
    $DURASI_VOTE = 45;
}
?>