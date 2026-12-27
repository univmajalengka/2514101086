<?php
require_once __DIR__ . "/config/database.php";

// Mengambil ID pesanan dari URL
$id = $_GET['id'] ?? 0;

// Memastikan ID berupa angka yang valid
if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id < 1) {
    die("ID pesanan tidak valid.");
}

$id = (int)$id;

// Menghapus pesanan berdasarkan ID
$query = "DELETE FROM pesanan WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan query.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Kembali ke halaman daftar pesanan
header("Location: orders.php");
exit;
?>