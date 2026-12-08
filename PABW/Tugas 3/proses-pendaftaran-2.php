<?php
include("koneksi.php");

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = $_POST['sekolah_asal'] ?? '';

    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
        $berhasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($berhasil) {
            echo "Pendaftaran siswa baru berhasil disimpan. <a href='form-daftar.php'>Kembali ke form</a>";
        } else {
            echo "Pendaftaran gagal disimpan. <a href='form-daftar.php'>Coba lagi</a>";
        }
    } else {
        echo "Terjadi kesalahan pada query database. <a href='form-daftar.php'>Coba lagi</a>";
    }
} else {
    die("Akses dilarang...");
}
?>