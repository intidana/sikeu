<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id_warga']) || !isset($_GET['tahun'])) {
    die("Akses ditolak.");
}

$id_warga = intval($_GET['id_warga']);
$selected_year = intval($_GET['tahun']);

// --- PERBAIKAN LOGIKA BATAS BULAN ---
$tahun_sekarang = date('Y');
$bulan_sekarang = date('n');

$batas_bulan = 12;
if ($selected_year == $tahun_sekarang) {
    $batas_bulan = $bulan_sekarang;
} elseif ($selected_year > $tahun_sekarang) {
    $batas_bulan = 0;
}
// --- AKHIR PERBAIKAN ---

$warga_q = $conn->prepare("SELECT * FROM warga WHERE id = ?");
$warga_q->bind_param("i", $id_warga);
$warga_q->execute();
$warga = $warga_q->get_result()->fetch_assoc();

$iuran_q = $conn->prepare("SELECT bulan FROM iuran WHERE id_warga = ? AND tahun = ?");
$iuran_q->bind_param("is", $id_warga, $selected_year);
$iuran_q->execute();
$result_iuran = $iuran_q->get_result();
$bulan_lunas = [];
while($row = $result_iuran->fetch_assoc()) { $bulan_lunas[] = $row['bulan']; }

$bulan_tunggakan = [];
// --- PERBAIKAN: Gunakan $batas_bulan di dalam loop ---
for ($i = 1; $i <= $batas_bulan; $i++) {
    $bulan = str_pad($i, 2, '0', STR_PAD_LEFT);
    if (!in_array($bulan, $bulan_lunas)) {
        $bulan_tunggakan[] = get_nama_bulan_indonesia($i);
    }
}
$total_tunggakan = count($bulan_tunggakan) * $warga['nominal_iuran'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tagihan Tunggakan - <?php echo htmlspecialchars($warga['nama_warga']); ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="kartu-iuran-container kartu-iuran-a6">
        <div class="kartu-header">
            <h2>TAGIHAN TUNGGAKAN IURAN</h2>
            <p><?php echo strtoupper(htmlspecialchars($PENGATURAN['nama_rt'] ?? 'NAMA RT')); ?> KEL. <?php echo strtoupper(htmlspecialchars($PENGATURAN['kelurahan'] ?? '')); ?></p>
        </div>
        
        <div class="kartu-info">
            <table>
                <tr><td style="width: 80px;">NAMA</td><td>: <?php echo htmlspecialchars($warga['nama_warga']); ?></td></tr>
                <tr><td>ALAMAT</td><td>: <?php echo htmlspecialchars($warga['alamat']); ?></td></tr>
                <tr><td>TAHUN</td><td>: <?php echo $selected_year; ?></td></tr>
            </table>
        </div>
        
        <div class="kartu-body">
            <table>
                <thead>
                    <tr>
                        <th>BULAN MENUNGGAK</th>
                        <th style="text-align:right;">NOMINAL (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (empty($bulan_tunggakan)) {
                        echo "<tr><td colspan='2' style='text-align:center;'>Tidak ada tunggakan.</td></tr>";
                    } else {
                        foreach($bulan_tunggakan as $bulan): ?>
                        <tr>
                            <td><?php echo strtoupper($bulan); ?></td>
                            <td style="text-align:right;"><?php echo format_rupiah($warga['nominal_iuran']); ?></td>
                        </tr>
                        <?php endforeach; 
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td>TOTAL TUNGGAKAN</td>
                        <td style="text-align:right;">Rp <?php echo format_rupiah($total_tunggakan); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>