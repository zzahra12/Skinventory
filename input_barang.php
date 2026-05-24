<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// KEAMANAN KETAT: Jika tidak ada session login, hancurkan sisa data gantung
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    session_unset();
    session_destroy();
    header("Location: index.php"); 
    exit;
}

// ==========================================
// 1. KONEKSI DATABASE LANGSUNG DI SINI
// ==========================================
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "skinventory_db";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// ==========================================
// 2. PROSES PENYIMPANAN DATA (PENGGANTI proses_input.php)
// ==========================================
if (isset($_POST['submit_simpan'])) {
    $kode   = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $merek  = mysqli_real_escape_string($conn, $_POST['merek_barang']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $qty    = intval($_POST['jumlah_qty']);
    $prod   = $_POST['tgl_produksi'];
    $masuk  = $_POST['tgl_masuk'];
    $exp    = $_POST['tgl_expired'];

    // Pastikan struktur tabel produk kamu sudah memiliki kolom: kode_barang, merek_barang, nama_barang, jumlah_stok, tgl_produksi, tgl_masuk, tgl_expired
    $query = "INSERT INTO produk (kode_barang, merek_barang, nama_barang, jumlah_stok, tgl_produksi, tgl_masuk, tgl_expired) 
              VALUES ('$kode', '$merek', '$nama', '$qty', '$prod', '$masuk', '$exp')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Produk kosmetik berhasil ditambahkan ke gudang!'); window.location='stok_barang.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan! Periksa apakah ID Barang sudah pernah terdaftar sebelumnya.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Barang - Skinventory</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Bagian Header Logo Atas */
        .header-bar {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .logo-container { display: flex; align-items: center; }
        .logo-text { color: #e75480; font-weight: bold; font-size: 26px; margin-left: 12px; }

        /* Desain Tombol Kembali Pink */
        .btn-kembali {
            display: flex;
            align-items: center;
            padding: 8px 20px;
            background-color: transparent;
            color: #e75480;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            border: 2px solid #e75480;
            transition: all 0.3s ease;
        }

        /* Efek berubah warna pink saat ditekan (active) */
        .btn-kembali:active {
            background-color: #e75480;
            color: #ffffff;
            transform: scale(0.95);
        }
        
        .btn-kembali .arrow {
            margin-right: 8px;
            font-size: 18px;
        }

        /* Container Kotak Input Tengah */
        .input-wrapper {
            margin: auto;
            background: rgba(255, 255, 255, 0.25);
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 850px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-wrapper h2 {
            color: #333333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 30px;
            text-transform: uppercase;
            text-align: center;
        }

        /* Grid Kolom Input Fields */
        .input-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* Tiga kolom sejajar */
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #333333;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 14px 20px;
            background: #ffe6e6;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            color: #333333;
            outline: none;
        }
        
        .form-group input[type=number]::-webkit-inner-spin-button, 
        .form-group input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }

        /* Tombol Simpan dan Cek Stok */
        .btn-action {
            display: block;
            width: 50%;
            padding: 14px;
            margin: 15px auto;
            background-color: #ffe6e6;
            color: #333333;
            text-decoration: none;
            border-radius: 30px;
            font-size: 15px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-align: center;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="logo-container">
            <img src="logo_skinventory.png" alt="Logo Skinventory" style="height: 55px; width: auto; object-fit: contain; vertical-align: middle;">
            <div class="logo-text">Skinventory</div>
        </div>
        
        <a href="beranda.php" class="btn-kembali">
            <span class="arrow">&larr;</span> Kembali
        </a>
    </div>

    <div class="input-wrapper">
        <h2>Input Barang Masuk Gudang</h2>
        
        <form action="" method="POST">
            <div class="input-grid">
                <div class="form-group">
                    <label for="kode_barang">ID / Kode Barang</label>
                    <input type="text" id="kode_barang" name="kode_barang" required placeholder="Contoh: WD-01">
                </div>
                <div class="form-group">
                    <label for="merek_barang">Merek / Brand</label>
                    <input type="text" id="merek_barang" name="merek_barang" required placeholder="Contoh: Wardah">
                </div>
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" required placeholder="Contoh: Sunscreen Gel">
                </div>
            </div>
            
            <div class="input-grid">
                <div class="form-group">
                    <label for="jumlah_qty">Jumlah (Qty)</label>
                    <input type="number" id="jumlah_qty" name="jumlah_qty" required placeholder="Jumlah Pcs">
                </div>
                <div class="form-group">
                    <label for="tgl_produksi">Tgl Produksi</label>
                    <input type="date" id="tgl_produksi" name="tgl_produksi" required>
                </div>
                <div class="form-group">
                    <label for="tgl_expired">Tgl Expired</label>
                    <input type="date" id="tgl_expired" name="tgl_expired" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label for="tgl_masuk">Tgl Masuk Gudang</label>
                <input type="date" id="tgl_masuk" name="tgl_masuk" value="<?= date('Y-m-d'); ?>" required style="width: 100%;">
            </div>
            
            <button type="submit" name="submit_simpan" class="btn-action">Simpan Barang</button>
            <a href="stok_barang.php" class="btn-action" style="background-color: #ffffff;">Cek Stok Barang</a>
        </form>
    </div>

</body>
</html>