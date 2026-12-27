<?php
require_once __DIR__ . "/config/database.php";

// Mengambil ID pesanan dari URL
$id = $_GET['id'] ?? 0;

// Mengambil data pesanan berdasarkan ID
$query = "SELECT * FROM pesanan WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Explore Pangandaran</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="booking-section">
    <div class="booking-container">
        <h1>Edit Pesanan</h1>
        <p>Ubah informasi pesanan sesuai kebutuhan.</p>

        <form action="process/update_booking.php" method="POST">

            <input type="hidden" name="id"
                   value="<?= htmlspecialchars($pesanan['id']) ?>">

            <label>Nama Pemesan</label>
            <input type="text" name="nama_pemesan"
                   value="<?= htmlspecialchars($pesanan['nama_pemesan']) ?>" required>

            <label>Nomor WhatsApp</label>
            <input type="text" name="no_whatsapp"
                   value="<?= htmlspecialchars($pesanan['no_whatsapp']) ?>" required>

            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan"
                   value="<?= htmlspecialchars($pesanan['tanggal_kunjungan']) ?>" required>

            <label>Paket Wisata</label>
            <select name="paket_wisata" required>
                <option value="Paket 3 Pantai"
                    <?= $pesanan['paket_wisata'] === 'Paket 3 Pantai' ? 'selected' : '' ?>>
                    Paket 3 Pantai
                </option>

                <option value="Banana Boat"
                    <?= $pesanan['paket_wisata'] === 'Banana Boat' ? 'selected' : '' ?>>
                    Banana Boat
                </option>
            </select>

            <label>Jumlah Tiket</label>
            <input type="number" name="jumlah_tiket"
                   value="<?= htmlspecialchars($pesanan['jumlah_tiket']) ?>"
                   min="1" required>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</section>

</body>
</html>