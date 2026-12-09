<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Bagawanta Bhari</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

    <!-- Background Header Merah Marun Tua (Lebih Tua dari Navigasi) -->
    <header style="background-color: #4A0E17; padding: 16px 40px; border-bottom: 2px solid #E59E14;">
        <div class="logo-area" style="display: flex; align-items: center; gap: 15px;">
            <img src="images/logo_museum.png" alt="Logo Museum Bagawanta Bhari" style="height: 55px; width: auto; object-fit: contain; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.35);">
            <div class="brand-text">
                <h1 style="color: #ffffff; margin: 0;">MUSEUM BAGAWANTA BHARI</h1>
                <p style="color: #E59E14; margin: 3px 0 0 0; font-weight: 600;">Panjalu Jayati</p>
            </div>
        </div>

        <form action="katalog.php" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari koleksi, kata kunci..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>" style="background-color: #ffffff; border: none;">
            <button type="submit" aria-label="Cari" style="background-color: #E59E14; color: #2B1105;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>
        </form>
    </header>

    <!-- Navigasi Utama -->
    <nav>
        <ul>
            <li><a href="index.php" class="<?= ($halaman_aktif === 'index.php') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="katalog.php" class="<?= in_array($halaman_aktif, ['katalog.php', 'detail.php', 'edit_koleksi.php']) ? 'active' : ''; ?>">Katalog</a></li>
            <li><a href="tentang.php" class="<?= ($halaman_aktif === 'tentang.php') ? 'active' : ''; ?>">Profil &amp; Kunjungan</a></li>

            <?php if (!isset($_SESSION['role'])): ?>
                <li><a href="login.php" class="<?= in_array($halaman_aktif, ['login.php', 'register.php']) ? 'active' : ''; ?>">Login</a></li>

            <?php elseif ($_SESSION['role'] === 'pemilik'): ?>
                <li><a href="tambah_koleksi.php" class="<?= ($halaman_aktif === 'tambah_koleksi.php') ? 'active' : ''; ?>">Tambah Koleksi</a></li>
                <li><a href="logout.php">Logout</a></li>

            <?php else: ?>
                <li><a href="logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
