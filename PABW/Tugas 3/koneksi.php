<?php
$server = "localhost";
$user = "root";
$password = ""; // Sesuaikan jika server lokal Anda menggunakan kata sandi
$nama_database = "pendaftaran_siswa";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}
?>
