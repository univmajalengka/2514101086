
<?php
// Menghubungkan ke database
require_once __DIR__ . "/config/database.php";

// Mengambil seluruh data pesanan
$query = "SELECT * FROM pesanan ORDER BY tanggal_pemesanan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pesanan - Explore Pangandaran</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">Explore Pangandaran</div>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="index.php#destinasi">Destinasi</a>
        <a href="index.php#paket">Paket Wisata</a>
        <a href="index.php#tentang">Tentang</a>
    </nav>
</header>


<!-- DAFTAR PESANAN -->
<section class="orders-section">

    <div class="orders-container">

        <div class="orders-heading">
            <span>EXPLORE PANGANDARAN</span>
            <h1>Daftar Pesanan</h1>
            <p>Berikut adalah data pemesanan tiket wisata.</p>
        </div>

        <div class="orders-table-wrapper">

            <table class="orders-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pemesan</th>
                        <th>Paket Wisata</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['nama_pemesan']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['paket_wisata']); ?>
                                </td>

                                <td>
                                    <?php echo (int)$row['jumlah_tiket']; ?>
                                </td>

                                <td>
                                    Rp<?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <div class="order-actions">

                                        <a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn-edit">
                                            Edit
                                        </a>

                                        <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                                           class="btn-delete"
                                           onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            Hapus
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-orders">
                                Belum ada data pesanan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a href="index.php" class="orders-back">
            Kembali ke Beranda
        </a>

    </div>

</section>

</body>
</html>
