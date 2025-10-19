<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak.");
}

// Ambil data dari form yang dikirim
$warga_ids = $_POST['warga_ids'] ?? [];
$show_alamat = isset($_POST['show_alamat']);
$show_keterangan = isset($_POST['show_keterangan']);
$keterangan_header = htmlspecialchars($_POST['keterangan_header'] ?? 'Keterangan');

if (empty($warga_ids)) {
    die("Tidak ada warga yang dipilih untuk dicetak. Silakan kembali dan pilih setidaknya satu warga.");
}

// Ambil data warga yang dipilih dari database
$placeholders = implode(',', array_fill(0, count($warga_ids), '?'));
$query = "SELECT nama_warga, alamat FROM warga WHERE id IN ($placeholders) ORDER BY nama_warga ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat('i', count($warga_ids)), ...$warga_ids);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Warga</title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="surat-formal-container">
        <div class="kop-surat">
            <?php if (!empty($PENGATURAN['logo_path']) && file_exists($PENGATURAN['logo_path'])): ?>
                <img src="<?php echo htmlspecialchars($PENGATURAN['logo_path']); ?>" alt="Logo">
            <?php endif; ?>
            <div class="teks-kop">
                <div class="baris-1">PEMERINTAH KOTA <?php echo strtoupper(htmlspecialchars($PENGATURAN['kota'] ?? '')); ?></div>
                <div class="baris-2">KELURAHAN <?php echo strtoupper(htmlspecialchars($PENGATURAN['kelurahan'] ?? '')); ?> KECAMATAN <?php echo strtoupper(htmlspecialchars($PENGATURAN['kecamatan'] ?? '')); ?></div>
                <div class="baris-3"><?php echo strtoupper(htmlspecialchars($PENGATURAN['nama_rt'] ?? 'NAMA RT')); ?></div>
            </div>
        </div>
        
        <div class="judul-laporan">DAFTAR HADIR / DAFTAR WARGA</div>
        <p style="text-align:center; margin-top:-15px; margin-bottom:20px;">
            Tanggal Cetak: <?php echo format_tanggal_indonesia(date('Y-m-d')); ?>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Warga</th>
                    <?php if ($show_alamat): ?><th style="width: 30%;">Alamat</th><?php endif; ?>
                    <?php if ($show_keterangan): ?><th style="width: 25%;"><?php echo $keterangan_header; ?></th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = 1;
                while($warga = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $nomor++ . "</td>";
                    echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                    if ($show_alamat) {
                        echo "<td>" . htmlspecialchars($warga['alamat']) . "</td>";
                    }
                    if ($show_keterangan) {
                        // Kolom keterangan sengaja dikosongkan untuk diisi manual (misal: tanda tangan)
                        echo "<td></td>"; 
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>