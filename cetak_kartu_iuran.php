<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id_warga']) || !isset($_GET['tahun'])) {
    die("Akses ditolak.");
}

$id_warga = intval($_GET['id_warga']);
$selected_year = intval($_GET['tahun']);

$warga_q = $conn->prepare("SELECT * FROM warga WHERE id = ?");
$warga_q->bind_param("i", $id_warga);
$warga_q->execute();
$warga = $warga_q->get_result()->fetch_assoc();

$iuran_q = $conn->prepare("SELECT bulan, tanggal_bayar, jumlah_bayar FROM iuran WHERE id_warga = ? AND tahun = ?");
$iuran_q->bind_param("is", $id_warga, $selected_year);
$iuran_q->execute();
$result_iuran = $iuran_q->get_result();
$pembayaran = [];
while($row = $result_iuran->fetch_assoc()) {
    $pembayaran[$row['bulan']] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Iuran - <?php echo htmlspecialchars($warga['nama_warga']); ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="kartu-iuran-container kartu-iuran-a6">
        <div class="kartu-header">
            <h2>KARTU IURAN WARGA</h2>
            <p><?php echo strtoupper(htmlspecialchars($PENGATURAN['nama_rt'] ?? 'NAMA RT')); ?> KEL. <?php echo strtoupper(htmlspecialchars($PENGATURAN['kelurahan'] ?? '')); ?> KEC. <?php echo strtoupper(htmlspecialchars($PENGATURAN['kecamatan'] ?? '')); ?></p>
            <p><?php echo strtoupper(htmlspecialchars($PENGATURAN['kota'] ?? '')); ?></p>
        </div>
        
        <div class="kartu-info">
            <table>
                <tr><td style="width: 80px;">NAMA</td><td style="text-transform: uppercase;">: <?php echo htmlspecialchars($warga['nama_warga']); ?></td></tr>
                <tr><td>ALAMAT</td><td>: <?php echo htmlspecialchars($warga['alamat']); ?></td></tr>
                <tr><td>TAHUN</td><td>: <?php echo $selected_year; ?></td></tr>
            </table>
        </div>
        
        <div class="kartu-body">
            <table>
                <thead>
                    <tr>
                        <th>BULAN</th>
                        <th style="text-align:center;">IURAN (Rp)</th>
                        <th style="text-align:center;">TANGGAL BAYAR</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($i = 1; $i <= 12; $i++) {
                        $bulan_num = str_pad($i, 2, '0', STR_PAD_LEFT);
                        $nama_bulan = get_nama_bulan_indonesia($i);
                        $iuran = ' ';
                        $tgl_bayar = ' ';


                        if (isset($pembayaran[$bulan_num])) {
                            $iuran = format_rupiah($pembayaran[$bulan_num]['jumlah_bayar']);
                            $tgl_bayar = date('d/m/Y', strtotime($pembayaran[$bulan_num]['tanggal_bayar']));

                        }

                        echo "<tr>";
                        echo "<td>" . strtoupper($nama_bulan) . "</td>";
                        echo "<td style='text-align:center;'>" . $iuran . "</td>";
                        echo "<td style='text-align:center;'>" . $tgl_bayar . "</td>";

                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>