<?php
// Wajib ditaruh di baris paling atas tanpa spasi sebelum kode PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. KONEKSI DATABASE
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "skinventory_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// 2. CEK PROTEKSI (Gunakan pembanding eksplisit true)
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: beranda.php");
    exit;
}

$error_message = "";

// 3. PROSES AUTENTIKASI DATA LOGIN
if (isset($_POST['submit_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        if ($password === $row['password']) {
            // Kita set session secara tegas bernilai boolean true
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: beranda.php");
            exit;
        }
    }
    $error_message = "Username atau Password yang Anda masukkan salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Skinventory</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header-bar {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .logo-container { display: flex; align-items: center; }
        .logo-text { color: #e75480; font-weight: bold; font-size: 26px; margin-left: 12px; }
        .login-wrapper {
            margin: auto;
            background: #ffffff;
            padding: 45px 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        .login-wrapper h2 {
            color: #4a4a4a; font-size: 16px; font-weight: bold; letter-spacing: 1px; margin-bottom: 35px; text-transform: uppercase;
        }
        .form-group { margin-bottom: 22px; }
        .form-group input {
            width: 100%; padding: 16px 20px; background: #dcdcdc; border: 2px solid transparent; border-radius: 8px; font-size: 15px; color: #333333; outline: none; transition: all 0.3s ease;
        }
        .form-group input:focus { background: #ffffff; border-color: #2970a4; }
        .btn-submit {
            width: 45%; padding: 12px; background-color: #2970a4; color: #ffffff; border: none; border-radius: 25px; font-size: 15px; font-weight: bold; cursor: pointer; margin-top: 15px; transition: all 0.3s ease;
        }
        .btn-submit:hover { background-color: #1f557d; transform: translateY(-2px); }
        .alert-danger {
            background-color: #ffe6e6; color: #cc0000; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border: 1px solid #ffcccc; text-align: left;
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="logo-container">
            <img src="logo_skinventory.png" alt="Logo Skinventory" style="height: 55px; width: auto; object-fit: contain; vertical-align: middle;">
            <div class="logo-text">Skinventory</div>
        </div>
    </div>

    <div class="login-wrapper">
        <h2>Masuk ke Sistem Skinventory</h2>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert-danger">⚠️ <?= $error_message; ?></div>
        <?php endif; ?>

        <form id="loginForm" action="" method="POST">
            <div class="form-group">
                <input type="text" id="username" name="username" placeholder="Username" autocomplete="off">
            </div>
            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password">
            </div>
            <button type="submit" name="submit_login" class="btn-submit">LOGIN</button>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            const usernameInput = document.getElementById('username').value.trim();
            const passwordInput = document.getElementById('password').value.trim();
            if (usernameInput === "" || passwordInput === "") {
                event.preventDefault(); 
                alert("Harap isi bidang Username dan Password terlebih dahulu!");
            }
        });
    </script>
</body>
</html>