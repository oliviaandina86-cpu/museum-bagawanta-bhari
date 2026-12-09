<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "service/database.php";

// Jalur cepat darurat saat demo (akses login.php?reset=1 untuk langsung membuka kunci)
if (isset($_GET['reset'])) {
    unset($_SESSION['waktu_kunci']);
    $_SESSION['gagal_login'] = 0;
    header("Location: login.php");
    exit;
}

// Jika sudah login, arahkan sesuai perannya
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'pemilik') {
        header("Location: tambah_koleksi.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

if (!isset($_SESSION['gagal_login'])) {
    $_SESSION['gagal_login'] = 0;
}

$durasi_kunci = 15; // Terkunci hanya 15 detik agar aman saat demo
$terkunci     = false;

// Cek apakah sedang dalam masa hukuman terkunci
if (isset($_SESSION['waktu_kunci'])) {
    $sisa_waktu = $durasi_kunci - (time() - $_SESSION['waktu_kunci']);
    if ($sisa_waktu > 0) {
        $terkunci = true;
        $error    = "Terlalu banyak percobaan gagal (3x)! Akun terkunci sementara selama {$sisa_waktu} detik.";
    } else {
        unset($_SESSION['waktu_kunci']);
        $_SESSION['gagal_login'] = 0;
    }
}

if (isset($_POST['login']) && !$terkunci) {
    $peran    = $_POST['peran'];
    $username = mysqli_real_escape_string($db, trim($_POST['username']));
    $password = $_POST['password'];

    if ($peran === 'pemilik') {
        // Cek akun Pemilik / Admin
        if ($username === "admin" && $password === "admin123") {
            $_SESSION['gagal_login'] = 0;
            unset($_SESSION['waktu_kunci']);

            $_SESSION['is_login'] = true;
            $_SESSION['role']     = 'pemilik';
            $_SESSION['username'] = $username;
            header("Location: tambah_koleksi.php");
            exit;
        } else {
            $_SESSION['gagal_login']++;
            if ($_SESSION['gagal_login'] >= 3) {
                $_SESSION['waktu_kunci'] = time();
                $terkunci = true;
                $error    = "Gagal login 3 kali! Akses login dikunci sementara selama {$durasi_kunci} detik.";
            } else {
                $sisa  = 3 - $_SESSION['gagal_login'];
                $error = "Username atau password anda salah! (Sisa percobaan: {$sisa}x)";
            }
        }
    } elseif ($peran === 'anggota') {
        // Cek akun Anggota dari tabel anggota di database
        $query = mysqli_query($db, "SELECT * FROM anggota WHERE Alamat_Email = '$username'");
        if (mysqli_num_rows($query) === 1) {
            $data = mysqli_fetch_assoc($query);
            if (password_verify($password, $data['Password'])) {
                $_SESSION['gagal_login'] = 0;
                unset($_SESSION['waktu_kunci']);

                $_SESSION['is_login'] = true;
                $_SESSION['role']     = 'anggota';
                $_SESSION['email']    = $data['Alamat_Email'];
                $_SESSION['username'] = $data['Nama_Lengkap'];
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['gagal_login']++;
                if ($_SESSION['gagal_login'] >= 3) {
                    $_SESSION['waktu_kunci'] = time();
                    $terkunci = true;
                    $error    = "Gagal login 3 kali! Akses login dikunci sementara selama {$durasi_kunci} detik.";
                } else {
                    $sisa  = 3 - $_SESSION['gagal_login'];
                    $error = "Password anggota salah! (Sisa percobaan: {$sisa}x)";
                }
            }
        } else {
            $_SESSION['gagal_login']++;
            if ($_SESSION['gagal_login'] >= 3) {
                $_SESSION['waktu_kunci'] = time();
                $terkunci = true;
                $error    = "Gagal login 3 kali! Akses login dikunci sementara selama {$durasi_kunci} detik.";
            } else {
                $sisa  = 3 - $_SESSION['gagal_login'];
                $error = "Alamat email belum terdaftar sebagai anggota! (Sisa percobaan: {$sisa}x)";
            }
        }
    }
}
?>

<?php include "Layout/header.php"; ?>

<main style="padding: 40px 20px; max-width: 450px; margin: auto;">
    <div style="background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
        <h2 style="margin-top: 0; color: #7A1C2C; text-align: center;">Login Museum</h2>

        <?php if (isset($error)) : ?>
            <p style="color: #7A1C2C; background: #fde8e8; padding: 12px; border-radius: 6px; text-align: center; font-weight: bold;">
                <?= $error; ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div style="margin-bottom: 15px;">
                <label for="peran" style="font-weight: bold;">Masuk Sebagai:</label><br>
                <select id="peran" name="peran" <?= $terkunci ? 'disabled' : ''; ?> style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px;">
                    <option value="anggota" <?= (isset($_POST['peran']) && $_POST['peran'] === 'anggota') ? 'selected' : ''; ?>>Anggota Museum</option>
                    <option value="pemilik" <?= (isset($_POST['peran']) && $_POST['peran'] === 'pemilik') ? 'selected' : ''; ?>>Pemilik/Admin</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="username" style="font-weight: bold;">Email Anggota / Username Admin:</label><br>
                <input type="text" id="username" name="username" placeholder="Masukkan email atau username" required <?= $terkunci ? 'disabled' : ''; ?> style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="password" style="font-weight: bold;">Password:</label><br>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required <?= $terkunci ? 'disabled' : ''; ?> style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;">
            </div>

            <button type="submit" name="login" <?= $terkunci ? 'disabled' : ''; ?> style="width: 100%; padding: 12px; background-color: <?= $terkunci ? '#999999' : '#7A1C2C'; ?>; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: <?= $terkunci ? 'not-allowed' : 'pointer'; ?>;">
                <?= $terkunci ? 'Login Terkunci Sementara' : 'Masuk'; ?>
            </button>
        </form>

        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
        <p style="text-align: center; margin-bottom: 0; font-size: 14px; color: #555;">
            Belum punya akun anggota? <a href="formulir.php" style="color: #7A1C2C; font-weight: bold; text-decoration: none;">Daftar di sini</a>
        </p>
    </div>
</main>

<?php include "Layout/footer.php"; ?>
