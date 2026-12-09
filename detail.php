<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "service/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT tabel_koleksi.*, kategori.Nama_Kategori, jenis_media.Nama_Media 
        FROM tabel_koleksi 
        LEFT JOIN kategori ON tabel_koleksi.ID_Kategori_FK = kategori.ID_Kategori 
        LEFT JOIN jenis_media ON tabel_koleksi.ID_Media = jenis_media.ID_Media 
        WHERE tabel_koleksi.id_koleksi = $id";

$result = mysqli_query($db, $sql);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data koleksi tidak ditemukan!'); window.location='katalog.php';</script>";
    exit;
}

$foto     = !empty($data['Foto_Koleksi']) ? 'images/' . $data['Foto_Koleksi'] : 'images/ganesha.jpg';
$is_login = isset($_SESSION['is_login']) && $_SESSION['is_login'] === true;
$role     = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<?php include 'Layout/header.php'; ?>

<style>
    /* Posisi relatif agar tombol kaca pembesar menempel di sudut foto */
    .main-image-box {
        position: relative;
    }

    /* Tombol ikon kaca pembesar di pojok kanan bawah foto */
    .btn-kaca-pembesar {
        position: absolute;
        bottom: 12px;
        right: 12px;
        width: 40px;
        height: 40px;
        background-color: rgba(122, 28, 44, 0.9);
        color: #ffffff;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        transition: transform 0.2s, background-color 0.2s;
        z-index: 5;
    }

    .btn-kaca-pembesar:hover {
        background-color: #5a1320;
        transform: scale(1.1);
    }

    /* Modal pop-up untuk menampilkan foto asli di tengah layar */
    .modal-foto-asli {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.85);
        justify-content: center;
        align-items: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .modal-foto-asli img {
        max-width: 90%;
        max-height: 90vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    .tutup-modal-foto {
        position: absolute;
        top: 20px;
        right: 30px;
        color: #ffffff;
        font-size: 40px;
        font-weight: bold;
        background: none;
        border: none;
        cursor: pointer;
        line-height: 1;
    }

    .tutup-modal-foto:hover {
        color: #ffcccc;
    }

    /* Sembunyikan ikon saat mencetak / unduh PDF */
    @media print {
        .btn-kaca-pembesar, .modal-foto-asli {
            display: none !important;
        }
    }
</style>

<main>
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="katalog.php">Katalog</a> &gt; 
        <a href="katalog.php?kategori=<?= $data['ID_Kategori_FK']; ?>"><?= $data['Nama_Kategori']; ?></a> &gt; 
        <span><?= $data['judul_koleksi']; ?></span>
    </div>

    <section class="detail-container">
        <div class="detail-top-grid">
            
            <!-- Gambar Koleksi Tunggal + Ikon Kaca Pembesar -->
            <div class="media-display">
                <div class="main-image-box" style="height: 320px; margin-bottom: 0;">
                    <img src="<?= $foto; ?>" alt="<?= $data['judul_koleksi']; ?>" onclick="tampilkanFotoAsli()" style="cursor: pointer;">
                    
                    <button type="button" class="btn-kaca-pembesar" onclick="tampilkanFotoAsli()" title="Lihat Foto Asli">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Judul, Deskripsi & Tombol Aksi Sesuai Hak Akses -->
            <div class="detail-action-box">
                <h2><?= $data['judul_koleksi']; ?></h2>
                <div class="tag-group">
                    <span class="badge-accent"><?= $data['Nama_Kategori']; ?></span>
                    <span class="badge-accent">Tahun <?= $data['tahun_perolehan']; ?></span>
                    <?php if (!empty($data['Nama_Media'])) : ?>
                        <span class="badge-accent"><?= $data['Nama_Media']; ?></span>
                    <?php endif; ?>
                </div>
                
                <p class="short-desc">
                    <?= !empty($data['Deskripsi_Sejarah']) ? nl2br($data['Deskripsi_Sejarah']) : "Deskripsi sejarah untuk koleksi ini sedang dalam proses pendataan kurator museum."; ?>
                </p>

                <div class="action-buttons">
                    <?php if ($is_login && $role === 'pemilik') : ?>
                        <!-- JIKA ADMIN / PEMILIK: Hanya tombol kembali -->
                        <a href="katalog.php" class="btn-action btn-digital">
                            &larr; Kembali ke Koleksi
                        </a>

                    <?php elseif ($is_login) : ?>
                        <!-- JIKA PENGGUNA TERDAFTAR: Semua tombol aktif -->
                        <button type="button" onclick="window.print()" class="btn-action btn-pdf" style="border: none; cursor: pointer; width: 100%; font-family: inherit;">
                            &#128196; Unduh PDF Metadata Koleksi
                        </button>

                        <a href="katalog.php" class="btn-action btn-digital">
                            &larr; Kembali ke Koleksi
                        </a>

                        <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan koleksi berhasil disalin!');" class="btn-action btn-share" style="cursor: pointer; width: 100%; font-family: inherit;">
                            &#128279; Bagikan Tautan Koleksi
                        </button>

                    <?php else : ?>
                        <!-- JIKA BELUM LOGIN: Tombol Unduh & Bagikan terkunci -->
                        <a href="login.php" onclick="return confirm('Khusus anggota terdaftar! Silakan login atau daftar terlebih dahulu untuk mengunduh PDF metadata koleksi.');" class="btn-action btn-pdf">
                            &#128274; Login untuk Unduh PDF Metadata
                        </a>

                        <a href="katalog.php" class="btn-action btn-digital">
                            &larr; Kembali ke Koleksi
                        </a>

                        <a href="login.php" onclick="return confirm('Khusus anggota terdaftar! Silakan login atau daftar terlebih dahulu untuk membagikan tautan koleksi.');" class="btn-action btn-share">
                            &#128274; Login untuk Bagikan Tautan
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Section Metadata 6 Baris -->
        <div class="detail-info-section">
            <h3 style="color: var(--glam-header); margin-bottom: 15px;">Informasi Metadata Koleksi</h3>

            <table class="metadata-table">
                <tr>
                    <th>Judul Koleksi</th>
                    <td>: <?= $data['judul_koleksi']; ?></td>
                </tr>
                <tr>
                    <th>Nomor Inventaris</th>
                    <td>: <?= $data['nomor_inventaris']; ?></td>
                </tr>
                <tr>
                    <th>Tahun Perolehan</th>
                    <td>: <?= $data['tahun_perolehan']; ?></td>
                </tr>
                <tr>
                    <th>Bahan / Material</th>
                    <td>: <?= !empty($data['Bahan_Material']) ? $data['Bahan_Material'] : '-'; ?></td>
                </tr>
                <tr>
                    <th>Dimensi Ukuran</th>
                    <td>: <?= !empty($data['Dimensi_Ukuran']) ? $data['Dimensi_Ukuran'] : '-'; ?></td>
                </tr>
                <tr>
                    <th>Tempat Penemuan</th>
                    <td>: <?= !empty($data['Tempat_Penemuan']) ? $data['Tempat_Penemuan'] : '-'; ?></td>
                </tr>
            </table>
        </div>
    </section>
</main>

<!-- Pop-up Foto Asli di Tengah Layar -->
<div id="modalFotoAsli" class="modal-foto-asli" onclick="tutupFotoAsli(event)">
    <button type="button" class="tutup-modal-foto" onclick="tutupModalLangsung()" title="Tutup">&times;</button>
    <img src="<?= $foto; ?>" alt="<?= $data['judul_koleksi']; ?>">
</div>

<script>
    function tampilkanFotoAsli() {
        document.getElementById('modalFotoAsli').style.display = 'flex';
    }

    function tutupModalLangsung() {
        document.getElementById('modalFotoAsli').style.display = 'none';
    }

    function tutupFotoAsli(event) {
        if (event.target.id === 'modalFotoAsli') {
            tutupModalLangsung();
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalLangsung();
        }
    });
</script>

<?php include 'Layout/footer.php'; ?>
