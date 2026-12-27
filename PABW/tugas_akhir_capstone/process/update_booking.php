<?php
// Menghubungkan file dengan database
require_once __DIR__ . "/../config/database.php";

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../orders.php");
    exit;
}

// Mengambil data dari formulir
$id = $_POST["id"] ?? "";
$nama = trim($_POST["nama_pemesan"] ?? "");
$whatsapp = trim($_POST["no_whatsapp"] ?? "");
$tanggal = $_POST["tanggal_kunjungan"] ?? "";
$paket = $_POST["paket_wisata"] ?? "";
$jumlah = $_POST["jumlah_tiket"] ?? "";

// Memeriksa kelengkapan data
if (
    !filter_var($id, FILTER_VALIDATE_INT) ||
    (int)$id < 1 ||
    $nama === "" ||
    $whatsapp === "" ||
    $tanggal === "" ||
    $paket === "" ||
    !filter_var($jumlah, FILTER_VALIDATE_INT) ||
    (int)$jumlah < 1
) {
    die("Data pesanan tidak valid.");
}

// Menentukan harga berdasarkan paket
if ($paket === "Paket 3 Pantai") {
    $harga = 25000;
} elseif ($paket === "Banana Boat") {
    $harga = 150000;
} else {
    die("Paket wisata tidak valid.");
}

// Memastikan tanggal benar dan tidak lewat
$date = DateTime::createFromFormat("Y-m-d", $tanggal);

if (
    !$date ||
    $date->format("Y-m-d") !== $tanggal ||
    $tanggal < date("Y-m-d")
) {
    die("Tanggal kunjungan tidak valid.");
}

// Menghitung total pembayaran
$jumlah = (int)$jumlah;
$id = (int)$id;
$total = $harga * $jumlah;

// Memperbarui data pesanan
$query = "UPDATE pesanan SET
          nama_pemesan = ?,
          no_whatsapp = ?,
          tanggal_kunjungan = ?,
          paket_wisata = ?,
          jumlah_tiket = ?,
          harga_per_tiket = ?,
          total_harga = ?
          WHERE id = ?";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssiiii",
    $nama,
    $whatsapp,
    $tanggal,
    $paket,
    $jumlah,
    $harga,
    $total,
    $id
);

// Menyimpan perubahan
if (mysqli_stmt_execute($stmt)) {
    header("Location: ../orders.php");
    exit;
} else {
    die("Gagal memperbarui pesanan.");
}
?>