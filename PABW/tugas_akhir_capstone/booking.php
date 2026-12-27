
<?php
// Mengambil pilihan paket dari URL
$paket = $_GET['paket'] ?? '';

if ($paket == '3-pantai') {
    $nama_paket = 'Paket 3 Pantai';
} elseif ($paket == 'banana-boat') {
    $nama_paket = 'Banana Boat';
} else {
    $nama_paket = '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Pemesanan - Explore Pangandaran</title>

    <!-- Menggunakan Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Menghubungkan CSS utama -->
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


<!-- FORM PEMESANAN -->
<section class="booking-section">

    <div class="booking-container">

        <div class="booking-heading">
            <span>EXPLORE PANGANDARAN</span>
            <h1>Form Pemesanan Tiket</h1>
            <p>Lengkapi data berikut untuk memesan paket wisata.</p>
        </div>

        <!-- Pesan berhasil atau gagal -->
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <p class="alert-success">
                Pemesanan berhasil disimpan!
            </p>
        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
            <p class="alert-error">
                Pemesanan gagal. Periksa kembali data kamu.
            </p>
        <?php endif; ?>


        <form action="process/save_booking.php" method="POST">

            <!-- Nama pemesan -->
            <div class="form-group">
                <label for="nama">Nama Pemesan</label>
                <input type="text"
                       id="nama"
                       name="nama_pemesan"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>


            <!-- Nomor WhatsApp -->
            <div class="form-group">
                <label for="whatsapp">Nomor WhatsApp</label>
                <input type="tel"
                       id="whatsapp"
                       name="no_whatsapp"
                       placeholder="Contoh: 081234567890"
                       required>
            </div>


            <!-- Tanggal kunjungan -->
            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label>
                <input type="date"
                       id="tanggal"
                       name="tanggal_kunjungan"
                       min="<?php echo date('Y-m-d'); ?>"
                       required>
            </div>


            <!-- Pilihan paket wisata -->
            <div class="form-group">
                <label for="paket">Paket Wisata</label>

                <select id="paket" name="paket_wisata" required>
                    <option value="">Pilih paket wisata</option>

                    <option value="Paket 3 Pantai"
                        <?php echo ($nama_paket == 'Paket 3 Pantai') ? 'selected' : ''; ?>>
                        Paket 3 Pantai
                    </option>

                    <option value="Banana Boat"
                        <?php echo ($nama_paket == 'Banana Boat') ? 'selected' : ''; ?>>
                        Banana Boat
                    </option>
                </select>
            </div>


            <!-- Informasi harga -->
            <div class="harga-booking">
                <p>Harga per orang</p>
                <h3 id="harga">Belum memilih paket</h3>
            </div>


            <!-- Jumlah tiket -->
            <div class="form-group">
                <label for="jumlah">Jumlah Tiket</label>

                <input type="number"
                       id="jumlah"
                       name="jumlah_tiket"
                       min="1"
                       placeholder="Masukkan jumlah tiket"
                       required>
            </div>


            <!-- Total pembayaran -->
            <div class="total-booking">
                <p>Total Pembayaran</p>
                <h2 id="total">Rp0</h2>
            </div>


            <!-- Tombol kirim -->
            <button type="submit" class="btn-booking">
                Kirim Pemesanan
            </button>

            <a href="index.php" class="booking-back">
                Kembali ke Beranda
            </a>

        </form>

    </div>

</section>


<!-- JAVASCRIPT UNTUK MENGHITUNG HARGA -->
<script>
const pilihanPaket = document.getElementById('paket');
const jumlahTiket = document.getElementById('jumlah');
const tampilanHarga = document.getElementById('harga');
const tampilanTotal = document.getElementById('total');

// Daftar harga setiap paket
const daftarHarga = {
    'Paket 3 Pantai': 25000,
    'Banana Boat': 150000
};

// Menghitung harga dan total pembayaran
function hitungTotal() {

    const paket = pilihanPaket.value;
    const jumlah = parseInt(jumlahTiket.value) || 0;

    const harga = daftarHarga[paket] || 0;
    const total = harga * jumlah;

    if (harga > 0) {
        tampilanHarga.textContent =
            'Rp' + harga.toLocaleString('id-ID');
    } else {
        tampilanHarga.textContent = 'Belum memilih paket';
    }

    tampilanTotal.textContent =
        'Rp' + total.toLocaleString('id-ID');
}

// Memperbarui harga ketika paket atau jumlah tiket berubah
pilihanPaket.addEventListener('change', hitungTotal);
jumlahTiket.addEventListener('input', hitungTotal);

// Menampilkan harga awal jika paket sudah dipilih dari URL
hitungTotal();
</script>

</body>
</html>
