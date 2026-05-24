<?php
// ==========================================
// 1. KONEKSI DATABASE & CEK SESSION
// ==========================================
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "skinventory_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Memulai session sistem
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// KEAMANAN: Jika user belum login di index.php tapi nekat ketik url beranda.php, 
// maka otomatis akan ditendang balik ke halaman login (index.php)
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Skinventory</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Background gradasi pink-biru konsisten dengan halaman login index.php */
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Atas */
        .header-bar {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between; /* Logo di kiri, info akun di kanan */
            align-items: center;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo-text {
            color: #e75480;
            font-weight: bold;
            font-size: 26px;
            margin-left: 12px;
            letter-spacing: 0.5px;
        }

        /* Informasi Pengguna & Tombol Keluar */
        .user-nav-info {
            font-size: 14px;
            color: #4a4a4a;
        }

        .user-nav-info b {
            color: #2970a4;
        }

        .btn-logout {
            margin-left: 15px;
            padding: 6px 15px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: bold;
            font-size: 12px;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background-color: #c0392b;
        }

        /* Kotak Menu Tengah (Blur Transparan sesuai BERANDA.jpg) */
        .menu-wrapper {
            margin: auto;
            background: rgba(255, 255, 255, 0.25); 
            padding: 50px 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 550px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .menu-wrapper h2 {
            color: #333333;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        /* Desain Tombol Menu Biru */
        .btn-main-menu {
            display: block;
            width: 100%;
            padding: 16px;
            margin: 20px 0;
            background-color: #2970a4; 
            color: #ffffff;
            text-decoration: none;
            border-radius: 30px;
            font-size: 15px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(41, 112, 164, 0.2);
            transition: all 0.3s ease;
        }

        .btn-main-menu:hover {
            background-color: #1f557d;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(41, 112, 164, 0.3);
        }

        /* Gaya Tombol Terkunci untuk Akun Staff */
        .btn-disabled {
            background-color: #95a5a6;
            cursor: not-allowed;
            box-shadow: none;
        }
        
        .btn-disabled:hover {
            background-color: #95a5a6;
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="logo-container">
            <img src="logo_skinventory.png" alt="Logo Skinventory" style="height: 55px; width: auto; object-fit: contain; vertical-align: middle;">
            <div class="logo-text">Skinventory</div>
        </div>
        
        <div class="user-nav-info">
            Halo, <b><?= $_SESSION['nama']; ?></b> (<?= ucfirst($_SESSION['role']); ?>)
            <a href="logout.php" class="btn-logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">LOGOUT</a>
        </div>
    </div>

    <div class="menu-wrapper">
        <h2>Pendataan Barang Masuk Ke Gudang</h2>
        
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="input_barang.php" class="btn-main-menu">INPUTKAN BARANG</a>
        <?php else: ?>
            <a href="#" class="btn-main-menu btn-disabled" onclick="alertAksesDitolak()">INPUTKAN BARANG</a>
        <?php endif; ?>
        
        <a href="stok_barang.php" class="btn-main-menu">LIHAT STOCK BARANG</a>
    </div>

    <script>
        function alertAksesDitolak() {
            alert("🔒 Akses Terbatas!\n\nAkun Anda terdaftar sebagai Staff Toko.\nAnda hanya diizinkan untuk melihat dan mengecek perputaran stok kosmetik, sedangkan penginputan barang baru mutlak dilakukan oleh Admin.");
        }
    </script>

</body>
</html>