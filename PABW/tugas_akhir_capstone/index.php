
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Pangandaran</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="assets/css/style.css">


<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>
<body>

    <!-- BAGIAN 1: NAVBAR -->
    <header class="navbar">
        <div class="logo">Explore Pangandaran</div>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="#destinasi">Destinasi</a>
            <a href="#paket">Paket Wisata</a>
            <a href="#tentang">Tentang</a>
        </nav>
    </header>

    <!-- BAGIAN 2: HERO -->
    <section class="hero">
        <div class="hero-content">
            <p class="hero-label">WELCOME TO PANGANDARAN</p>

            <h1>Let's Go to Pangandaran!</h1>

            <p>
                Nikmati keindahan pantai dan pengalaman wisata
                yang menyenangkan bersama orang tersayang.
            </p>

            <a href="#destinasi" class="btn-primary">
                Jelajahi Destinasi
            </a>
        </div>

        <div class="hero-image">
            <img src="assets/images/hero-pangandaran.jpeg"
                 alt="Ilustrasi perjalanan menuju Pangandaran">
        </div>
    </section>


<!-- =================================
     BAGIAN 3: DESTINASI WISATA
     ================================= -->

<section class="destinasi" id="destinasi">

    <div class="section-heading">
        <p class="section-label">EXPLORE THE BEAUTY</p>
        <h2>Destinasi Wisata</h2>
        <p>Temukan tempat menarik untuk pengalaman
           liburan yang menyenangkan.</p>
    </div>

    <div class="destination-container">

        <!-- KARTU 1 -->
        <div class="destination-card">
           <div class="destination-image">
    <img src="assets/images/pantai_barat.jpg" alt="Pantai Barat Pangandaran">
</div>
            <div class="destination-info">
                <h3>Pantai Barat</h3>
                <p>Nikmati suasana pantai dan bermain air</p>
            </div>
        </div>

        <!-- KARTU 2 -->
        <div class="destination-card">
            <div class="destination-image">
    <img src="assets/images/pantai_timur.jpg"
         alt="Pantai Timur Pangandaran">
</div>
            <div class="destination-info">
                <h3>Pantai Timur</h3>
                <p>Tempat menikmati suasana pantai yang menyenangkan</p>
            </div>
        </div>

        <!-- KARTU 3 -->
        <div class="destination-card">
           <div class="destination-image">
    <img src="assets/images/pantai_batu_hiu.jpg"
         alt="Pantai Batu Hiu Pangandaran">
</div>
            <div class="destination-info">
                <h3>Pantai Batu Hiu</h3>
                <p>Jelajahi keindahan pantai dengan panorama alamnya.</p>
            </div>
        </div>

       <!-- KARTU 4 -->
<div class="destination-card">
    <div class="destination-image">
        <img src="assets/images/banana-boat_.jpg"
             alt="Aktivitas Banana Boat Pangandaran">
    </div>

    <div class="destination-info">
        <h3>Banana Boat</h3>
        <p>Rasakan pengalaman aktivitas air yang seru.</p>
    </div>
</div>

</section>

<!-- =================================
     BAGIAN 4: PAKET TIKET WISATA
     ================================= -->

<section class="paket" id="paket">

    <div class="section-heading">
        <p class="section-label">CHOOSE YOUR ADVENTURE</p>
        <h2>Paket Wisata</h2>
        <p>Pilih paket wisata yang sesuai dengan
           pengalaman liburanmu.</p>
    </div>

    <div class="paket-container">

        <!-- KARTU PAKET 1 -->
        <div class="paket-card">

            <div class="paket-image">
    <img src="assets/images/3 pantai.png"
         alt="Paket Wisata Tiga Pantai Pangandaran">
</div>

            <div class="paket-info">
                <h3>Paket 3 Pantai</h3>

                <p>
                    Nikmati keindahan tiga destinasi
                    wisata sekaligus dalam satu perjalanan.
                </p>

                <ul>
                    <li>Pantai Batu Hiu</li>
                    <li>Pantai Barat</li>
                    <li>Pantai Timur</li>
                </ul>

                <p class="harga-paket">Rp25.000 <span>/ orang</span></p>

                <a href="booking.php?paket=3-pantai" class="btn-paket">
    Pesan Sekarang
</a>
            </div>

        </div>


        <!-- KARTU PAKET 2 -->
        <div class="paket-card">

           <div class="paket-image">
    <img src="assets/images/paket_banana-boat.png"
         alt="Paket Wisata Banana Boat Pangandaran">
</div>

            <div class="paket-info">
                <h3>Banana Boat</h3>

                <p>
                    Nikmati pengalaman aktivitas air
                    yang seru selama berwisata di Pangandaran.
                </p>

                <ul>
                    <li>banana boat</li>
                    <li>UFO boat</li>
                    <li>gladiator boat</li>
                
                </ul>

                <p class="harga-paket">Rp150.000 <span>/ orang</span></p>

                <a href="booking.php?paket=banana-boat" class="btn-paket">
    Pesan Sekarang
</a>
            </div>

        </div>

    </div>

    <!-- Tombol untuk membuka daftar pesanan -->
<section class="akses-pesanan">
    <a href="orders.php" class="btn-paket">Lihat Pesanan</a>
</section>
</section>


<!-- =================================
     BAGIAN 5: TENTANG PANGANDARAN
     ================================= -->

<section class="tentang" id="tentang">

   <!-- BAGIAN FOTO -->
<div class="tentang-image">
    <img src="assets/images/pemandangan.jpeg"
         alt="Pemandangan Pantai Pangandaran">
</div>

    <!-- BAGIAN DESKRIPSI -->
    <div class="tentang-content">

        <p class="section-label">ABOUT PANGANDARAN</p>

        <h2>Mengenal Keindahan Pangandaran</h2>

        <p>
            Pangandaran merupakan salah satu destinasi wisata
            di Jawa Barat yang terkenal dengan keindahan pantainya.
            Tempat ini menawarkan pemandangan alam yang menarik
            serta berbagai aktivitas wisata yang menyenangkan.
        </p>

        <p>
            Mulai dari menikmati suasana pantai, melihat
            pemandangan laut, hingga mencoba aktivitas wisata air,
            Pangandaran menjadi pilihan menarik untuk menghabiskan
            waktu bersama keluarga maupun teman.
        </p>

    </div>

</section>


<!-- =================================
     BAGIAN 6: FOOTER
     ================================= -->

<footer class="footer">

    <div class="footer-container">

        <!-- IDENTITAS WEBSITE -->
        <div class="footer-brand">
            <h2>Explore Pangandaran</h2>
            <p>
                Temukan keindahan Pangandaran dan
                nikmati pengalaman wisata yang menyenangkan.
            </p>
        </div>

        <!-- NAVIGASI -->
        <div class="footer-links">
            <h3>Navigasi</h3>
            <a href="index.php">Beranda</a>
            <a href="#destinasi">Destinasi</a>
            <a href="#paket">Paket Wisata</a>
            <a href="#tentang">Tentang</a>
        </div>

        <!-- INFORMASI -->
        <div class="footer-info">
            <h3>Informasi Website</h3>
            <p>
                Website ini merupakan proyek pembelajaran
                untuk memenuhi tugas Capstone mata kuliah
                Pengembangan Aplikasi Berbasis Web.
            </p>
            <p>
                Bukan merupakan layanan pemesanan wisata resmi.
            </p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; 2026 Explore Pangandaran.
            Dibuat untuk keperluan pembelajaran.
        </p>
    </div>

</footer>

<!-- Menghubungkan file JavaScript -->
<script src="assets/js/script.js"></script>

</body>
</html>
