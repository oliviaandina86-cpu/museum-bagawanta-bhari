<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan hanya Pemilik yang bisa mengakses halaman ini
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemilik') {
    header("Location: login.php");
    exit;
}
include "service/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query_data = mysqli_query($db, "SELECT * FROM tabel_koleksi WHERE id_koleksi = $id");
$data = mysqli_fetch_assoc($query_data);

if (!$data) {
    echo "<script>alert('Data koleksi tidak ditemukan!'); window.location='katalog.php';</script>";
    exit;
}

$query_kategori = mysqli_query($db, "SELECT * FROM kategori ORDER BY ID_Kategori ASC");

if (isset($_POST['update'])) {
    $nomor_inventaris  = mysqli_real_escape_string($db, htmlspecialchars($_POST['nomor_inventaris']));
    $judul_koleksi     = mysqli_real_escape_string($db, htmlspecialchars($_POST['judul_koleksi']));
    $id_kategori       = mysqli_real_escape_string($db, htmlspecialchars($_POST['ID_Kategori_FK']));
    $id_media          = '1'; // Tetap Foto Resolusi Tinggi
    $tempat_penemuan   = mysqli_real_escape_string($db, htmlspecialchars($_POST['Tempat_Penemuan']));
    $deskripsi_sejarah = mysqli_real_escape_string($db, htmlspecialchars($_POST['Deskripsi_Sejarah']));
    $tahun_perolehan   = trim($_POST['tahun_perolehan']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['tahun_perolehan'])) : '-';
    $bahan_material    = trim($_POST['Bahan_Material']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['Bahan_Material'])) : '-';
    $dimensi_ukuran    = trim($_POST['Dimensi_Ukuran']) !== '' ? mysqli_real_escape_string($db, htmlspecialchars($_POST['Dimensi_Ukuran'])) : '-';

    $nama_foto = $data['Foto_Koleksi'];

    // Jika pemilik mengunggah foto baru
    if (isset($_FILES['Foto_Koleksi']) && $_FILES['Foto_Koleksi']['error'] === 0) {
        $ekstensi  = pathinfo($_FILES['Foto_Koleksi']['name'], PATHINFO_EXTENSION);
        $nama_baru = "koleksi_" . time() . "." . $ekstensi;
        $tujuan    = "images/" . $nama_baru;

        if (move_uploaded_file($_FILES['Foto_Koleksi']['tmp_name'], $tujuan)) {
            // Hapus foto lama jika bukan foto default
            if (!empty($nama_foto) && $nama_foto !== 'ganesha.jpg' && file_exists("images/" . $nama_foto)) {
                unlink("images/" . $nama_foto);
            }
            $nama_foto = $nama_baru;
        }
    }

    $sql = "UPDATE tabel_koleksi SET 
                nomor_inventaris = '$nomor_inventaris',
                judul_koleksi = '$judul_koleksi',
                tahun_perolehan = '$tahun_perolehan',
                ID_Kategori_FK = '$id_kategori',
                ID_Media = '$id_media',
                Bahan_Material = '$bahan_material',
                Dimensi_Ukuran = '$dimensi_ukuran',
                Tempat_Penemuan = '$tempat_penemuan',
                Deskripsi_Sejarah = '$deskripsi_sejarah',
                Foto_Koleksi = '$nama_foto'
            WHERE id_koleksi = $id";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Perubahan koleksi berhasil disimpan!'); window.location='detail.php?id=$id';</script>";
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($db);
    }
}
?>

<?php include "Layout/header.php"; ?>

<main style="padding: 30px 20px; max-width: 650px; margin: auto;">
    <div style="background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
        <h2 style="margin-top: 0; color: #7A1C2C;">Edit Data Koleksi Museum</h2>

        <?php if (isset($error)) : ?>
            <p style="color: #7A1C2C; background: #fde8e8; padding: 10px; border-radius: 6px;"><?= $error; ?></p>
        <?php endif; ?>

        <form action="edit_koleksi.php?id=<?= $id; ?>" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label for="nomor_inventaris" style="font-weight: bold;">Nomor Inventaris:</label><br>
                <input type="text" id="nomor_inventaris" name="nomor_inventaris" value="<?= htmlspecialchars($data['nomor_inventaris']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="judul_koleksi" style="font-weight: bold;">Judul Koleksi:</label><br>
                <input type="text" id="judul_koleksi" name="judul_koleksi" value="<?= htmlspecialchars($data['judul_koleksi']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="ID_Kategori_FK" style="font-weight: bold;">Kategori:</label><br>
                <select id="ID_Kategori_FK" name="ID_Kategori_FK" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kat = mysqli_fetch_assoc($query_kategori)) : ?>
                        <option value="<?= $kat['ID_Kategori']; ?>" <?= ($data['ID_Kategori_FK'] == $kat['ID_Kategori']) ? 'selected' : ''; ?>>
                            <?= $kat['Nama_Kategori']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label for="tahun_perolehan" style="font-weight: bold;">Tahun Perolehan:</label><br>
                    <input type="text" id="tahun_perolehan" name="tahun_perolehan" value="<?= htmlspecialchars($data['tahun_perolehan']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div>
                    <label for="Bahan_Material" style="font-weight: bold;">Bahan / Material:</label><br>
                    <input type="text" id="Bahan_Material" name="Bahan_Material" value="<?= htmlspecialchars($data['Bahan_Material']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label for="Dimensi_Ukuran" style="font-weight: bold;">Dimensi / Ukuran:</label><br>
                    <input type="text" id="Dimensi_Ukuran" name="Dimensi_Ukuran" value="<?= htmlspecialchars($data['Dimensi_Ukuran']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div>
                    <label for="Tempat_Penemuan" style="font-weight: bold;">Tempat Penemuan:</label><br>
                    <input type="text" id="Tempat_Penemuan" name="Tempat_Penemuan" value="<?= htmlspecialchars($data['Tempat_Penemuan']); ?>" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="Deskripsi_Sejarah" style="font-weight: bold;">Deskripsi & Sejarah Singkat:</label><br>
                <textarea id="Deskripsi_Sejarah" name="Deskripsi_Sejarah" rows="4" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"><?= htmlspecialchars($data['Deskripsi_Sejarah']); ?></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold;">Foto Saat Ini:</label><br>
                <img src="images/<?= !empty($data['Foto_Koleksi']) ? $data['Foto_Koleksi'] : 'ganesha.jpg'; ?>" alt="Foto Saat Ini" style="width: 120px; height: 120px; object-fit: cover; border-radius: 6px; margin: 8px 0; border: 1px solid #ddd;"><br>
                
                <label for="Foto_Koleksi" style="font-weight: bold;">Ganti Foto Koleksi (Opsional):</label><br>
                <input type="file" id="Foto_Koleksi" name="Foto_Koleksi" accept="image/*" style="margin-top: 5px;">
            </div>

            <div style="display: flex; gap: 10px;">
                <a href="katalog.php" style="flex: 1; text-align: center; padding: 12px; background-color: #e5e7eb; color: #374151; text-decoration: none; border-radius: 6px; font-weight: bold;">
                    Batal
                </a>
                <button type="submit" name="update" style="flex: 2; padding: 12px; background-color: #7A1C2C; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>

<?php include "Layout/footer.php"; ?>
