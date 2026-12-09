<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "service/database.php";

$pesan = "";
$tipe_pesan = "";

if (isset($_POST['daftar'])) {
    $nama       = mysqli_real_escape_string($db, trim($_POST['nama']));
    $email      = mysqli_real_escape_string($db, trim($_POST['email']));
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tgl_lahir  = mysqli_real_escape_string($db, $_POST['tanggal_lahir']);
    $jk         = mysqli_real_escape_string($db, $_POST['jenis_kelamin']);
    $pekerjaan  = mysqli_real_escape_string($db, $_POST['status_pekerjaan']);
    $minat      = isset($_POST['minat']) ? mysqli_real_escape_string($db, implode(", ", $_POST['minat'])) : "-";

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($db, "SELECT Alamat_Email FROM anggota WHERE Alamat_Email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $pesan = "Alamat email ini sudah terdaftar! Silakan langsung login.";
        $tipe_pesan = "error";
    } else {
        $sql = "INSERT INTO anggota (Alamat_Email, Nama_Lengkap, Password, Tanggal_Lahir, Jenis_Kelamin, Status_Pekerjaan, Kategori_Diminati) 
                VALUES ('$email', '$nama', '$password', '$tgl_lahir', '$jk', '$pekerjaan', '$minat')";
        
        if (mysqli_query($db, $sql)) {
            $pesan = "Pendaftaran berhasil! Silakan <a href='login.php' style='color:#7A1C2C; font-weight:bold;'>Login di sini</a>.";
            $tipe_pesan = "sukses";
        } else {
            $pesan = "Gagal mendaftar: " . mysqli_error($db);
            $tipe_pesan = "error";
        }
    }
}
?>

<?php include 'Layout/header.php'; ?>

<main style="padding: 30px 20px; max-width: 520px; margin: 0 auto; font-family: sans-serif;">
    <div style="background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
        <h2 style="margin-top: 0; color: #7A1C2C; text-align: center;">Formulir Pendaftaran Anggota</h2>

        <?php if (!empty($pesan)) : ?>
            <div style="padding: 16px; border-radius: 6px; margin-bottom: 10px; text-align: center; font-size: 15px;
                background: <?= ($tipe_pesan === 'sukses') ? '#d4edda' : '#fde8e8'; ?>; 
                color: <?= ($tipe_pesan === 'sukses') ? '#155724' : '#7A1C2C'; ?>;">
                <?= $pesan; ?>
            </div>
        <?php endif; ?>

        <?php if ($tipe_pesan !== 'sukses') : ?>
            <form action="formulir.php" method="POST" autocomplete="off">
                <div style="margin-bottom: 15px;">
                    <label for="nama" style="font-weight: bold;">Nama Lengkap:</label><br>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="email" style="font-weight: bold;">Alamat Email:</label><br>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="password" style="font-weight: bold;">Buat Password:</label><br>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="tanggal" style="font-weight: bold;">Tanggal Lahir:</label><br>
                    <input type="date" id="tanggal" name="tanggal_lahir" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Jenis Kelamin:</label><br>
                    <div style="margin-top: 5px;">
                        <input type="radio" id="pria" name="jenis_kelamin" value="Laki-laki" required>
                        <label for="pria">Laki-laki</label>
                        <input type="radio" id="wanita" name="jenis_kelamin" value="Perempuan" style="margin-left: 15px;">
                        <label for="wanita">Perempuan</label>
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Kategori Koleksi yang Diminati:</label><br>
                    <div style="margin-top: 5px;">
                        <input type="checkbox" id="arkeologi" name="minat[]" value="Arkeologi & Batu">
                        <label for="arkeologi">Arkeologi & Batu</label><br>
                        <input type="checkbox" id="prasasti" name="minat[]" value="Prasasti & Epigrafi">
                        <label for="prasasti">Prasasti & Epigrafi</label><br>
                        <input type="checkbox" id="budaya" name="minat[]" value="Budaya & Etnografi">
                        <label for="budaya">Budaya & Etnografi</label>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="status" style="font-weight: bold;">Status Anggota / Pekerjaan:</label><br>
                    <select id="status" name="status_pekerjaan" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
                        <option value="">-- Pilih Status --</option>
                        <option value="Pelajar">Pelajar / Mahasiswa</option>
                        <option value="PNS">Pegawai Negeri (PNS)</option>
                        <option value="Swasta">Karyawan Swasta</option>
                        <option value="Peneliti">Peneliti / Akademisi</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <button type="submit" name="daftar" style="padding: 12px 20px; background-color: #7A1C2C; color: white; border: none; cursor: pointer; border-radius: 6px; font-weight: bold; width: 100%;">
                    Daftar Sekarang
                </button>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include 'Layout/footer.php'; ?>
