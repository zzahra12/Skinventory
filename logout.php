<?php
// 1. Wajib memulai session dulu agar server tahu session mana yang mau dihapus
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Kosongkan semua data variabel session (seperti nama, role, id_user)
session_unset();

// 3. Hancurkan status session login aktif secara total di sisi server
session_destroy();

// 4. Bersihkan cookies session lama di browser agar tidak terjadi gantung data
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// 5. Lempar kembali pengguna secara bersih ke pintu masuk login utama
header("Location: index.php");
exit;
?>