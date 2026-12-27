
<?php
require_once __DIR__ . "/../config/database.php";

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../booking.php");
    exit;
}

// Mengambil data dari formulir
$nama = trim($_POST["nama_pemesan"] ?? "");
$whatsapp = trim($_POST["no_whatsapp"] ?? "");
$tanggal = $_POST["tanggal_kunjungan"] ?? "";
$paket = $_POST["paket_wisata"] ?? "";
$jumlah = $_POST["jumlah_tiket"] ?? "";

// Memeriksa kelengkapan data
if (
    $nama === "" ||
    $whatsapp === "" ||
    $tanggal === "" ||
    $paket === "" ||
    $jumlah === ""
) {
    header("Location: ../booking.php?status=error");
    exit;
}

// Menentukan harga berdasarkan paket
if ($paket === "Paket 3 Pantai") {
    $harga = 25000;
} elseif ($paket === "Banana Boat") {
    $harga = 150000;
} else {
    header("Location: ../booking.php?status=error");
    exit;
}

// Memeriksa jumlah tiket
if (!filter_var($jumlah, FILTER_VALIDATE_INT) || (int)$jumlah < 1) {
    header("Location: ../booking.php?status=error");
    exit;
}

$jumlah = (int)$jumlah;

// Memeriksa tanggal kunjungan
$date = DateTime::createFromFormat("Y-m-d", $tanggal);

if (
    !$date ||
    $date->format("Y-m-d") !== $tanggal ||
    $tanggal < date("Y-m-d")
) {
    header("Location: ../booking.php?status=error");
    exit;
}

// Menghitung total pembayaran
$total = $harga * $jumlah;

// Menyiapkan perintah penyimpanan
$query = "INSERT INTO pesanan
          (nama_pemesan, no_whatsapp, tanggal_kunjungan,
           paket_wisata, jumlah_tiket, harga_per_tiket, total_harga)
          VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

// Memasukkan nilai ke perintah SQL
mysqli_stmt_bind_param(
    $stmt,
    "ssssiii",
    $nama,
    $whatsapp,
    $tanggal,
    $paket,
    $jumlah,
    $harga,
    $total
);

// Menjalankan penyimpanan
if (mysqli_stmt_execute($stmt)) {
    header("Location: ../booking.php?status=success");
    exit;
} else {
    header("Location: ../booking.php?status=error");
    exit;
}
?>
