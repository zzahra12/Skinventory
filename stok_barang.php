<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// KEAMANAN KETAT: Jika tidak ada session login, kembalikan ke index.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    session_unset();
    session_destroy();
    header("Location: index.php"); 
    exit;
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang - Skinventory</title>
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
            transition: all 0.2s ease;
        }

        /* Efek warna pink aktif saat ditekan */
        .btn-kembali:active {
            background-color: #e75480;
            color: #ffffff;
            transform: scale(0.95);
        }
        
        .btn-kembali .arrow { margin-right: 8px; font-size: 18px; }

        /* Container Tabel Utama */
        .content-container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .content-container h2 {
            font-size: 20px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 25px;
            font-weight: bold;
        }

        /* Wrapper Control (Search, Filter, Tambah) */
        .control-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-filter-box {
            display: flex;
            gap: 15px;
            width: 70%;
        }

        /* Desain Search Input */
        .search-input {
            width: 65%;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        /* Desain Filter Dropdown */
        .filter-select {
            width: 35%;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            background-color: #ffffff;
            color: #555;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        /* Tombol Tambah Produk */
        .btn-tambah {
            padding: 12px 25px;
            background-color: #2970a4;
            color: #ffffff;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
            box-shadow: 0 4px 10px rgba(41, 112, 164, 0.2);
        }

        .btn-tambah:hover {
            background-color: #1f557d;
        }

        /* Kotak Putih Tempat Tabel */
        .table-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        /* Desain Elemen Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        th {
            background-color: #f7f9fa;
            color: #333333;
            font-weight: bold;
            text-transform: capitalize;
        }

        /* Pengondisian Indikator Warna Status Expired */
        .row-expired { background-color: #ffe6e6 !important; color: #cc0000; }
        .row-warning { background-color: #fff3cd !important; color: #856404; }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-aman { background-color: #d4edda; color: #155724; }
        .badge-warning { background-color: #fff3cd; color: #856404; }
        .badge-expired { background-color: #f8d7da; color: #721c24; }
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

    <div class="content-container">
        <h2>Stok Monitoring & Warning System</h2>
        
        <div class="control-wrapper">
            <div class="search-filter-box">
                <input type="text" id="inputCari" class="search-input" onkeyup="jalankanPencarian()" placeholder="🔍 Cari ID Barang atau Nama Barang...">
                
                <select id="inputFilter" class="filter-select" onchange="jalankanPencarian()">
                    <option value="SEMUA">Semua Kelayakan</option>
                    <option value="AMAN">✓ Layak Jual (Aman)</option>
                    <option value="HAMPIR">⚠ Hampir Expired (&le; 30 Hari)</option>
                    <option value="EXPIRED">❌ Sudah Expired</option>
                </select>
            </div>

            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="input_barang.php" class="btn-tambah">+ Tambah Produk</a>
            <?php else: ?>
                <a href="#" class="btn-tambah" style="background-color: #95a5a6; cursor: not-allowed;" onclick="alert('Akses Terbatas: Hanya Admin yang bisa menambah barang masuk!')">+ Tambah Produk</a>
            <?php endif; ?>
        </div>

        <div class="table-card">
           <table>
    <thead>
        <tr>
            <th style="width: 15%;">ID / Kode</th>
            <th style="width: 20%;">Merek</th> <th style="width: 25%;">Nama Barang</th>
            <th style="width: 12%;">Jumlah (Qty)</th>
            <th style="width: 13%;">Tgl Masuk</th> <th style="width: 13%;">Expired</th>
            <th style="width: 15%;">Sisa Hari</th>
        </tr>
    </thead>
                <tbody id="bodyTabelStok">
    <?php
    $hari_ini = new DateTime(date('Y-m-d'));
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY tgl_expired ASC");

    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            // Hitung sisa hari menuju expired
            $tgl_exp = new DateTime($row['tgl_expired']);
            $selisih = $hari_ini->diff($tgl_exp);
            $sisa_hari = intval($selisih->format('%r%a'));

            // Pengkondisian default (Status Aman)
            $kelas_baris = "";
            $status_filter = "AMAN";
            $teks_sisa_hari = $sisa_hari . " Hari";

            // LOGIKA BARU: Di bawah atau sama dengan 7 hari langsung MERAH (EXPIRED/BAHAYA)
            if ($sisa_hari <= 7) {
                $kelas_baris = "row-expired"; // CSS baris warna merah
                $status_filter = "EXPIRED";   // Masuk kategori filter bahaya

                if ($sisa_hari < 0) {
                    $teks_sisa_hari = "Expired (" . abs($sisa_hari) . " Hari)";
                } else {
                    $teks_sisa_hari = "Bahaya (" . $sisa_hari . " Hari)";
                }

            // Jika sisa hari antara 8 sampai 30 hari warna KUNING (HAMPIR EXPIRED)
            } elseif ($sisa_hari <= 30) {
                $kelas_baris = "row-warning"; // CSS baris warna kuning
                $status_filter = "HAMPIR";
                $teks_sisa_hari = $sisa_hari . " Hari";
            }
    ?>
        <tr class="<?= $kelas_baris; ?>" data-status-kelayakan="<?= $status_filter; ?>">
            <td><b><?= htmlspecialchars($row['kode_barang']); ?></b></td>
            <td><?= htmlspecialchars($row['merek_barang']); ?></td>
            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
            <td><?= htmlspecialchars($row['jumlah_stok']); ?> pcs</td>
            <td><?= date('d/m/Y', strtotime($row['tgl_masuk'])); ?></td>
            <td><?= date('d/m/Y', strtotime($row['tgl_expired'])); ?></td>
            <td>
                <?php if ($sisa_hari <= 7): ?>
                    <span class="badge badge-expired"><?= $teks_sisa_hari; ?></span>
                <?php elseif ($sisa_hari <= 30): ?>
                    <span class="badge badge-warning"><?= $teks_sisa_hari; ?></span>
                <?php else: ?>
                    <span class="badge badge-aman"><?= $teks_sisa_hari; ?></span>
                <?php endif; ?>
            </td>
        </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center; color:#999; padding:30px;'>Belum ada data stok kosmetik terdaftar.</td></tr>";
    }
    ?>
</tbody>
            </table>
        </div>
    </div>

    <script>
    function jalankanPencarian() {
        let kataKunci = document.getElementById("inputCari").value.toLowerCase();
        let statusFilter = document.getElementById("inputFilter").value;
        let tbody = document.getElementById("bodyTabelStok");
        let baris = tbody.getElementsByTagName("tr");

        for (let i = 0; i < baris.length; i++) {
            if(baris[i].getElementsByTagName("td").length < 6) continue;

            let tdKode = baris[i].getElementsByTagName("td")[0]; 
            let tdNama = baris[i].getElementsByTagName("td")[1]; 
            let kelayakanData = baris[i].getAttribute("data-status-kelayakan");

            if (tdKode && tdNama) {
                let teksKode = tdKode.textContent || tdKode.innerText;
                let teksNama = tdNama.textContent || tdNama.innerText;

                let cocokKataKunci = (teksKode.toLowerCase().indexOf(kataKunci) > -1) || 
                                     (teksNama.toLowerCase().indexOf(kataKunci) > -1);
         
                let cocokFilter = (statusFilter === "SEMUA") || (kelayakanData === statusFilter);

                // Menampilkan baris jika kedua kondisi terpenuhi
                if (cocokKataKunci && cocokFilter) {
                    baris[i].style.display = "";
                } else {
                    baris[i].style.display = "none";
                }
            }
        }
    }
    </script>
</body>
</html>