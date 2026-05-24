<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "skinventory_db";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

if (isset($_POST['submit_simpan'])) {
    $kode   = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $merek  = mysqli_real_escape_string($conn, $_POST['merek_barang']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $qty    = intval($_POST['jumlah_qty']);
    $prod   = $_POST['tgl_produksi'];
    $masuk  = $_POST['tgl_masuk'];
    $exp    = $_POST['tgl_expired'];

    // Query simpan data kosmetik lengkap dengan ID dan Merek
    $query = "INSERT INTO produk (kode_barang, merek_barang, nama_barang, jumlah_stok, tgl_produksi, tgl_masuk, tgl_expired) 
              VALUES ('$kode', '$merek', '$nama', '$qty', '$prod', '$masuk', '$exp')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Produk kosmetik berhasil ditambahkan ke gudang!'); window.location='stok_barang.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan! Periksa apakah ID Barang sudah pernah terdaftar sebelumnya.'); window.location='input_barang.php';</script>";
        exit;
    }
}
?>