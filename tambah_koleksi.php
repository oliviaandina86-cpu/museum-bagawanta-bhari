<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan hanya Pemilik / Developer yang bisa mengakses halaman ini
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemilik') {
    header("Location: login.php");
    exit;
}
include "service/database.php";

$query_kategori = mysqli_query($db, "SELECT * FROM kategori ORDER BY ID_Kategori ASC");

if (isset($_POST['submit'])) {
    $nomor_inventaris  = mysqli_real_escape_string($db, htmlspecialchars($_POST['nomor_inventaris']));
    $judul_koleksi     = mysqli_real_escape_string($db, htmlspecialchars($_POST['judul_koleksi']));
    $id_kategori       = mysqli_real_escape_string($db, htmlspecialchars($_POST['ID_Kategori_FK']));
    
    // Otomatis menetapkan ID_Media ke '1' (Foto Resolusi Tinggi)
    $id_media          = '1'; 
    
    $tempat_penemuan   = mysqli_real_escape_string($db, htmlspecialchars($_POST['Tempat_Penemuan']));
    $deskripsi_sejarah = mysqli_real_escape_string($db, htmlspecialchars($_POST['Deskripsi_Sejarah']));
    $tahun_perolehan   = trim($_POST['tahun_perolehan']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['tahun_perolehan'])) : '-';
    $bahan_material    = trim($_POST['Bahan_Material']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['Bahan_Material'])) : '-';
    $dimensi_ukuran    = trim($_POST['Dimensi_Ukuran']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['Dimensi_Ukuran'])) : '-';

    // Proses Upload Foto Koleksi ke folder images/
    $nama_foto = "ganesha.jpg"; // default jika tidak upload foto
    if (isset($_FILES['Foto_Koleksi']) && $_FILES['Foto_Koleksi']['error'] === 0) {
        $ekstensi   = pathinfo($_FILES['Foto_Koleksi']['name'], PATHINFO_EXTENSION);
        $nama_baru  = "koleksi_" . time() . "." . $ekstensi;
        $tujuan     = "images/" . $nama_baru;

        if (move_uploaded_file($_FILES['Foto_Koleksi']['tmp_name'], $tujuan)) {
            $nama_foto = $nama_baru;
        }
    }

    $sql = "INSERT INTO tabel_koleksi 
            (nomor_inventaris, judul_koleksi, tahun_perolehan, ID_Kategori_FK, ID_Media, Bahan_Material, Dimensi_Ukuran, Tempat_Penemuan, Deskripsi_Sejarah, Foto_Koleksi) 
            VALUES 
            ('$nomor_inventaris', '$judul_koleksi', '$tahun_perolehan', '$id_kategori', '$id_media', '$bahan_material', '$dimensi_ukuran', '$tempat_penemuan', '$deskripsi_sejarah', '$nama_foto')";

    if (mysqli_query($db, $sql)) {
    $_SESSION['notif_sukses'] = "Koleksi berhasil ditambahkan!";
    header("Location: katalog.php");
    exit;
}

}
?>

<?php include "Layout/header.php"; ?>

<main style="padding: 30px 20px; max-width: 650px; margin: auto;">
    <div style="background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
        <h2 style="margin-top: 0; color: #7A1C2C;">Tambah Data Koleksi Museum</h2>

        <?php if (isset($error)) : ?>
            <p style="color: #7A1C2C; background: #fde8e8; padding: 10px; border-radius: 6px;"><?= $error; ?></p>
        <?php endif; ?>

        <form action="tambah_koleksi.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label for="nomor_inventaris" style="font-weight: bold;">Nomor Inventaris:</label><br>
                <input type="text" id="nomor_inventaris" name="nomor_inventaris" placeholder="Contoh: INV-MBB-2026-04" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="judul_koleksi" style="font-weight: bold;">Judul Koleksi:</label><br>
                <input type="text" id="judul_koleksi" name="judul_koleksi" placeholder="Contoh: Arca Dwarapala" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="ID_Kategori_FK" style="font-weight: bold;">Kategori:</label><br>
                <select id="ID_Kategori_FK" name="ID_Kategori_FK" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kat = mysqli_fetch_assoc($query_kategori)) : ?>
                        <option value="<?= $kat['ID_Kategori']; ?>"><?= $kat['Nama_Kategori']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label for="tahun_perolehan" style="font-weight: bold;">Tahun Perolehan:</label><br>
                    <input type="text" id="tahun_perolehan" name="tahun_perolehan" placeholder="Contoh: 2024" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div>
                    <label for="Bahan_Material" style="font-weight: bold;">Bahan / Material:</label><br>
                    <input type="text" id="Bahan_Material" name="Bahan_Material" placeholder="Contoh: Batu Andesit" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label for="Dimensi_Ukuran" style="font-weight: bold;">Dimensi / Ukuran:</label><br>
                    <input type="text" id="Dimensi_Ukuran" name="Dimensi_Ukuran" placeholder="Contoh: 60 x 40 x 20 cm" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div>
                    <label for="Tempat_Penemuan" style="font-weight: bold;">Tempat Penemuan:</label><br>
                    <input type="text" id="Tempat_Penemuan" name="Tempat_Penemuan" placeholder="Contoh: Desa Siman, Kepung" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="Deskripsi_Sejarah" style="font-weight: bold;">Deskripsi & Sejarah Singkat:</label><br>
                <textarea id="Deskripsi_Sejarah" name="Deskripsi_Sejarah" rows="4" placeholder="Tuliskan latar belakang sejarah artefak ini..." required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="Foto_Koleksi" style="font-weight: bold;">Upload Foto Koleksi (.jpg / .png):</label><br>
                <input type="file" id="Foto_Koleksi" name="Foto_Koleksi" accept="image/*" required style="margin-top: 5px;">
            </div>

            <button type="submit" name="submit" style="width: 100%; padding: 12px; background-color: #7A1C2C; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                Simpan Koleksi
            </button>
        </form>
    </div>
</main>

<?php include "Layout/footer.php"; ?>
