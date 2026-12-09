<?php include 'Layout/header.php'; ?>


    <main class="container">
        <section class="welcome-section">
            <h2>Selamat Datang di Museum Bagawanta Bhari</h2>
            <p>Museum Bagawanta Bhari merupakan museum yang melestarikan sejarah dan peninggalan arkeologi Kabupaten Kediri, khususnya sejarah Bagawanta Bhari dan perkembangan peradaban air pada masa Kerajaan Kadiri. Museum ini menjadi pusat informasi dan edukasi mengenai sejarah, budaya, serta peninggalan masa lalu yang memiliki nilai penting bagi masyarakat Kediri.</p>
        </section>

        <section class="hero-banner" style="margin-top: 30px;">
        <div class="hero-content">
            <span class="sub-title">Pameran Spesial</span>
            <h1>Jejak Peradaban Kediri</h1>
            <p>Menelusuri warisan sejarah melalui koleksi terbaik Museum Bagawanta Bhari</p>
            <a href="katalog.php" class="btn-dark">Lihat Koleksi &rarr;</a>
        </div>
        <div class="hero-image">
            <!-- Ganti dengan path foto candi Anda -->
            <img src="images/pameran.jpg" alt="Pameran Spesial"> 
        </div>
        </section>

        <section class="koleksi-unggulan">
        <div class="section-header">
            <h2>Koleksi Unggulan</h2>
            <a href="katalog.php" class="lihat-semua">Lihat Semua &rarr;</a>
        </div>
        
        <div class="card-grid">
            <!-- Card 1 -->
            <div class="koleksi-card">
                <img src="images/harinjing.jpg" alt="Prasasti Harinjing">
                <div class="card-body">
                    <h3>Prasasti Harinjing</h3>
                    <p>Arkeologi & Batu &bull; Era Kadiri (921 M)</p>
                    <a href="katalog.php?cari=Harinjing" class="btn-circle">&rarr;</a>
                </div>
            </div>

            <div class="koleksi-card">
                <img src="images/ganesha.jpg" alt="Kepala Ganesha">
                <div class="card-body">
                    <h3>Kepala Ganesha</h3>
                    <p>Arkeologi & Batu &bull; Era Kadiri (921 M)</p>
                    <a href="katalog.php?cari=Ganesha" class="btn-circle">&rarr;</a>
                </div>
            </div>
        </div>
        </section>

        <section class="sekilas-sejarah">
        <h2>Sekilas Sejarah</h2>
        <div class="sejarah-wrapper">
            <div class="sejarah-image">
                <!-- Ganti dengan path foto candi sejarah -->
                <img src="images/candi.jpg" alt="Candi Sejarah">
            </div>
            <div class="sejarah-content">
                <p>Museum Bagawanta Bhari merupakan pusat pelestarian artefak bersejarah dan benda cagar budaya milik Pemerintah Kabupaten Kediri yang diresmikan pada 5 Juli 1985 oleh Bupati Kepala Daerah Tingkat II Kediri saat itu, Usri Sastradireja. Pembangunan fasilitas ini dilatarbelakangi oleh keinginan kuat pemerintah daerah untuk memiliki tempat penyimpanan representatif di wilayah Kediri sendiri, mengingat sebelumnya banyak temuan purbakala bernilai tinggi asal Kediri yang terpaksa dititipkan ke luar daerah, seperti di Museum Mpu Tantular maupun Pusat Informasi Majapahit (PIM) di Trowulan.</p>
                <a href="tentang.php" class="btn-dark">Selengkapnya &rarr;</a>
            </div>
        </div>
    </section>
    </main>

 <?php include 'Layout/footer.php'; ?>
