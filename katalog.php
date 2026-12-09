<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "service/database.php";

$is_pemilik = isset($_SESSION['is_login']) && $_SESSION['is_login'] === true && isset($_SESSION['role']) && $_SESSION['role'] === 'pemilik';

if ($is_pemilik && isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $cek_foto = mysqli_query($db, "SELECT Foto_Koleksi FROM tabel_koleksi WHERE id_koleksi = $id_hapus");
    if ($data_foto = mysqli_fetch_assoc($cek_foto)) {
        $file_foto = 'images/' . $data_foto['Foto_Koleksi'];
        if (!empty($data_foto['Foto_Koleksi']) && $data_foto['Foto_Koleksi'] !== 'ganesha.jpg' && file_exists($file_foto)) {
            unlink($file_foto);
        }
    }
    if (mysqli_query($db, "DELETE FROM tabel_koleksi WHERE id_koleksi = $id_hapus")) {
        echo "<script>alert('Koleksi berhasil dihapus!'); window.location='katalog.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus koleksi!'); window.location='katalog.php';</script>";
        exit;
    }
}

$query_kategori = mysqli_query($db, "SELECT * FROM kategori ORDER BY ID_Kategori ASC");
$query_tahun    = mysqli_query($db, "SELECT DISTINCT tahun_perolehan FROM tabel_koleksi WHERE tahun_perolehan IS NOT NULL AND tahun_perolehan != '' AND (tahun_perolehan = '-' OR CAST(tahun_perolehan AS UNSIGNED) >= 2010) ORDER BY tahun_perolehan DESC");

$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$filter_tahun    = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$cari            = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$where = [];
$where[] = "(tabel_koleksi.tahun_perolehan = '-' OR CAST(tabel_koleksi.tahun_perolehan AS UNSIGNED) >= 2010)";
if (!empty($filter_kategori)) {
    $kat_aman = mysqli_real_escape_string($db, $filter_kategori);
    $where[]  = "tabel_koleksi.ID_Kategori_FK = '$kat_aman'";
}
if (!empty($filter_tahun)) {
    $tahun_aman = mysqli_real_escape_string($db, $filter_tahun);
    $where[]    = "tabel_koleksi.tahun_perolehan = '$tahun_aman'";
}
if (!empty($cari)) {
    $cari_aman = mysqli_real_escape_string($db, $cari);
    $where[]   = "(tabel_koleksi.judul_koleksi LIKE '%$cari_aman%' OR tabel_koleksi.nomor_inventaris LIKE '%$cari_aman%' OR tabel_koleksi.Deskripsi_Sejarah LIKE '%$cari_aman%')";
}

$where_sql = count($where) > 0 ? " WHERE " . implode(" AND ", $where) : "";

$batas   = 8;
$halaman = isset($_GET['halaman']) ? max(1, intval($_GET['halaman'])) : 1;
$mulai   = ($halaman - 1) * $batas;

$sql_total     = "SELECT COUNT(*) AS total FROM tabel_koleksi" . $where_sql;
$res_total     = mysqli_query($db, $sql_total);
$total_data    = mysqli_fetch_assoc($res_total)['total'];
$total_halaman = ceil($total_data / $batas);

$sql = "SELECT tabel_koleksi.*, kategori.Nama_Kategori FROM tabel_koleksi LEFT JOIN kategori ON tabel_koleksi.ID_Kategori_FK = kategori.ID_Kategori" . $where_sql . " ORDER BY tabel_koleksi.id_koleksi DESC LIMIT $mulai, $batas";
$result = mysqli_query($db, $sql);
?>

<?php include "Layout/header.php"; ?>

<style>
    .card-action-row { display: flex; align-items: center; gap: 6px; margin-top: auto; }
    .card-action-row .btn-primary { flex: 1; text-align: center; margin-top: 0; padding: 9px 10px; }
    .btn-aksi-ikon { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 6px; text-decoration: none; transition: 0.2s; flex-shrink: 0; }
    .btn-edit-koleksi { background-color: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
    .btn-edit-koleksi:hover { background-color: #d97706; color: #ffffff; border-color: #d97706; }
    .btn-hapus-koleksi { background-color: #fde8e8; color: #b91c1c; border: 1px solid #f8b4b4; }
    .btn-hapus-koleksi:hover { background-color: #dc2626; color: #ffffff; border-color: #dc2626; }
    .pagination-bar { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 28px; flex-wrap: wrap; }
    .page-link-btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: bold; border: 1px solid #7A1C2C; color: #7A1C2C; background-color: #ffffff; }
    .page-link-btn:hover { background-color: #fde8e8; }
    .page-link-btn.active { background-color: #7A1C2C; color: #ffffff; }
</style>

<main>
    <div class="catalog-layout">
        <aside class="sidebar-filter">
            <h3>Filter Koleksi</h3>
            <form action="katalog.php" method="GET">
                <div class="filter-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <?php while ($kat = mysqli_fetch_assoc($query_kategori)) { ?>
                            <option value="<?= $kat['ID_Kategori']; ?>" <?= ($filter_kategori == $kat['ID_Kategori']) ? 'selected' : ''; ?>><?= $kat['Nama_Kategori']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="tahun">Tahun Perolehan</label>
                    <select id="tahun" name="tahun" onchange="this.form.submit()">
                        <option value="">Semua Tahun</option>
                        <?php while ($t = mysqli_fetch_assoc($query_tahun)) { ?>
                            <option value="<?= $t['tahun_perolehan']; ?>" <?= ($filter_tahun == $t['tahun_perolehan']) ? 'selected' : ''; ?>><?= $t['tahun_perolehan']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </form>
        </aside>

        <section class="catalog-content">
            <?php if (isset($_SESSION['notif_sukses'])) { ?>
                <div style="background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: bold;">
                    ✓ <?= $_SESSION['notif_sukses']; ?>
                </div>
                <?php unset($_SESSION['notif_sukses']); ?>
            <?php } ?>

            <div class="catalog-header">
                <h2>Daftar Koleksi Museum</h2>
                <span class="collection-count"><?= $total_data; ?> Koleksi</span>
            </div>

            <div class="collection-grid">
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <?php $foto = !empty($row['Foto_Koleksi']) ? 'images/' . $row['Foto_Koleksi'] : 'images/ganesha.jpg'; ?>
                    <div class="collection-card">
                        <img src="<?= $foto; ?>" alt="<?= $row['judul_koleksi']; ?>">
                        <span class="badge-accent"><?= $row['Nama_Kategori']; ?></span>
                        <h3><?= $row['judul_koleksi']; ?></h3>
                        <p>No. Inventaris: <?= $row['nomor_inventaris']; ?> (Tahun <?= $row['tahun_perolehan']; ?>)</p>
                        
                        <div class="card-action-row">
                            <a href="detail.php?id=<?= $row['id_koleksi']; ?>" class="btn-primary">Lihat Detail</a>
                            <?php if ($is_pemilik) { ?>
                                <a href="edit_koleksi.php?id=<?= $row['id_koleksi']; ?>" class="btn-aksi-ikon btn-edit-koleksi" title="Edit Koleksi">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </a>
                                <a href="katalog.php?hapus=<?= $row['id_koleksi']; ?>" class="btn-aksi-ikon btn-hapus-koleksi" title="Hapus Koleksi" onclick="return confirm('Yakin ingin menghapus koleksi ini?');">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php if ($total_halaman > 1) { ?>
                <div class="pagination-bar">
                    <?php if ($halaman > 1) { ?>
                        <a href="?halaman=<?= $halaman - 1; ?>&kategori=<?= urlencode($filter_kategori); ?>&tahun=<?= urlencode($filter_tahun); ?>&cari=<?= urlencode($cari); ?>" class="page-link-btn">&laquo; Sebelumnya</a>
                    <?php } ?>
                    <?php for ($i = 1; $i <= $total_halaman; $i++) { ?>
                        <a href="?halaman=<?= $i; ?>&kategori=<?= urlencode($filter_kategori); ?>&tahun=<?= urlencode($filter_tahun); ?>&cari=<?= urlencode($cari); ?>" class="page-link-btn <?= ($i === $halaman) ? 'active' : ''; ?>"><?= $i; ?></a>
                    <?php } ?>
                    <?php if ($halaman < $total_halaman) { ?>
                        <a href="?halaman=<?= $halaman + 1; ?>&kategori=<?= urlencode($filter_kategori); ?>&tahun=<?= urlencode($filter_tahun); ?>&cari=<?= urlencode($cari); ?>" class="page-link-btn">Selanjutnya &raquo;</a>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </div>
</main>

<?php include "Layout/footer.php"; ?>
